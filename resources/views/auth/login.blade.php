<!DOCTYPE html>
<html lang="id" class="h-full bg-[#040C10]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGISTIK.TOC — Secure System Terminal (Korps Brimob Polri)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        (function () {
            try {
                var savedTheme = localStorage.getItem('logiscan-theme') || 'cyber';
                if (savedTheme === 'aero') {
                    document.documentElement.classList.add('theme-aero');
                    document.documentElement.setAttribute('data-aero-mood', localStorage.getItem('logiscan-aero-mood') || 'spatial');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'JetBrains Mono', monospace;
            background-color: #03080e;
        }

        /* Gerakan Mengambang Kamera Ruang Siber (Cinematic 3D Cyber Float) */
        @keyframes cyberPanMotion {
            0% {
                transform: scale(1.05) translate(0px, 0px);
            }
            25% {
                transform: scale(1.09) translate(-14px, -10px);
            }
            50% {
                transform: scale(1.13) translate(12px, -18px);
            }
            75% {
                transform: scale(1.08) translate(-8px, -6px);
            }
            100% {
                transform: scale(1.05) translate(0px, 0px);
            }
        }

        .cyber-bg-motion {
            animation: cyberPanMotion 28s ease-in-out infinite alternate;
            will-change: transform;
            backface-visibility: hidden;
            transform-style: preserve-3d;
        }

        /* Sapuan Sinar Laser Grid Horizon */
        @keyframes gridLaserSweep {
            0% {
                top: 100%;
                opacity: 0;
            }
            25% {
                opacity: 0.65;
            }
            75% {
                opacity: 0.65;
            }
            100% {
                top: 48%;
                opacity: 0;
            }
        }

        .laser-sweep-beam {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 5%, rgba(34, 211, 238, 0.25) 20%, #22d3ee 50%, #38bdf8 65%, rgba(34, 211, 238, 0.25) 80%, transparent 95%);
            box-shadow: 0 0 16px 2px rgba(34, 211, 238, 0.75);
            animation: gridLaserSweep 8s ease-in-out infinite;
        }

        .toc-card {
            background: linear-gradient(180deg, rgba(8, 20, 34, 0.86) 0%, rgba(5, 14, 24, 0.92) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(34, 211, 238, 0.42);
            box-shadow:
                0 0 60px -10px rgba(6, 182, 212, 0.40),
                0 30px 60px -15px rgba(0, 0, 0, 0.88),
                inset 0 1px 0 rgba(103, 232, 249, 0.28);
        }

        .toc-logo-ring {
            box-shadow:
                0 0 28px rgba(34, 211, 238, 0.65),
                0 0 8px rgba(45, 212, 191, 0.8),
                inset 0 0 12px rgba(34, 211, 238, 0.45);
        }

        .toc-title-glow {
            text-shadow: 0 0 16px rgba(34, 211, 238, 0.65);
        }

        /* Animasi Kedap-Kedip Neon untuk "By xZeyyOne" */
        @keyframes blinkXzeyyNeon {
            0%, 100% {
                opacity: 1;
                color: #22d3ee;
                text-shadow: 0 0 12px rgba(34, 211, 238, 0.95), 0 0 24px rgba(20, 184, 166, 0.75);
            }
            40% {
                opacity: 0.22;
                color: #67e8f9;
                text-shadow: none;
            }
            55% {
                opacity: 0.95;
                color: #22e6b8;
                text-shadow: 0 0 16px rgba(34, 230, 184, 0.9);
            }
            70% {
                opacity: 0.18;
                text-shadow: none;
            }
        }

        .blink-xzeyy {
            animation: blinkXzeyyNeon 1.8s infinite ease-in-out;
            display: inline-block;
        }

        .toc-input {
            background-color: rgba(25, 37, 52, 0.92);
            border: 1px solid rgba(71, 85, 105, 0.35);
            color: #f1f5f9;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .toc-input:focus {
            outline: none;
            border-color: rgba(34, 211, 238, 0.75);
            background-color: rgba(28, 42, 59, 0.98);
            box-shadow: 0 0 0 4px rgba(34, 211, 238, 0.16), 0 0 22px rgba(34, 211, 238, 0.26);
            transform: scale(1.01);
        }

        .toc-input::placeholder {
            color: #64748b;
        }

        .toc-btn-submit {
            position: relative;
            overflow: hidden;
            background: linear-gradient(90deg, #22e6b8 0%, #15c5e0 50%, #0b84f3 100%);
            box-shadow:
                0 0 28px -2px rgba(21, 197, 224, 0.60),
                0 8px 20px -4px rgba(11, 132, 243, 0.45);
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, filter 0.2s ease;
        }

        .toc-btn-submit:hover {
            filter: brightness(1.08);
            box-shadow:
                0 0 36px 0px rgba(34, 230, 184, 0.75),
                0 10px 24px -4px rgba(11, 132, 243, 0.6);
            transform: scale(1.025) translateY(-1px);
        }

        .toc-btn-submit:active {
            transform: translateY(0);
        }

        /* Fix browser autofill agar tidak berubah menjadi kotak putih menyilaukan */
        .toc-input:-webkit-autofill,
        .toc-input:-webkit-autofill:hover,
        .toc-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #152132 inset !important;
            -webkit-text-fill-color: #f1f5f9 !important;
            caret-color: #f1f5f9 !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-input:-webkit-autofill,
        html.theme-aero[data-aero-mood="daylight"] .toc-input:-webkit-autofill:hover,
        html.theme-aero[data-aero-mood="daylight"] .toc-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #f8fafc inset !important;
            -webkit-text-fill-color: #0f172a !important;
            caret-color: #0f172a !important;
        }

        /* ═══ TEMA GLASS (AERO GLASS / GOLD / LIGHT) KHUSUS HALAMAN LOGIN ═══ */
        .aero-aurora-bg { display: none; }
        html.theme-aero .aero-aurora-bg { display: block; }
        @keyframes aeroOrbFloat {
            0% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(24px, -18px) scale(1.06); }
            100% { transform: translate(-12px, 14px) scale(0.97); }
        }
        .aero-orb-1 { animation: aeroOrbFloat 16s ease-in-out infinite alternate; }
        .aero-orb-2 { animation: aeroOrbFloat 21s ease-in-out infinite alternate-reverse; }

        html.theme-aero body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            background: #080f1d !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] body {
            background: #090b10 !important;
        }
        html.theme-aero[data-aero-mood="daylight"] body {
            background: #eef3f9 !important;
            color: #0f172a !important;
        }
        html.theme-aero .laser-sweep-beam,
        html.theme-aero #cyber-particles-canvas,
        html.theme-aero .cyber-bg-motion { display: none !important; }
        html.theme-aero .toc-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.045) 100%) !important;
            backdrop-filter: blur(28px) saturate(165%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(165%) !important;
            border: 1px solid rgba(255, 255, 255, 0.20) !important;
            box-shadow: 0 1px 0 rgba(255,255,255,0.26) inset, 0 28px 64px -20px rgba(2, 6, 23, 0.82) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-card {
            background: linear-gradient(145deg, rgba(28, 32, 44, 0.90) 0%, rgba(14, 17, 24, 0.94) 100%) !important;
            border-color: rgba(212, 175, 99, 0.28) !important;
            box-shadow: 0 1px 0 rgba(255, 232, 179, 0.14) inset, 0 28px 64px -20px rgba(0, 0, 0, 0.85) !important;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-card {
            background: rgba(255, 255, 255, 0.90) !important;
            border-color: rgba(15, 23, 42, 0.10) !important;
            box-shadow: 0 1px 0 rgba(255,255,255,0.95) inset, 0 24px 50px -18px rgba(15, 23, 42, 0.16) !important;
            color: #0f172a !important;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-card h1,
        html.theme-aero[data-aero-mood="daylight"] .toc-card label { color: #0f172a !important; }
        html.theme-aero .toc-logo-ring {
            background: linear-gradient(135deg, #7dd3fc, #38bdf8, #818cf8) !important;
            box-shadow: 0 0 28px -4px rgba(125, 211, 252, 0.45) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-logo-ring {
            background: linear-gradient(135deg, #f3d78a, #d4af63, #a67c2e) !important;
            box-shadow: 0 0 28px -4px rgba(212, 175, 99, 0.45) !important;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-logo-ring {
            background: linear-gradient(135deg, #10b981, #0d7a63) !important;
            box-shadow: 0 8px 20px -6px rgba(13, 122, 99, 0.35) !important;
        }
        html.theme-aero .toc-title-glow { color: #7dd3fc !important; text-shadow: none !important; }
        html.theme-aero[data-aero-mood="sovereign"] .toc-title-glow { color: #e2be70 !important; }
        html.theme-aero[data-aero-mood="daylight"] .toc-title-glow { color: #0d7a63 !important; }
        html.theme-aero .blink-xzeyy { animation: none !important; color: #94a3b8 !important; text-shadow: none !important; }
        html.theme-aero .toc-input {
            background: rgba(15, 23, 42, 0.55) !important;
            border-color: rgba(255, 255, 255, 0.18) !important;
            box-shadow: none !important;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-input {
            background: #f8fafc !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        html.theme-aero .toc-input:focus {
            border-color: #7dd3fc !important;
            box-shadow: 0 0 0 3px rgba(125, 211, 252, 0.22) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-input:focus {
            border-color: #e2be70 !important;
            box-shadow: 0 0 0 3px rgba(212, 175, 99, 0.22) !important;
        }
        html.theme-aero .toc-btn-submit {
            background: linear-gradient(135deg, #7dd3fc 0%, #38bdf8 100%) !important;
            color: #061426 !important;
            box-shadow: 0 10px 26px -6px rgba(56, 189, 248, 0.45) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-btn-submit {
            background: linear-gradient(135deg, #ebd089 0%, #c99c43 100%) !important;
            color: #0A0C10 !important;
            box-shadow: 0 10px 26px -6px rgba(212, 175, 99, 0.45) !important;
        }
        html.theme-aero[data-aero-mood="daylight"] .toc-btn-submit {
            background: linear-gradient(135deg, #10b981 0%, #0d7a63 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 24px -6px rgba(13, 122, 99, 0.35) !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-slate-200 relative overflow-x-hidden select-none bg-[#03080e]">

    <!-- LAYER BACKGROUND CYBERSPACE BERGERAK & HIDUP -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <!-- 1. Motion Image Layer (Gerakan Mengambang Kamera Ruang Siber) -->
        <div class="cyber-bg-motion absolute -inset-[8%] bg-cover bg-bottom bg-no-repeat"
             style="background-image: url('{{ asset('images/bg-login.jpg') }}');"></div>

        <!-- 2. Dark Cyber Vignette & Floor Horizon Shadow -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#03080e]/60 via-[#03080e]/25 to-[#03080e]/85"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_30%,#03080e_90%)]"></div>

        <!-- 3. Sinar Laser Pemindai Grid Horizon -->
        <div class="laser-sweep-beam"></div>

        <!-- 4. Canvas Partikel Digital Melayang (Twinkling Floating Dust) -->
        <canvas id="cyber-particles-canvas" class="absolute inset-0 w-full h-full"></canvas>

        <!-- 5. Ambient Center Cyan Glow -->
        <div class="cyber-bg-motion absolute inset-0 flex items-center justify-center">
            <div class="w-[580px] h-[580px] rounded-full bg-cyan-500/10 blur-[130px]"></div>
        </div>

        <!-- 6. Aero Aurora Orbs (Khusus Mode Glass / Gold / Light) -->
        <div class="aero-aurora-bg absolute inset-0">
            <div class="aero-orb-1 absolute -top-28 -left-24 w-[480px] h-[480px] rounded-full bg-sky-500/25 blur-[120px]"></div>
            <div class="aero-orb-2 absolute -bottom-32 -right-24 w-[520px] h-[520px] rounded-full bg-indigo-500/20 blur-[130px]"></div>
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[380px] h-[380px] rounded-full bg-emerald-400/10 blur-[120px]"></div>
        </div>
    </div>

    <!-- Top Quick Theme Switcher -->
    <div class="relative z-20 flex items-center justify-end px-4 sm:px-6 pt-4">
        <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-900/70 backdrop-blur-md border border-white/15 text-[11px] font-semibold">
            <button type="button" onclick="setLoginTheme('cyber','spatial')" class="px-2.5 py-1 rounded-lg text-cyan-300 hover:bg-white/10 transition cursor-pointer">Cyber</button>
            <button type="button" onclick="setLoginTheme('aero','sovereign')" class="px-2.5 py-1 rounded-lg text-amber-300 hover:bg-white/10 transition cursor-pointer">Gold</button>
            <button type="button" onclick="setLoginTheme('aero','daylight')" class="px-2.5 py-1 rounded-lg text-emerald-300 hover:bg-white/10 transition cursor-pointer">Light</button>
            <button type="button" onclick="setLoginTheme('aero','spatial')" class="px-2.5 py-1 rounded-lg text-sky-300 hover:bg-white/10 transition cursor-pointer">Glass</button>
        </div>
    </div>
    <script>
        function setLoginTheme(t, m) {
            try { localStorage.setItem('logiscan-theme', t); localStorage.setItem('logiscan-aero-mood', m); } catch(e) {}
            document.documentElement.classList.remove('theme-aero', 'theme-cyber');
            if (t === 'aero') {
                document.documentElement.classList.add('theme-aero');
                document.documentElement.setAttribute('data-aero-mood', m);
            } else {
                document.documentElement.classList.add('theme-cyber');
            }
        }
    </script>

    <!-- Main Centered Login Container -->
    <main class="relative z-10 flex-1 flex flex-col items-center justify-center px-4 py-8">
        <div class="w-full max-w-[400px] toc-card rounded-[26px] px-8 pt-8 pb-8">

            <!-- Circular Logo Badge with Green Online Indicator -->
            <div class="relative mx-auto w-[96px] h-[96px] flex items-center justify-center">
                <!-- Outer Glowing Cyan Ring -->
                <div class="w-full h-full rounded-full p-[3px] bg-gradient-to-b from-cyan-300 via-teal-400 to-cyan-500 toc-logo-ring">
                    <div class="w-full h-full rounded-full bg-[#06121a] p-[3px] flex items-center justify-center overflow-hidden border border-cyan-300/40">
                        <img src="{{ asset('images/logo-toc.jpg') }}"
                             alt="Logo Korps Brimob Polri - Tactical Operation Centre Gegana"
                             class="w-full h-full rounded-full object-cover">
                    </div>
                </div>

                <!-- Green Active Dot Indicator (Top-Right) -->
                <span class="absolute -top-0.5 right-1 w-4 h-4 rounded-full bg-[#071720] border border-cyan-400/50 flex items-center justify-center shadow-[0_0_10px_rgba(34,211,238,0.5)]"
                      title="Terminal Online">
                    <span class="w-2 h-2 rounded-full bg-[#22c55e] shadow-[0_0_8px_#22c55e]"></span>
                </span>
            </div>

            <!-- Title & Creator Subtitle (Blinking Neon) -->
            <div class="text-center mt-5">
                <h1 class="text-[22px] font-extrabold tracking-wider text-white">
                    LOGISTIK.<span class="text-[#22d3ee] toc-title-glow">TOC</span>
                </h1>
                <p class="mt-1 text-[11px] font-bold tracking-wide blink-xzeyy">
                    By xZeyyOne
                </p>
            </div>

            <!-- Alert Notifications -->
            @if (session('success'))
                <div class="mt-5 px-3.5 py-2.5 rounded-xl border border-emerald-400/40 bg-emerald-500/10 text-[11px] font-semibold text-emerald-300 text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 px-3.5 py-2.5 rounded-xl border border-rose-400/50 bg-rose-500/10 text-[11px] font-semibold text-rose-300 text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Login Form (Username & Password Dikosongkan) -->
            <form action="{{ route('login.submit') }}" method="POST" class="mt-7 space-y-5" autocomplete="off">
                @csrf

                <!-- IDENTITAS_USERNAME -->
                <div>
                    <label for="login" class="block text-[10px] font-bold uppercase tracking-wider text-[#22d3ee]/90 mb-2">
                        IDENTITAS_USERNAME:
                    </label>
                    <div class="relative">
                        <input type="text"
                               id="login"
                               name="login"
                               value="{{ old('login') }}"
                               required
                               autofocus
                               placeholder="Masukkan username..."
                               class="ios-touch-target toc-input w-full pl-4 pr-11 py-3.5 rounded-xl text-xs font-medium tracking-wide select-text">
                        <div class="pointer-events-none absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#22d3ee]/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- KATA_SANDI / PIN -->
                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-wider text-[#22d3ee]/90 mb-2">
                        KATA_SANDI / PIN:
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               value=""
                               required
                               placeholder="Masukkan kata sandi / PIN..."
                               class="ios-touch-target toc-input w-full pl-4 pr-11 py-3.5 rounded-xl text-xs font-medium tracking-widest select-text">
                        <button type="button"
                                onclick="togglePassVisibility()"
                                id="btn-toggle-pass"
                                title="Tampilkan / Sembunyikan Kata Sandi"
                                class="ios-touch-target absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#22d3ee]/70 hover:text-[#22d3ee] transition-colors">
                            <!-- Eye Icon -->
                            <svg id="icon-eye-open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <!-- Eye Off Icon -->
                            <svg id="icon-eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="remember" value="1">
                <input type="hidden" name="latitude" id="login_lat" value="">
                <input type="hidden" name="longitude" id="login_lng" value="">

                <!-- Lupa Password & Submit Section -->
                <div class="flex items-center justify-between text-xs pt-0.5">
                    <span class="text-[10px] text-slate-500 font-mono tracking-wider">TOC SECURE AUTH</span>
                    <a href="{{ route('password.request') }}"
                       class="text-[11px] font-bold text-[#22d3ee] hover:text-cyan-200 hover:underline transition-colors">
                        Lupa Kata Sandi / PIN?
                    </a>
                </div>

                <!-- Submit Button: BUKA_AKSES_SISTEM -->
                <div class="pt-1">
                    <button type="submit"
                            class="ios-touch-target toc-btn-submit w-full py-3.5 px-5 rounded-xl text-[#04121C] font-extrabold text-xs tracking-wider uppercase flex items-center justify-center gap-2.5">
                        <svg class="w-4 h-4 stroke-[2.4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>BUKA_AKSES_SISTEM</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Caption Below Card -->
        <div class="mt-5 text-center text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.22em] text-[#22d3ee]/75">
            POLRI &bull; CREATED BY XZEYYONE &bull; SECURE SYSTEM TERMINAL
        </div>
    </main>

    <!-- Bottom Full-Width Footer Bar -->
    <footer class="relative z-10 w-full px-6 sm:px-10 py-3.5 border-t border-cyan-500/10 bg-[#03090D]/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[10px] sm:text-[11px]">
        <div class="text-slate-500 tracking-wide text-center sm:text-left">
            &copy; {{ date('Y') }} INVENTARIS TOC &bull; KORPS BRIMOB POLRI &bull; Dikelola oleh Tim Logistik
        </div>
        <div class="text-[#22d3ee]/85 font-semibold tracking-wider text-center sm:text-right">
            Created By xZeyyOne &bull; ALL RIGHTS RESERVED
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    var latEl = document.getElementById('login_lat');
                    var lngEl = document.getElementById('login_lng');
                    if (latEl && lngEl) {
                        latEl.value = position.coords.latitude;
                        lngEl.value = position.coords.longitude;
                    }
                }, function (error) {
                    // Fallback tenang jika izin lokasi browser dinonaktifkan
                }, {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0
                });
            }
        });

        function togglePassVisibility() {
            var passInput = document.getElementById('password');
            var eyeOpen = document.getElementById('icon-eye-open');
            var eyeClosed = document.getElementById('icon-eye-closed');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        // Partikel Cahaya Digital Melayang (Twinkling Floating Cyber Stardust)
        (function initCyberParticles() {
            var canvas = document.getElementById('cyber-particles-canvas');
            if (!canvas) return;
            var ctx = canvas.getContext('2d');
            var particles = [];
            var maxParticles = 46;
            var width, height;

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize, { passive: true });
            resize();

            function createParticle(fromBottom) {
                return {
                    x: Math.random() * width,
                    y: fromBottom ? height + Math.random() * 25 : Math.random() * height,
                    radius: Math.random() * 1.6 + 0.6,
                    vx: (Math.random() - 0.5) * 0.35,
                    vy: -(Math.random() * 0.55 + 0.22),
                    alpha: Math.random() * 0.5 + 0.25,
                    pulseSpeed: Math.random() * 0.02 + 0.008,
                    color: Math.random() > 0.4 ? 'rgba(34, 211, 238, ' : 'rgba(56, 189, 248, '
                };
            }

            for (var i = 0; i < maxParticles; i++) {
                particles.push(createParticle(false));
            }

            var animId;
            function render() {
                ctx.clearRect(0, 0, width, height);

                for (var i = 0; i < particles.length; i++) {
                    var p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.alpha += Math.sin(Date.now() * p.pulseSpeed) * 0.008;

                    if (p.alpha < 0.15) p.alpha = 0.15;
                    if (p.alpha > 0.85) p.alpha = 0.85;

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fillStyle = p.color + p.alpha + ')';
                    ctx.shadowColor = '#22d3ee';
                    ctx.shadowBlur = p.radius * 3.5;
                    ctx.fill();

                    // Reset jika partikel keluar layar
                    if (p.y < -10 || p.x < -10 || p.x > width + 10) {
                        particles[i] = createParticle(true);
                    }
                }

                animId = requestAnimationFrame(render);
            }

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    cancelAnimationFrame(animId);
                } else {
                    animId = requestAnimationFrame(render);
                }
            });

            render();
        })();
    </script>
</body>
</html>
