'use strict';

const http = require('node:http');
const fs = require('node:fs');
const path = require('node:path');
const { execFile } = require('node:child_process');
const pino = require('pino');
const QRCode = require('qrcode');
let baileysPromise = null;
function loadBaileys() {
  if (!baileysPromise) {
    baileysPromise = import('@whiskeysockets/baileys');
  }
  return baileysPromise;
}

function readEnvValue(key) {
  if (process.env[key]) return process.env[key];
  try {
    const envPath = path.resolve(__dirname, '..', '.env');
    if (fs.existsSync(envPath)) {
      const lines = fs.readFileSync(envPath, 'utf8').split(/\r?\n/);
      for (const line of lines) {
        const match = line.match(new RegExp(`^${key}=(.*)$`));
        if (match) {
          return match[1].trim().replace(/^["']|["']$/g, '');
        }
      }
    }
  } catch {}
  return '';
}

const PORT = parseInt(process.env.WA_BOT_PORT || '3001', 10);
const HOST = process.env.WA_BOT_HOST || '127.0.0.1';
const SECRET = readEnvValue('WA_BOT_SECRET');
const AUTH_DIR = path.join(__dirname, 'auth_info');

let sock = null;
const sentMessageStore = new Map();
function rememberSentMessage(sent) {
  if (!sent?.key?.id || !sent?.message) return;
  sentMessageStore.set(sent.key.id, sent.message);
  if (sentMessageStore.size > 500) {
    const oldestKey = sentMessageStore.keys().next().value;
    sentMessageStore.delete(oldestKey);
  }
}
let state = {
  connected: false,
  status: 'connecting', // connecting | qr | ready | disconnected
  qr_data_url: null,
  phone: null,
  name: null,
  last_error: null,
  updated_at: new Date().toISOString(),
};

function setState(patch) {
  state = {
    ...state,
    ...patch,
    updated_at: new Date().toISOString(),
  };
}

function normalizePhone(raw) {
  let digits = String(raw || '').replace(/[^0-9]/g, '');
  if (!digits) return '';
  if (digits.startsWith('0')) {
    digits = '62' + digits.slice(1);
  } else if (digits.startsWith('8')) {
    digits = '62' + digits;
  }
  return digits;
}

function clearAuthFolder() {
  try {
    if (fs.existsSync(AUTH_DIR)) {
      fs.rmSync(AUTH_DIR, { recursive: true, force: true });
    }
  } catch (err) {
    console.error('[WA-BOT] Gagal membersihkan folder sesi:', err.message);
  }
}

let reconnectTimer = null;
let startupRemindTimer = null;
let schedulerRunning = false;
const APP_ROOT = path.resolve(__dirname, '..');
const ARTISAN_PATH = path.join(APP_ROOT, 'artisan');

function resolvePhpBinary() {
  if (process.env.PHP_BIN) return process.env.PHP_BIN;
  if (process.platform === 'win32' && fs.existsSync('C:\\xampp\\php\\php.exe')) {
    return 'C:\\xampp\\php\\php.exe';
  }
  return 'php';
}

function runArtisanCommand(args, tag) {
  if (process.env.WA_BOT_RUN_SCHEDULER === 'false') return;
  if (schedulerRunning || !fs.existsSync(ARTISAN_PATH)) return;

  schedulerRunning = true;
  const phpBin = resolvePhpBinary();

  execFile(phpBin, [ARTISAN_PATH, ...args], { cwd: APP_ROOT, timeout: 120000 }, (err, stdout, stderr) => {
    schedulerRunning = false;
    if (err) {
      console.error(`[${tag}] Gagal menjalankan artisan ${args.join(' ')}:`, err.message);
      return;
    }
    const out = String(stdout || '').trim();
    if (out && !out.includes('No scheduled commands are ready to run')) {
      console.log(`[${tag}] ${out}`);
    }
    const errOut = String(stderr || '').trim();
    if (errOut) {
      console.error(`[${tag}] STDERR: ${errOut}`);
    }
  });
}

async function startWhatsApp() {
  if (reconnectTimer) {
    clearTimeout(reconnectTimer);
    reconnectTimer = null;
  }

  setState({ status: 'connecting', connected: false, last_error: null });

  try {
    const baileys = await loadBaileys();
    const makeWASocket = baileys.default?.default || baileys.default || baileys.makeWASocket;
    const {
      useMultiFileAuthState,
      DisconnectReason,
      fetchLatestBaileysVersion,
      Browsers,
    } = baileys;

    const { state: authState, saveCreds } = await useMultiFileAuthState(AUTH_DIR);
    let version;
    try {
      const latest = await fetchLatestBaileysVersion();
      version = latest.version;
    } catch {
      version = undefined;
    }

    sock = makeWASocket({
      version,
      auth: authState,
      logger: pino({ level: 'silent' }),
      browser: Browsers.ubuntu('Chrome'),
      syncFullHistory: false,
      markOnlineOnConnect: false,
      getMessage: async (key) => {
        if (key?.id && sentMessageStore.has(key.id)) {
          return sentMessageStore.get(key.id);
        }
        return undefined;
      },
    });

    sock.ev.on('creds.update', saveCreds);

    // Sengaja TIDAK memproses/membalas messages.upsert karena bot ini 1-arah khusus pengingat jatuh tempo BAST.
    sock.ev.on('connection.update', async (update) => {
      const { connection, lastDisconnect, qr } = update;

      if (qr) {
        try {
          const qrDataUrl = await QRCode.toDataURL(qr, { width: 280, margin: 2 });
          setState({
            connected: false,
            status: 'qr',
            qr_data_url: qrDataUrl,
            phone: null,
            name: null,
            last_error: null,
          });
          console.log('[WA-BOT] QR siap dipindai di halaman Pengaturan Web LOGISTIK.TOC.');
        } catch (err) {
          setState({ last_error: 'Gagal membuat gambar QR: ' + err.message });
        }
      }

      if (connection === 'open') {
        const rawId = sock.user?.id || '';
        const phone = rawId.split(':')[0].split('@')[0] || null;
        setState({
          connected: true,
          status: 'ready',
          qr_data_url: null,
          phone,
          name: sock.user?.name || 'Bot Gudang TOC',
          last_error: null,
        });
        console.log(`[WA-BOT] Terhubung sebagai +${phone} (Mode Khusus Pengingat 1-Arah).`);

        if (startupRemindTimer) clearTimeout(startupRemindTimer);
        startupRemindTimer = setTimeout(() => {
          if (state.connected) {
            runArtisanCommand(['bast:remind-wa'], 'WA-AUTO-CHECK');
          }
        }, 8000);
      }

      if (connection === 'close') {
        const { DisconnectReason: DR } = await loadBaileys();
        const statusCode = lastDisconnect?.error?.output?.statusCode;
        const shouldClear = statusCode === DR.loggedOut || statusCode === 401;
        const errMsg = lastDisconnect?.error?.message || 'Koneksi terputus';

        setState({
          connected: false,
          status: 'disconnected',
          qr_data_url: null,
          last_error: shouldClear ? 'Sesi WhatsApp keluar. Menyiapkan QR baru...' : errMsg,
        });

        if (shouldClear) {
          clearAuthFolder();
          reconnectTimer = setTimeout(startWhatsApp, 1500);
        } else {
          reconnectTimer = setTimeout(startWhatsApp, 5000);
        }
      }
    });
  } catch (err) {
    console.error('[WA-BOT] Error inisialisasi:', err.message);
    setState({
      connected: false,
      status: 'disconnected',
      last_error: err.message,
    });
    reconnectTimer = setTimeout(startWhatsApp, 7000);
  }
}

function readJsonBody(req) {
  return new Promise((resolve, reject) => {
    let raw = '';
    req.on('data', (chunk) => {
      raw += chunk;
      if (raw.length > 1024 * 1024) {
        reject(new Error('Payload terlalu besar'));
        req.destroy();
      }
    });
    req.on('end', () => {
      try {
        resolve(raw ? JSON.parse(raw) : {});
      } catch {
        reject(new Error('Format JSON tidak valid'));
      }
    });
    req.on('error', reject);
  });
}

function sendJson(res, statusCode, data) {
  res.writeHead(statusCode, { 'Content-Type': 'application/json; charset=utf-8' });
  res.end(JSON.stringify(data));
}

let sendQueue = Promise.resolve();

function sleepMs(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function enqueueSend(taskFn) {
  const run = sendQueue.then(taskFn, taskFn);
  sendQueue = run.catch(() => {});
  return run;
}

const server = http.createServer(async (req, res) => {
  if (SECRET && req.headers['x-bot-secret'] !== SECRET) {
    return sendJson(res, 401, { success: false, message: 'Bot secret tidak valid.' });
  }

  const reqPath = (req.url || '/').split('?')[0];

  if (req.method === 'GET' && reqPath === '/status') {
    return sendJson(res, 200, {
      success: true,
      mode: 'reminder_only',
      ...state,
    });
  }

  if (req.method === 'POST' && reqPath === '/send') {
    try {
      const body = await readJsonBody(req);
      const phone = normalizePhone(body.phone);
      const message = String(body.message || '').trim();

      if (!phone || phone.length < 9) {
        return sendJson(res, 422, { success: false, message: 'Nomor WhatsApp tujuan tidak valid.' });
      }
      if (!message) {
        return sendJson(res, 422, { success: false, message: 'Isi pesan pengingat tidak boleh kosong.' });
      }
      if (!sock || !state.connected) {
        return sendJson(res, 503, { success: false, message: 'Bot WhatsApp belum terhubung. Silakan scan QR terlebih dahulu.' });
      }

      const result = await enqueueSend(async () => {
        let jid = `${phone}@s.whatsapp.net`;
        try {
          const waResults = await sock.onWhatsApp(phone);
          if (Array.isArray(waResults) && (waResults.length === 0 || waResults[0]?.exists === false)) {
            return { notRegistered: true };
          }
          if (waResults?.[0]?.jid && waResults[0].jid.endsWith('@s.whatsapp.net')) {
            jid = waResults[0].jid;
          }
        } catch {
          // Lanjutkan dengan JID standar jika pengecekan cepat gagal
        }

        // Simulasi perilaku manusia (typing indicator + jeda natural 1.5 - 3 detik) untuk anti-ban
        try {
          await sock.presenceSubscribe(jid);
          await sock.sendPresenceUpdate('composing', jid);
          await sleepMs(1500 + Math.floor(Math.random() * 1500));
          await sock.sendPresenceUpdate('paused', jid);
        } catch {
          await sleepMs(1200);
        }

        const sent = await sock.sendMessage(jid, { text: message });
        rememberSentMessage(sent);
        return sent;
      });

      if (result?.notRegistered) {
        return sendJson(res, 422, { success: false, message: `Nomor +${phone} tidak terdaftar di WhatsApp.` });
      }

      console.log(`[WA-BOT] Pengingat terkirim ke +${phone} (ID: ${result?.key?.id || '-'})`);

      return sendJson(res, 200, {
        success: true,
        phone,
        message_id: result?.key?.id || null,
        message: `Pesan pengingat berhasil dikirim ke +${phone}.`,
      });
    } catch (err) {
      console.error('[WA-BOT] Send error:', err?.output || err?.data || err?.message || err);
      return sendJson(res, 500, { success: false, message: 'Gagal mengirim pesan WA: ' + err.message });
    }
  }

  if (req.method === 'POST' && reqPath === '/logout') {
    try {
      if (sock) {
        try {
          await sock.logout();
        } catch {}
      }
      clearAuthFolder();
      setState({ connected: false, status: 'connecting', qr_data_url: null, phone: null, name: null });
      setTimeout(startWhatsApp, 800);
      return sendJson(res, 200, { success: true, message: 'Sesi WhatsApp diputus. QR baru sedang disiapkan.' });
    } catch (err) {
      return sendJson(res, 500, { success: false, message: err.message });
    }
  }

  return sendJson(res, 404, { success: false, message: 'Endpoint tidak ditemukan.' });
});

server.listen(PORT, HOST, () => {
  console.log('====================================================');
  console.log('🤖 LOGISTIK.TOC — WA BOT KHUSUS PENGINGAT BAST (1-ARAH)');
  console.log(`📡 Local API aktif di http://${HOST}:${PORT}`);
  console.log('⏱️  Built-in Laravel Scheduler aktif (cek tiap 60 detik)');
  console.log('====================================================');
  startWhatsApp();

  setInterval(() => {
    if (state.connected) {
      runArtisanCommand(['schedule:run'], 'WA-SCHEDULER');
    }
  }, 60000);
});
