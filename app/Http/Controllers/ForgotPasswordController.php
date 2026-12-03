<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\User;
use App\Services\WhatsappReminderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request, WhatsappReminderService $waService)
    {
        $throttleKey = 'forgot-password|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput()
                ->withErrors(['identity' => "Terlalu banyak permintaan reset kode. Demi keamanan sistem, silakan tunggu {$seconds} detik."]);
        }

        $request->validate([
            'identity' => ['required', 'string'],
            'reset_channel' => ['required', 'in:email,phone'],
            'confirm_contact' => ['required', 'string'],
        ], [
            'identity.required' => 'Username, email, atau nomor WA akun wajib diisi.',
            'reset_channel.required' => 'Pilih metode verifikasi (Gmail atau WhatsApp).',
            'confirm_contact.required' => 'Konfirmasi nomor WhatsApp atau alamat Gmail wajib diisi.',
        ]);

        RateLimiter::hit($throttleKey, 300);

        $identity = trim((string) $request->input('identity'));
        $channel = $request->input('reset_channel', 'phone');
        $confirmContact = trim((string) $request->input('confirm_contact'));

        $normalizedIdentityPhone = $waService->normalizePhone($identity);

        $user = User::where('email', $identity)
            ->orWhere('username', $identity)
            ->orWhere('phone', $identity)
            ->when(strlen($normalizedIdentityPhone) >= 9, function ($q) use ($normalizedIdentityPhone) {
                $q->orWhere('phone', $normalizedIdentityPhone);
            })
            ->first();

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors(['identity' => 'Akun dengan identitas tersebut tidak ditemukan dalam sistem.']);
        }

        if (!$user->is_active) {
            return back()
                ->withInput()
                ->withErrors(['identity' => 'Akun ini sedang dinonaktifkan oleh Administrator. Hubungi admin untuk aktivasi.']);
        }

        // Validasi konfirmasi Nomor WA atau Gmail harus cocok dengan data akun
        if ($channel === 'phone') {
            if (empty($user->phone)) {
                return back()
                    ->withInput()
                    ->withErrors(['confirm_contact' => 'Akun ini belum memiliki nomor WhatsApp terdaftar. Gunakan metode Gmail atau hubungi Administrator.']);
            }

            $inputPhone = $waService->normalizePhone($confirmContact);
            $userPhone = $waService->normalizePhone($user->phone);

            if (strlen($inputPhone) < 9 || $inputPhone !== $userPhone) {
                return back()
                    ->withInput()
                    ->withErrors(['confirm_contact' => 'Konfirmasi nomor WhatsApp tidak cocok dengan nomor yang terdaftar pada akun ini.']);
            }
        } else {
            if (empty($user->email)) {
                return back()
                    ->withInput()
                    ->withErrors(['confirm_contact' => 'Akun ini belum memiliki alamat Gmail/Email terdaftar. Gunakan metode WhatsApp.']);
            }

            if (mb_strtolower($confirmContact) !== mb_strtolower(trim($user->email))) {
                return back()
                    ->withInput()
                    ->withErrors(['confirm_contact' => 'Konfirmasi alamat Gmail/Email tidak cocok dengan email yang terdaftar pada akun ini.']);
            }
        }

        return $this->issueAndDispatchOtp($user, $channel, $confirmContact, $request, $waService);
    }

    public function resendCode(Request $request, WhatsappReminderService $waService)
    {
        $userId = session('reset_user_id');
        $channel = session('reset_channel', 'phone');
        $confirmContact = session('reset_confirm_contact');

        if (!$userId || !$confirmContact) {
            return redirect()->route('password.request')
                ->withErrors(['identity' => 'Sesi verifikasi berakhir. Silakan ulangi permintaan reset sandi.']);
        }

        $throttleKey = 'forgot-password-resend|' . $userId;
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['otp' => "Mohon tunggu {$seconds} detik sebelum meminta kode verifikasi baru."]);
        }
        RateLimiter::hit($throttleKey, 120);

        $user = User::find($userId);
        if (!$user || !$user->is_active) {
            return redirect()->route('password.request')
                ->withErrors(['identity' => 'Akun tidak ditemukan atau sedang nonaktif.']);
        }

        return $this->issueAndDispatchOtp($user, $channel, $confirmContact, $request, $waService, true);
    }

    public function showResetForm()
    {
        if (!session()->has('reset_user_id')) {
            return redirect()->route('password.request')
                ->withErrors(['identity' => 'Silakan ajukan permintaan reset sandi dan konfirmasi nomor WA / Gmail terlebih dahulu.']);
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'otp.required' => 'Kode verifikasi 6-digit wajib diisi.',
            'otp.size' => 'Kode verifikasi harus tepat 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $userId = session('reset_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['identity' => 'Sesi reset sandi telah berakhir. Silakan ulangi kembali.']);
        }

        $otpThrottleKey = 'reset-password-otp|' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($otpThrottleKey, 5)) {
            $seconds = RateLimiter::availableIn($otpThrottleKey);
            return back()
                ->withInput()
                ->withErrors(['otp' => "Terlalu banyak percobaan OTP salah. Silakan tunggu {$seconds} detik atau kirim ulang kode."]);
        }

        $resetRecord = DB::table('password_reset_tokens')->where('email', $user->email)->first();

        if (!$resetRecord || !Hash::check($request->input('otp'), $resetRecord->token)) {
            RateLimiter::hit($otpThrottleKey, 300);
            if (RateLimiter::attempts($otpThrottleKey) >= 5) {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            }

            return back()
                ->withInput()
                ->withErrors(['otp' => 'Kode verifikasi 6-digit yang Anda masukkan tidak valid atau salah.']);
        }

        // Cek kadaluarsa (15 menit)
        if (now()->diffInMinutes($resetRecord->created_at) > 15) {
            return back()
                ->withInput()
                ->withErrors(['otp' => 'Kode verifikasi telah kadaluarsa (lebih dari 15 menit). Silakan kirim ulang kode.']);
        }

        RateLimiter::clear($otpThrottleKey);

        // Update password baru & rotasi remember_token
        $user->forceFill([
            'password' => Hash::make($request->input('password')),
            'remember_token' => Str::random(60),
        ])->save();

        // Hapus token reset
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        $request->session()->regenerate();

        AccessLog::record(
            'activity',
            "Kata sandi berhasil diperbarui via verifikasi " . strtoupper((string) session('reset_channel', 'email')) . " untuk akun: {$user->username}",
            $user,
            $request
        );

        session()->forget([
            'reset_user_id',
            'reset_user_name',
            'reset_user_email',
            'reset_user_phone',
            'reset_channel',
            'reset_confirm_contact',
            'reset_masked_contact',
            'reset_delivery_status',
            'reset_delivery_message',
            'reset_demo_otp',
        ]);

        return redirect()->route('login')
            ->with('success', "Kata sandi untuk akun {$user->name} berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.");
    }

    /**
     * Buat OTP baru, simpan hash ke DB, dan kirim ke WhatsApp Bot atau Email/Gmail.
     */
    private function issueAndDispatchOtp(
        User $user,
        string $channel,
        string $confirmContact,
        Request $request,
        WhatsappReminderService $waService,
        bool $isResend = false
    ) {
        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        $deliverySent = false;
        $deliveryMessage = '';
        $maskedContact = $channel === 'phone'
            ? $this->maskPhone((string) $user->phone)
            : $this->maskEmail((string) $user->email);

        if ($channel === 'phone') {
            $waMessage = "🔐 *KODE VERIFIKASI RESET PASSWORD — logistiktocbot*\n\n"
                . "Halo *{$user->name}*,\n"
                . "Anda mengajukan permintaan reset kata sandi.\n\n"
                . "Kode Verifikasi (OTP): *{$otp}*\n"
                . "Berlaku selama *15 menit*.\n\n"
                . "_Jangan bagikan kode ini kepada siapa pun. Abaikan pesan ini jika Anda tidak merasa mengajukan reset sandi._";

            $waRes = $waService->sendRawMessage((string) $user->phone, $waMessage);
            $deliverySent = (bool) ($waRes['success'] ?? false);
            $deliveryMessage = $deliverySent
                ? "Kode verifikasi 6-digit telah dikirim ke WhatsApp {$maskedContact}."
                : ($waRes['message'] ?? 'Bot WA sedang offline.');
        } else {
            $mailer = config('mail.default');
            if ($mailer && !in_array($mailer, ['log', 'array'], true)) {
                try {
                    Mail::raw(
                        "Halo {$user->name},\n\n"
                        . "Kode Verifikasi (OTP) reset kata sandi LOGISTIK.TOC Anda adalah: {$otp}\n"
                        . "Kode berlaku selama 15 menit.\n\n"
                        . "Jangan bagikan kode ini kepada siapa pun.",
                        function ($msg) use ($user) {
                            $msg->to($user->email, $user->name)
                                ->subject('Kode Verifikasi Reset Password — LOGISTIK.TOC');
                        }
                    );
                    $deliverySent = true;
                    $deliveryMessage = "Kode verifikasi 6-digit telah dikirim ke Gmail {$maskedContact}.";
                } catch (\Throwable $e) {
                    Log::warning('Gagal kirim email OTP reset password: ' . $e->getMessage());
                    $deliverySent = false;
                    $deliveryMessage = 'Server SMTP Gmail belum terhubung.';
                }
            } else {
                $deliverySent = false;
                $deliveryMessage = 'Mailer masih dalam mode lokal (SMTP Gmail belum dikonfigurasi).';
            }
        }

        // Di lingkungan local/testing, sediakan OTP fallback hanya jika pengiriman eksternal tidak aktif
        $fallbackOtp = (!$deliverySent && app()->environment(['local', 'testing'])) ? $otp : null;

        session([
            'reset_user_id' => $user->id,
            'reset_user_name' => $user->name,
            'reset_user_email' => $user->email,
            'reset_user_phone' => $user->phone,
            'reset_channel' => $channel,
            'reset_confirm_contact' => $confirmContact,
            'reset_masked_contact' => $maskedContact,
            'reset_delivery_status' => $deliverySent ? 'sent' : 'fallback',
            'reset_delivery_message' => $deliveryMessage,
            'reset_demo_otp' => $fallbackOtp,
        ]);

        AccessLog::record(
            'activity',
            ($isResend ? 'Kirim ulang' : 'Permintaan') . " kode verifikasi reset sandi akun {$user->username} via " . strtoupper($channel) . " ({$maskedContact})",
            $user,
            $request
        );

        $flashMsg = $deliverySent
            ? $deliveryMessage . ' Silakan periksa pesan masuk Anda lalu masukkan kode OTP dan kata sandi baru.'
            : "Konfirmasi {$maskedContact} berhasil! {$deliveryMessage}";

        return redirect()->route('password.reset')->with('success', $flashMsg);
    }

    private function maskPhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digits) <= 6) {
            return $phone;
        }

        return substr($digits, 0, 4) . str_repeat('*', max(2, strlen($digits) - 7)) . substr($digits, -3);
    }

    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return $email;
        }
        [$local, $domain] = explode('@', $email, 2);
        $prefix = substr($local, 0, min(2, strlen($local)));

        return $prefix . str_repeat('*', max(2, strlen($local) - 2)) . '@' . $domain;
    }
}
