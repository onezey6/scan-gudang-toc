<!DOCTYPE html>
<html lang="id" class="h-full bg-[#040C10]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Portal internal manajemen inventaris gudang, pemindaian barcode barang, dan pencatatan serah terima logistik LOGISTIK.TOC.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="LOGISTIK.TOC — Sistem Manajemen Inventaris Gudang">
    <meta property="og:description" content="Portal internal manajemen inventaris gudang, pemindaian barcode barang, dan pencatatan serah terima logistik.">
    <meta property="og:image" content="{{ asset('images/logo-toc-login.jpg') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-toc-login.jpg') }}">
    <title>LOGISTIK.TOC — Sistem Manajemen Inventaris Gudang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        (function () {
            try {
                var savedTheme = localStorage.getItem('logiscan-theme') || 'cyber';
                if (savedTheme === 'aero') {
                    var mood = localStorage.getItem('logiscan-aero-mood') || 'spatial';
                    if (mood === 'daylight') mood = 'spatial';
                    document.documentElement.classList.add('theme-aero');
                    document.documentElement.setAttribute('data-aero-mood', mood);
                    if (mood === 'sovereign') {
                        document.documentElement.classList.add('gold-lamp-off');
                    } else if (mood === 'spatial') {
                        document.documentElement.classList.add('glass-unplugged');
                    }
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

        /* Animasi Logo TOC Menyala & Hidup (60fps GPU-composited) */
        @keyframes tocLogoSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes tocLogoBreathe {
            0%, 100% { opacity: 0.55; transform: scale(0.95); }
            50% { opacity: 1; transform: scale(1.12); }
        }
        @keyframes tocLogoFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-3.5px); }
        }
        @keyframes tocLogoPulseWave {
            0% { transform: scale(0.96); opacity: 0.65; }
            100% { transform: scale(1.32); opacity: 0; }
        }
        @keyframes tocLogoShimmer {
            0% { transform: translateX(-160%) rotate(25deg); }
            32%, 100% { transform: translateX(200%) rotate(25deg); }
        }

        .toc-live-logo {
            position: relative;
            width: 98px;
            height: 98px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: tocLogoFloat 3.8s ease-in-out infinite;
            --logo-c1: #22d3ee;
            --logo-c2: #10b981;
            --logo-c3: #a7f3d0;
            --logo-aura1: rgba(34, 211, 238, 0.52);
            --logo-aura2: rgba(16, 185, 129, 0.22);
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-live-logo {
            --logo-c1: #fbbf24;
            --logo-c2: #d4af37;
            --logo-c3: #fef08a;
            --logo-aura1: rgba(251, 191, 36, 0.48);
            --logo-aura2: rgba(212, 175, 55, 0.20);
        }
        html.theme-aero[data-aero-mood="spatial"] .toc-live-logo {
            --logo-c1: #38bdf8;
            --logo-c2: #2dd4bf;
            --logo-c3: #e0f2fe;
            --logo-aura1: rgba(56, 189, 248, 0.52);
            --logo-aura2: rgba(45, 212, 191, 0.22);
        }
        .toc-live-aura {
            position: absolute;
            inset: -12px;
            border-radius: 999px;
            background: radial-gradient(circle, var(--logo-aura1) 0%, var(--logo-aura2) 45%, transparent 72%);
            animation: tocLogoBreathe 2.9s ease-in-out infinite;
            pointer-events: none;
        }
        .toc-live-pulse {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            border: 1.5px solid var(--logo-c1);
            animation: tocLogoPulseWave 2.7s cubic-bezier(0.2, 0.8, 0.3, 1) infinite;
            pointer-events: none;
        }
        .toc-live-ticks {
            position: absolute;
            inset: -6px;
            border-radius: 999px;
            border: 1px dashed var(--logo-c1);
            opacity: 0.42;
            animation: tocLogoSpin 18s linear infinite reverse;
            pointer-events: none;
        }
        .toc-live-spin {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            background: conic-gradient(from 0deg, transparent 0deg, var(--logo-c1) 65deg, var(--logo-c3) 105deg, transparent 175deg, transparent 215deg, var(--logo-c2) 285deg, var(--logo-c1) 330deg, transparent 360deg);
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 2.5px));
            mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 2.5px));
            animation: tocLogoSpin 3.8s linear infinite;
            pointer-events: none;
        }
        .toc-live-core {
            position: relative;
            width: 90px;
            height: 90px;
            border-radius: 999px;
            overflow: hidden;
            border: 1.5px solid rgba(103, 232, 249, 0.42);
            background: #040c14;
            box-shadow: inset 0 0 18px var(--logo-aura2);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-live-core {
            border-color: rgba(251, 191, 36, 0.50);
        }
        .toc-live-logo:hover .toc-live-core { transform: scale(1.06); }
        .toc-live-core img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.13);
            display: block;
        }
        .toc-live-core::after {
            content: '';
            position: absolute;
            inset: -30%;
            width: 48%;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.35) 50%, transparent 100%);
            animation: tocLogoShimmer 4.2s ease-in-out infinite;
            pointer-events: none;
        }
        @media (prefers-reduced-motion: reduce) {
            .toc-live-logo, .toc-live-aura, .toc-live-pulse, .toc-live-ticks, .toc-live-spin, .toc-live-core::after {
                animation: none !important;
            }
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
        html.theme-aero #live-bg-canvas,
        html.theme-aero .cyber-bg-motion { display: none !important; }
        html.theme-aero .toc-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.045) 100%) !important;
            backdrop-filter: blur(28px) saturate(165%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(165%) !important;
            border: 1px solid rgba(255, 255, 255, 0.20) !important;
            box-shadow: 0 1px 0 rgba(255,255,255,0.26) inset, 0 28px 64px -20px rgba(2, 6, 23, 0.82) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-card {
            background: linear-gradient(155deg, rgba(24, 19, 14, 0.92) 0%, rgba(12, 10, 8, 0.96) 100%) !important;
            border-color: rgba(212, 175, 99, 0.34) !important;
            box-shadow: 0 1px 0 rgba(255, 232, 179, 0.16) inset, 0 0 60px -18px rgba(244, 168, 72, 0.22), 0 28px 64px -20px rgba(0, 0, 0, 0.88) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-card label {
            color: rgba(226, 190, 112, 0.92) !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-card svg,
        html.theme-aero[data-aero-mood="sovereign"] #btn-toggle-pass,
        html.theme-aero[data-aero-mood="sovereign"] .toc-card a {
            color: #e2be70 !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-btn-submit svg {
            color: #0A0C10 !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .toc-input {
            background: rgba(16, 13, 10, 0.72) !important;
            border-color: rgba(212, 175, 99, 0.22) !important;
            color: #fef3c7 !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .blink-xzeyy {
            color: #d4af63 !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] main > div:last-child,
        html.theme-aero[data-aero-mood="sovereign"] footer .text-\[\#22d3ee\]\/85 {
            color: rgba(226, 190, 112, 0.82) !important;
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

        /* ═══ 3D TILT, SPRING ENTRANCE & VAULT CORNER-CLOSE ANIMATION ═══ */
        .tilt-stage { perspective: 1100px; }
        .toc-card {
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            will-change: transform;
        }
        .card-glare {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
            background: radial-gradient(
                circle 240px at var(--glare-x, 50%) var(--glare-y, 50%),
                rgba(255, 255, 255, 0.12) 0%,
                rgba(34, 211, 238, 0.06) 35%,
                transparent 70%
            );
            z-index: 2;
        }
        .toc-card.is-tilting .card-glare { opacity: 1; }

        @keyframes springCardIn {
            0%   { opacity: 0; transform: translateY(30px) scale(0.92) rotateX(6deg); }
            62%  { opacity: 1; transform: translateY(-4px) scale(1.015) rotateX(-1deg); }
            100% { opacity: 1; transform: translateY(0) scale(1) rotateX(0deg); }
        }
        .spring-card-enter {
            animation: springCardIn 0.72s cubic-bezier(0.22, 1.35, 0.36, 1) both;
        }

        /* Dua pintu diagonal (ujung atas-kiri & bawah-kanan) menutup saat submit login */
        .corner-door {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 30;
            background: linear-gradient(145deg, rgba(6, 18, 32, 0.97), rgba(3, 9, 18, 0.99));
            will-change: transform;
            backface-visibility: hidden;
            transition: transform 0.50s cubic-bezier(0.22, 1, 0.36, 1);
        }
        html.theme-aero[data-aero-mood="daylight"] .corner-door {
            background: linear-gradient(145deg, rgba(241, 245, 249, 0.96), rgba(226, 232, 240, 0.98));
        }
        html.theme-aero[data-aero-mood="sovereign"] .corner-door {
            background: linear-gradient(145deg, rgba(20, 22, 30, 0.96), rgba(10, 12, 18, 0.98));
        }
        .corner-door.tl {
            clip-path: polygon(0 0, 100% 0, 0 100%);
            border-bottom: 2px solid #22d3ee;
            box-shadow: 0 0 24px rgba(34, 211, 238, 0.65);
            transform: translate(-102%, -102%);
        }
        .corner-door.br {
            clip-path: polygon(100% 0, 100% 100%, 0 100%);
            border-top: 2px solid #22d3ee;
            box-shadow: 0 0 24px rgba(34, 211, 238, 0.65);
            transform: translate(102%, 102%);
        }
        .toc-card.is-vault-closing {
            transform: scale(0.95) !important;
            transition: transform 0.55s cubic-bezier(0.34, 1.35, 0.64, 1) !important;
        }
        .toc-card.is-vault-closing .corner-door.tl,
        .toc-card.is-vault-closing .corner-door.br {
            transform: translate(0, 0);
        }
        .vault-seal-badge {
            position: absolute;
            inset: 0;
            z-index: 35;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0;
            transform: scale(0.8);
            transition: opacity 0.28s 0.28s ease, transform 0.36s 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .toc-card.is-vault-closing .vault-seal-badge {
            opacity: 1;
            transform: scale(1);
        }
        @media (prefers-reduced-motion: reduce) {
            .spring-card-enter { animation: none !important; }
        }

        /* ═══ LAMP LOGIN ANIMATION (KHUSUS TEMA GOLD / SOVEREIGN) ═══ */
        .gold-lamp-stage,
        .gold-lamp-room-glow { display: none; }

        html.theme-aero[data-aero-mood="sovereign"] body {
            background: #100c08 !important;
            transition: background-color 0.55s ease;
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off body {
            background: #080605 !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .aero-aurora-bg {
            display: none !important;
        }

        html.theme-aero[data-aero-mood="sovereign"] .gold-lamp-room-glow {
            display: block;
            opacity: 1;
            transition: opacity 0.6s ease;
            background:
                radial-gradient(ellipse 68% 78% at 28% 42%, rgba(245, 166, 66, 0.24) 0%, rgba(180, 105, 30, 0.09) 46%, transparent 74%),
                radial-gradient(ellipse 50% 55% at 72% 52%, rgba(212, 175, 99, 0.08) 0%, transparent 70%);
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off .gold-lamp-room-glow {
            opacity: 0;
        }
        html.theme-aero[data-aero-mood="sovereign"] .gold-lamp-stage {
            display: none;
        }
        @media (min-width: 768px) {
            html.theme-aero[data-aero-mood="sovereign"] .gold-lamp-stage {
                display: flex;
            }
            html.theme-aero[data-aero-mood="sovereign"] .gold-split-wrap {
                justify-content: space-between;
                gap: 5rem;
                padding-inline: 1.5rem;
            }
        }
        .gold-lamp-cone {
            position: absolute;
            top: 122px;
            left: 50%;
            transform: translateX(-50%);
            width: 540px;
            height: 440px;
            clip-path: polygon(36% 0%, 64% 0%, 100% 100%, 0% 100%);
            background: linear-gradient(180deg, rgba(255, 214, 145, 0.34) 0%, rgba(244, 168, 72, 0.14) 45%, rgba(244, 168, 72, 0.02) 85%, transparent 100%);
            pointer-events: none;
            opacity: 1;
            transition: opacity 0.45s ease;
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off .gold-lamp-cone {
            opacity: 0;
        }
        .gold-lamp-shade {
            fill: url(#goldLampLit);
            filter: drop-shadow(0 0 28px rgba(251, 189, 98, 0.55));
            transition: fill 0.4s ease, filter 0.4s ease;
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off .gold-lamp-shade {
            fill: #2c241d;
            filter: none;
        }
        .gold-lamp-bulb {
            opacity: 1;
            transition: opacity 0.35s ease;
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off .gold-lamp-bulb {
            opacity: 0.15;
        }
        .gold-pull-cord {
            cursor: grab;
            touch-action: none;
            transform-origin: 146px 138px;
            transition: transform 0.42s cubic-bezier(0.34, 1.85, 0.64, 1);
        }
        .gold-pull-cord.is-dragging {
            cursor: grabbing;
            transition: none !important;
        }
        .gold-pull-cord.is-pulled {
            transform: translateY(18px) scaleY(1.10);
        }
        .gold-mobile-lamp-btn { display: none; }
        @media (max-width: 767px) {
            html.theme-aero[data-aero-mood="sovereign"] .gold-mobile-lamp-btn {
                display: inline-flex;
            }
        }
        html.theme-aero[data-aero-mood="sovereign"] #toc-login-card {
            transition: opacity 0.5s ease, filter 0.5s ease, transform 0.55s cubic-bezier(0.34, 1.35, 0.64, 1);
        }
        html.theme-aero[data-aero-mood="sovereign"].gold-lamp-off #toc-login-card {
            opacity: 0.22 !important;
            filter: brightness(0.42) !important;
            transform: translateY(14px) scale(0.97) !important;
            pointer-events: none !important;
            user-select: none !important;
        }
        html.theme-aero[data-aero-mood="sovereign"] .corner-door.tl { border-bottom-color: #e2be70; box-shadow: 0 0 24px rgba(212, 175, 99, 0.55); }
        html.theme-aero[data-aero-mood="sovereign"] .corner-door.br { border-top-color: #e2be70; box-shadow: 0 0 24px rgba(212, 175, 99, 0.55); }

        /* ═══ POWER-PLUG GLASS LOGIN ANIMATION (KHUSUS TEMA GLASS / SPATIAL) ═══ */
        .glass-plug-stage,
        .glass-mobile-plug-btn { display: none; }

        @media (min-width: 768px) {
            html.theme-aero[data-aero-mood="spatial"] .glass-plug-stage {
                display: flex;
                flex: 1;
                max-width: 440px;
                margin-right: -2px;
            }
            html.theme-aero[data-aero-mood="spatial"] .gold-split-wrap {
                justify-content: center;
                gap: 0;
                padding-inline: 1rem;
            }
        }
        /* Efek Shockwave & Percikan Listrik saat Steker Tercolok */
        .glass-shockwave {
            transform-origin: 58px 110px;
            opacity: 0;
            pointer-events: none;
        }
        .glass-plug-stage.is-sparking .glass-shockwave {
            animation: powerShockwave 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes powerShockwave {
            0%   { opacity: 0.95; transform: scale(0.35); stroke-width: 4; }
            100% { opacity: 0; transform: scale(2.1); stroke-width: 0.5; }
        }
        .glass-spark-dot {
            opacity: 0;
            pointer-events: none;
        }
        .glass-plug-stage.is-sparking .glass-spark-dot {
            animation: sparkBurst 0.55s ease-out forwards;
        }
        @keyframes sparkBurst {
            0%   { opacity: 1; transform: translate(0, 0) scale(1.2); }
            100% { opacity: 0; transform: translate(var(--sx, 18px), var(--sy, -18px)) scale(0.2); }
        }
        @keyframes cardPowerSurge {
            0%   { box-shadow: 0 1px 0 rgba(255,255,255,0.26) inset, 0 28px 64px -20px rgba(2, 6, 23, 0.82); }
            45%  { box-shadow: 0 0 0 2px rgba(125, 211, 252, 0.85), 0 0 55px rgba(56, 189, 248, 0.55), 0 28px 64px -20px rgba(2, 6, 23, 0.85); }
            100% { box-shadow: 0 1px 0 rgba(255,255,255,0.26) inset, 0 28px 64px -20px rgba(2, 6, 23, 0.82); }
        }
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card.is-power-surge {
            animation: cardPowerSurge 0.75s ease-out;
        }
        @media (max-width: 767px) {
            html.theme-aero[data-aero-mood="spatial"] .glass-mobile-plug-btn {
                display: inline-flex;
            }
        }
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card {
            transition: opacity 0.5s ease, filter 0.5s ease, transform 0.55s cubic-bezier(0.34, 1.35, 0.64, 1);
        }
        html.theme-aero[data-aero-mood="spatial"].glass-unplugged #toc-login-card {
            opacity: 0.24 !important;
            filter: brightness(0.48) saturate(0.5) !important;
            transform: translateY(12px) scale(0.97) !important;
            pointer-events: none !important;
            user-select: none !important;
        }
        .glass-socket-glow {
            opacity: 0.95;
            transition: opacity 0.4s ease, filter 0.4s ease;
        }
        html.theme-aero[data-aero-mood="spatial"].glass-unplugged .glass-socket-glow {
            opacity: 0.28;
        }
        .glass-plug-group {
            cursor: grab;
            touch-action: none;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .glass-plug-group.is-dragging {
            cursor: grabbing;
            transition: none !important;
        }
        .glass-cable-energy {
            stroke-dasharray: 22 68;
            animation: cableFlow 1.05s linear infinite;
            opacity: 1;
            transition: opacity 0.35s ease;
        }
        .glass-cable-photon {
            stroke-dasharray: 8 82;
            animation: cableFlow 0.72s linear infinite;
            opacity: 1;
            transition: opacity 0.35s ease;
        }
        html.theme-aero[data-aero-mood="spatial"].glass-unplugged .glass-cable-energy,
        html.theme-aero[data-aero-mood="spatial"].glass-unplugged .glass-cable-photon {
            opacity: 0;
            animation: none;
        }
        @keyframes cableFlow {
            from { stroke-dashoffset: 90; }
            to   { stroke-dashoffset: 0; }
        }

        /* Prism Bloom & Glass Dissolve (Khusus Tema Glass) */
        .glass-prism-bloom {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            z-index: 1;
            background: conic-gradient(
                from 140deg at 50% 50%,
                rgba(56, 189, 248, 0.34),
                rgba(129, 140, 248, 0.28),
                rgba(192, 132, 252, 0.26),
                rgba(45, 212, 191, 0.28),
                rgba(56, 189, 248, 0.34)
            );
            filter: blur(22px);
            transform: scale(0.92);
            transition: opacity 0.55s ease, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card.is-power-surge .glass-prism-bloom,
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card.is-glass-dissolve .glass-prism-bloom {
            opacity: 1;
            transform: scale(1.12);
        }
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card.is-glass-dissolve > *:not(.glass-prism-bloom):not(.glass-dissolve-badge) {
            opacity: 0 !important;
            filter: blur(12px) !important;
            transform: scale(1.04) translateY(-8px) !important;
            transition: opacity 0.55s ease, filter 0.55s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1) !important;
        }
        .glass-dissolve-badge {
            position: absolute;
            inset: 0;
            z-index: 40;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0;
            transform: scale(0.85);
            transition: opacity 0.35s 0.2s ease, transform 0.45s 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        html.theme-aero[data-aero-mood="spatial"] #toc-login-card.is-glass-dissolve .glass-dissolve-badge {
            opacity: 1;
            transform: scale(1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-slate-200 relative overflow-x-hidden select-none bg-[#03080e]">

    <!-- LAYER BACKGROUND CYBERSPACE BERGERAK & HIDUP -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <!-- 1. Live Data Stream (opsi C — palet disetujui, lihat js/login-live-bg.js) -->
        <canvas id="live-bg-canvas" aria-hidden="true" class="absolute inset-0 w-full h-full"></canvas>

        <!-- 2. Ambient Center Cyan Glow -->
        <div class="cyber-bg-motion absolute inset-0 flex items-center justify-center">
            <div class="w-[580px] h-[580px] rounded-full bg-cyan-500/10 blur-[130px]"></div>
        </div>

        <!-- 3. Dark Cyber Vignette & Floor Horizon Shadow -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#03080e]/60 via-[#03080e]/25 to-[#03080e]/85"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_30%,#03080e_90%)]"></div>

        <!-- 4. Aero Aurora Orbs (Khusus Mode Glass / Gold / Light) -->
        <div class="aero-aurora-bg absolute inset-0">
            <div class="aero-orb-1 absolute -top-28 -left-24 w-[480px] h-[480px] rounded-full bg-sky-500/25 blur-[120px]"></div>
            <div class="aero-orb-2 absolute -bottom-32 -right-24 w-[520px] h-[520px] rounded-full bg-indigo-500/20 blur-[130px]"></div>
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[380px] h-[380px] rounded-full bg-emerald-400/10 blur-[120px]"></div>
        </div>

        <!-- 5. Warm Room Glow (Khusus Tema Gold) -->
        <div class="gold-lamp-room-glow absolute inset-0"></div>
    </div>

    <!-- Top Quick Theme Switcher -->
    <div class="relative z-20 flex items-center justify-between px-4 sm:px-6 pt-4">
        <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/65 backdrop-blur-md border border-white/10 text-[11px] font-medium text-slate-300">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
            <span>Sistem Inventaris Gudang</span>
        </div>
        <div class="ml-auto inline-flex items-center gap-1 p-1 rounded-xl bg-slate-900/75 backdrop-blur-md border border-white/15 text-[11px] font-semibold font-sans">
            <button type="button" id="theme-btn-cyber" onclick="setLoginTheme('cyber','spatial')" class="px-3 py-1 rounded-lg text-cyan-300 hover:bg-white/10 transition cursor-pointer">Cyber</button>
            <button type="button" id="theme-btn-gold" onclick="setLoginTheme('aero','sovereign')" class="px-3 py-1 rounded-lg text-amber-300 hover:bg-white/10 transition cursor-pointer">Gold</button>
            <button type="button" id="theme-btn-glass" onclick="setLoginTheme('aero','spatial')" class="px-3 py-1 rounded-lg text-sky-300 hover:bg-white/10 transition cursor-pointer">Glass</button>
        </div>
    </div>
    <script>
        function syncThemeSwitcherButtons() {
            var htmlEl = document.documentElement;
            var isAero = htmlEl.classList.contains('theme-aero');
            var mood = htmlEl.getAttribute('data-aero-mood');
            var activeId = !isAero ? 'theme-btn-cyber' : (mood === 'sovereign' ? 'theme-btn-gold' : 'theme-btn-glass');
            ['theme-btn-cyber', 'theme-btn-gold', 'theme-btn-glass'].forEach(function (id) {
                var btn = document.getElementById(id);
                if (!btn) return;
                if (id === activeId) {
                    btn.classList.add('bg-white/15', 'ring-1', 'ring-white/25', 'shadow-sm');
                } else {
                    btn.classList.remove('bg-white/15', 'ring-1', 'ring-white/25', 'shadow-sm');
                }
            });
        }
        function setLoginTheme(t, m) {
            try { localStorage.setItem('logiscan-theme', t); localStorage.setItem('logiscan-aero-mood', m); } catch(e) {}
            document.documentElement.classList.remove('theme-aero', 'theme-cyber', 'gold-lamp-off', 'glass-unplugged');
            if (t === 'aero') {
                document.documentElement.classList.add('theme-aero');
                document.documentElement.setAttribute('data-aero-mood', m);
                if (m === 'sovereign') {
                    document.documentElement.classList.add('gold-lamp-off');
                } else if (m === 'spatial') {
                    document.documentElement.classList.add('glass-unplugged');
                }
            } else {
                document.documentElement.classList.add('theme-cyber');
            }
            syncThemeSwitcherButtons();
            if (typeof syncGoldLampHint === 'function') syncGoldLampHint();
            if (typeof syncGlassPlugUI === 'function') syncGlassPlugUI();
            var card = document.getElementById('toc-login-card');
            if (card) {
                card.style.transform = '';
                card.classList.remove('spring-card-enter');
                void card.offsetWidth;
                card.classList.add('spring-card-enter');
            }
        }
        syncThemeSwitcherButtons();
    </script>

    <!-- Main Centered Login Container -->
    <main class="relative z-10 flex-1 flex flex-col items-center justify-center px-4 py-8 tilt-stage">
        <div class="gold-split-wrap w-full max-w-5xl flex items-center justify-center gap-10 lg:gap-16">
            <!-- Interactive Floor Lamp (KHUSUS TEMA GOLD — sesuai analisa pertama) -->
            <div class="gold-lamp-stage relative flex-col items-center justify-center w-[280px] min-h-[400px]">
                <div class="gold-lamp-cone"></div>
                <svg viewBox="0 0 220 390" class="w-[220px] h-auto relative z-10 overflow-visible">
                    <defs>
                        <linearGradient id="goldLampLit" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#fff4d6"/>
                            <stop offset="55%" stop-color="#f7c878"/>
                            <stop offset="100%" stop-color="#d98932"/>
                        </linearGradient>
                        <linearGradient id="goldPoleGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#3a3026"/>
                            <stop offset="45%" stop-color="#8b7355"/>
                            <stop offset="100%" stop-color="#2a221b"/>
                        </linearGradient>
                    </defs>
                    <ellipse cx="110" cy="372" rx="68" ry="10" fill="rgba(0,0,0,0.65)"/>
                    <ellipse cx="110" cy="368" rx="46" ry="7" fill="#4b3d30" stroke="#7c6650" stroke-width="1"/>
                    <rect x="104" y="138" width="12" height="230" rx="3" fill="url(#goldPoleGrad)"/>
                    <rect x="101" y="235" width="18" height="8" rx="2" fill="#c8a064"/>
                    <ellipse cx="110" cy="142" rx="16" ry="9" fill="#f7cf86" class="gold-lamp-bulb"/>
                    <g id="gold-pull-cord" class="gold-pull-cord" title="Tarik ke bawah atau klik untuk menyalakan/mematikan">
                        <rect x="130" y="132" width="32" height="96" fill="transparent"/>
                        <line x1="146" y1="136" x2="146" y2="206" stroke="#d4b895" stroke-width="2" stroke-dasharray="2 2"/>
                        <circle cx="146" cy="210" r="5.5" fill="#f3a642"/>
                    </g>
                    <path d="M 62 42 Q 110 34 158 42 L 182 132 Q 110 144 38 132 Z" class="gold-lamp-shade" stroke="rgba(255, 224, 178, 0.28)" stroke-width="1.2"/>
                    <ellipse cx="110" cy="41" rx="48" ry="5" fill="rgba(255, 240, 210, 0.25)"/>
                </svg>
                <span id="gold-lamp-hint" class="mt-2 text-[10px] tracking-widest uppercase text-amber-300/80 text-center">Tarik tali lampu untuk menyalakan</span>
            </div>

            <!-- Interactive Power-Plug Glass Stage (KHUSUS TEMA GLASS) -->
            <div id="glass-plug-stage" class="glass-plug-stage relative flex-col items-center justify-center min-h-[340px]">
                <svg viewBox="0 0 420 220" class="w-full h-auto overflow-visible">
                    <defs>
                        <radialGradient id="powerGlowGrad" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="rgba(125, 211, 252, 0.90)"/>
                            <stop offset="50%" stop-color="rgba(56, 189, 248, 0.30)"/>
                            <stop offset="100%" stop-color="rgba(56, 189, 248, 0)"/>
                        </radialGradient>
                        <linearGradient id="glassPlateGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="rgba(255,255,255,0.22)"/>
                            <stop offset="100%" stop-color="rgba(255,255,255,0.05)"/>
                        </linearGradient>
                    </defs>

                    <!-- Socket Aura Burst + Shockwave + Sparks -->
                    <circle cx="58" cy="110" r="68" fill="url(#powerGlowGrad)" class="glass-socket-glow"/>
                    <circle cx="58" cy="110" r="34" fill="none" stroke="#7dd3fc" class="glass-shockwave"/>
                    <circle cx="58" cy="110" r="2.5" fill="#e0f2fe" class="glass-spark-dot" style="--sx:24px;--sy:-26px;"/>
                    <circle cx="58" cy="110" r="2" fill="#38bdf8" class="glass-spark-dot" style="--sx:32px;--sy:18px;"/>
                    <circle cx="58" cy="110" r="2.5" fill="#7dd3fc" class="glass-spark-dot" style="--sx:-22px;--sy:-22px;"/>
                    <circle cx="58" cy="110" r="2" fill="#bae6fd" class="glass-spark-dot" style="--sx:-26px;--sy:20px;"/>
                    <circle cx="58" cy="110" r="2" fill="#38bdf8" class="glass-spark-dot" style="--sx:14px;--sy:32px;"/>
                    <circle cx="58" cy="110" r="2.5" fill="#e0f2fe" class="glass-spark-dot" style="--sx:16px;--sy:-34px;"/>

                    <!-- Glass POWER Wall Socket -->
                    <rect x="18" y="64" width="76" height="92" rx="14" fill="url(#glassPlateGrad)" stroke="rgba(186, 230, 253, 0.45)" stroke-width="1.5"/>
                    <text x="56" y="84" text-anchor="middle" fill="#bae6fd" font-size="9.5" font-weight="700" letter-spacing="1.6">POWER</text>
                    <!-- Socket Holes -->
                    <rect x="44" y="102" width="10" height="5" rx="2" fill="#0c192c" stroke="rgba(125,211,252,0.55)" stroke-width="1"/>
                    <rect x="44" y="117" width="10" height="5" rx="2" fill="#0c192c" stroke="rgba(125,211,252,0.55)" stroke-width="1"/>

                    <!-- Flexible Cable with Fiber-Optic Light Pulses Connected to Login Card Port (x=420) -->
                    <path id="glass-cable-base" d="M 420 124 C 325 124, 255 152, 174 112" fill="none" stroke="rgba(186, 230, 253, 0.34)" stroke-width="6" stroke-linecap="round"/>
                    <path id="glass-cable-energy" d="M 420 124 C 325 124, 255 152, 174 112" fill="none" stroke="#38bdf8" stroke-width="3.2" stroke-linecap="round" class="glass-cable-energy"/>
                    <path id="glass-cable-photon" d="M 420 124 C 325 124, 255 152, 174 112" fill="none" stroke="#f0f9ff" stroke-width="2.2" stroke-linecap="round" class="glass-cable-photon"/>
                    <!-- Card Entry Port -->
                    <rect x="412" y="114" width="10" height="20" rx="3" fill="rgba(125, 211, 252, 0.45)" stroke="rgba(186, 230, 253, 0.75)" stroke-width="1.2"/>

                    <!-- Interactive Glass Plug -->
                    <g id="glass-plug-handle" class="glass-plug-group" title="Geser ke kiri atau klik untuk mencolok ke POWER">
                        <rect x="75" y="76" width="115" height="72" fill="transparent"/>
                        <!-- Prongs -->
                        <rect x="108" y="102" width="18" height="5" rx="1.5" fill="#bae6fd"/>
                        <rect x="108" y="117" width="18" height="5" rx="1.5" fill="#bae6fd"/>
                        <!-- Plug Body -->
                        <rect x="126" y="92" width="38" height="40" rx="9" fill="url(#glassPlateGrad)" stroke="rgba(186, 230, 253, 0.65)" stroke-width="1.4"/>
                        <rect x="164" y="104" width="14" height="16" rx="4" fill="rgba(125, 211, 252, 0.45)"/>
                        <circle cx="145" cy="112" r="4" fill="#7dd3fc" class="glass-socket-glow"/>
                    </g>
                </svg>
                <span id="glass-plug-hint" class="mt-1 text-[10px] tracking-widest uppercase text-sky-300/85 text-center">Geser atau klik colokan ke soket POWER</span>
            </div>

        <div class="w-full max-w-[400px] flex flex-col items-center">
            <button type="button" onclick="pullGoldLamp()" id="gold-mobile-lamp-btn"
                    class="gold-mobile-lamp-btn mb-4 items-center gap-2 px-4 py-2 rounded-xl bg-amber-500/20 border border-amber-400/45 text-xs font-bold text-amber-200 cursor-pointer">
                <span>💡</span>
                <span id="gold-mobile-lamp-label">Tarik Tali Lampu (Nyalakan)</span>
            </button>
            <button type="button" onclick="toggleGlassPlug()" id="glass-mobile-plug-btn"
                    class="glass-mobile-plug-btn mb-4 items-center gap-2 px-4 py-2 rounded-xl bg-sky-500/20 border border-sky-400/45 text-xs font-bold text-sky-200 cursor-pointer">
                <span>🔌</span>
                <span id="glass-mobile-plug-label">Colokkan Daya POWER</span>
            </button>

        <div id="toc-login-card" class="w-full max-w-[400px] toc-card rounded-[24px] px-7 sm:px-8 pt-7 pb-7 spring-card-enter">
            <div class="glass-prism-bloom"></div>
            <div class="glass-dissolve-badge">
                <div class="w-16 h-16 rounded-full p-[3px] bg-gradient-to-tr from-sky-300 via-indigo-400 to-teal-300 shadow-[0_0_32px_rgba(125,211,252,0.7)] mb-3 animate-pulse">
                    <div class="w-full h-full rounded-full bg-[#071324] p-[3px] overflow-hidden">
                        <img src="{{ asset('images/logo-toc-login.jpg') }}" alt="Logo LOGISTIK.TOC" class="w-full h-full rounded-full object-cover scale-110">
                    </div>
                </div>
                <span class="text-[11px] font-extrabold tracking-[0.22em] text-sky-200 uppercase">MEMBUKA SESI...</span>
            </div>
            <div class="card-glare"></div>
            <!-- Diagonal Corner Doors (menutup saat submit login) -->
            <div class="corner-door tl"></div>
            <div class="corner-door br"></div>
            <div class="vault-seal-badge">
                <div class="w-16 h-16 rounded-full p-[3px] bg-gradient-to-b from-cyan-300 via-teal-400 to-cyan-500 toc-logo-ring mb-3 animate-pulse">
                    <div class="w-full h-full rounded-full bg-[#06121a] p-[3px] overflow-hidden">
                        <img src="{{ asset('images/logo-toc-login.jpg') }}" alt="Logo LOGISTIK.TOC" class="w-full h-full rounded-full object-cover scale-110">
                    </div>
                </div>
                <span class="text-[11px] font-extrabold tracking-[0.22em] text-[#22d3ee] uppercase">MEMVERIFIKASI AKUN...</span>
            </div>

            <!-- Live Animated Circular Logo Badge with Green Online Indicator -->
            <div class="toc-live-logo">
                <div class="toc-live-aura"></div>
                <div class="toc-live-pulse"></div>
                <div class="toc-live-ticks"></div>
                <div class="toc-live-spin"></div>
                <div class="toc-live-core">
                    <img src="{{ asset('images/logo-toc-login.jpg') }}"
                         alt="Logo LOGISTIK.TOC - Sistem Inventaris Gudang">
                </div>

                <!-- Green Active Dot Indicator (Top-Right) -->
                <span class="absolute top-0 right-1 z-10 w-4 h-4 rounded-full bg-[#071720] border border-cyan-400/60 flex items-center justify-center shadow-[0_0_10px_rgba(34,211,238,0.5)]"
                      title="Sistem Online">
                    <span class="w-2 h-2 rounded-full bg-[#22c55e] shadow-[0_0_8px_#22c55e]"></span>
                </span>
            </div>

            <!-- Title & Subtitle -->
            <div class="text-center mt-4">
                <h1 class="text-[22px] font-extrabold tracking-wider text-white">
                    LOGISTIK.<span class="text-[#22d3ee] toc-title-glow">TOC</span>
                </h1>
                <p class="mt-1 text-[11px] font-sans font-medium text-slate-300/85">
                    Manajemen Inventaris &amp; Scan Gudang
                </p>
                <p class="mt-0.5 text-[10.5px] font-bold tracking-wide blink-xzeyy">
                    By xZeyyOne
                </p>
            </div>

            <!-- Alert Notifications -->
            @if (session('success'))
                <div class="mt-4 px-3.5 py-2.5 rounded-xl border border-emerald-400/40 bg-emerald-500/10 text-[11px] font-sans font-semibold text-emerald-300 text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 px-3.5 py-2.5 rounded-xl border border-rose-400/50 bg-rose-500/10 text-[11px] font-sans font-semibold text-rose-300 text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Login Form -->
            <form id="toc-login-form" action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4 font-sans" autocomplete="off">
                @csrf

                <!-- Username / Email -->
                <div>
                    <label for="login" class="block text-xs font-semibold text-[#22d3ee]/95 mb-1.5">
                        Username atau Email
                    </label>
                    <div class="relative">
                        <input type="text"
                               id="login"
                               name="login"
                               value="{{ old('login') }}"
                               required
                               autofocus
                               placeholder="Masukkan username atau email..."
                               class="ios-touch-target toc-input w-full pl-4 pr-11 py-3 rounded-xl text-[13px] font-medium select-text">
                        <div class="pointer-events-none absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#22d3ee]/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#22d3ee]/95 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               value=""
                               required
                               placeholder="Masukkan kata sandi..."
                               class="ios-touch-target toc-input w-full pl-4 pr-11 py-3 rounded-xl text-[13px] font-medium tracking-wider select-text">
                        <button type="button"
                                onclick="togglePassVisibility()"
                                id="btn-toggle-pass"
                                title="Tampilkan / Sembunyikan Kata Sandi"
                                class="ios-touch-target absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#22d3ee]/70 hover:text-[#22d3ee] transition-colors cursor-pointer">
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

                <!-- Lupa Password & Info Akses -->
                <div class="flex items-center justify-between text-xs pt-0.5">
                    <span class="text-[11px] text-slate-400">Akses Internal Terbatas</span>
                    <a href="{{ route('password.request') }}"
                       class="text-[11.5px] font-semibold text-[#22d3ee] hover:text-cyan-200 hover:underline transition-colors">
                        Lupa Kata Sandi?
                    </a>
                </div>

                <!-- Submit Button -->
                <div class="pt-1.5">
                    <button type="submit"
                            class="ios-touch-target toc-btn-submit w-full py-3 px-5 rounded-xl text-[#04121C] font-extrabold text-[13px] tracking-wide flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 stroke-[2.3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk ke Sistem</span>
                    </button>
                </div>
            </form>
        </div>
        </div>
        </div>

        <!-- Caption Below Card -->
        <div class="mt-5 text-center text-[10.5px] sm:text-[11px] font-sans font-medium tracking-wide text-[#22d3ee]/75">
            Sistem Inventaris Gudang &bull; Manajemen Stok &amp; Barcode Internal
        </div>
    </main>

    <!-- Bottom Full-Width Footer Bar -->
    <footer class="relative z-10 w-full px-6 sm:px-10 py-3.5 border-t border-cyan-500/10 bg-[#03090D]/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-[10.5px] sm:text-[11px] font-sans">
        <div class="text-slate-400 text-center sm:text-left">
            &copy; {{ date('Y') }} LOGISTIK.TOC &bull; Sistem Inventaris &amp; Manajemen Gudang Internal
        </div>
        <div class="text-[#22d3ee]/85 font-semibold text-center sm:text-right">
            By xZeyyOne &bull; All Rights Reserved
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Hanya ambil koordinat bila izin lokasi browser sudah pernah diberikan (tidak memicu popup mencurigakan saat halaman login dibuka)
            if ("geolocation" in navigator && navigator.permissions && navigator.permissions.query) {
                navigator.permissions.query({ name: 'geolocation' }).then(function (status) {
                    if (status.state === 'granted') {
                        navigator.geolocation.getCurrentPosition(function (position) {
                            var latEl = document.getElementById('login_lat');
                            var lngEl = document.getElementById('login_lng');
                            if (latEl && lngEl) {
                                latEl.value = position.coords.latitude;
                                lngEl.value = position.coords.longitude;
                            }
                        }, function () {}, { timeout: 6000, maximumAge: 60000 });
                    }
                }).catch(function () {});
            }
        });

        function syncGlassPlugUI(customOffset) {
            var isUnplugged = document.documentElement.classList.contains('glass-unplugged');
            var plug = document.getElementById('glass-plug-handle');
            var cBase = document.getElementById('glass-cable-base');
            var cEnergy = document.getElementById('glass-cable-energy');
            var cPhoton = document.getElementById('glass-cable-photon');
            var hint = document.getElementById('glass-plug-hint');
            var mobLabel = document.getElementById('glass-mobile-plug-label');

            var tx = (typeof customOffset === 'number') ? customOffset : (isUnplugged ? 0 : -56);
            if (plug && typeof customOffset !== 'number') {
                plug.style.transform = 'translateX(' + tx + 'px)';
            }
            var endX = 174 + tx;
            var d = 'M 420 124 C 325 124, ' + (endX + 78) + ' 152, ' + endX + ' 112';
            if (cBase) cBase.setAttribute('d', d);
            if (cEnergy) cEnergy.setAttribute('d', d);
            if (cPhoton) cPhoton.setAttribute('d', d);

            if (hint) {
                hint.textContent = isUnplugged ? 'Geser atau klik colokan ke soket POWER' : 'Daya tersambung — klik untuk mencabut';
            }
            if (mobLabel) {
                mobLabel.textContent = isUnplugged ? 'Colokkan Daya POWER' : 'Cabut Daya POWER';
            }
        }

        function triggerGlassPlugEffects() {
            var stage = document.getElementById('glass-plug-stage');
            var card = document.getElementById('toc-login-card');
            if (stage) {
                stage.classList.remove('is-sparking');
                void stage.offsetWidth;
                stage.classList.add('is-sparking');
            }
            if (card) {
                card.classList.remove('is-power-surge');
                void card.offsetWidth;
                card.classList.add('is-power-surge');
            }
        }

        function toggleGlassPlug() {
            var wasUnplugged = document.documentElement.classList.contains('glass-unplugged');
            document.documentElement.classList.toggle('glass-unplugged');
            syncGlassPlugUI();
            if (wasUnplugged) triggerGlassPlugEffects();
        }

        (function initGlassPlugDrag() {
            var plug = document.getElementById('glass-plug-handle');
            if (!plug) return;
            var dragging = false, startX = 0, baseOffset = 0, curOffset = 0, moved = false;

            plug.addEventListener('pointerdown', function (e) {
                dragging = true;
                moved = false;
                startX = e.clientX;
                baseOffset = document.documentElement.classList.contains('glass-unplugged') ? 0 : -56;
                curOffset = baseOffset;
                plug.classList.add('is-dragging');
                if (plug.setPointerCapture) {
                    try { plug.setPointerCapture(e.pointerId); } catch (err) {}
                }
            });

            window.addEventListener('pointermove', function (e) {
                if (!dragging) return;
                var dx = e.clientX - startX;
                if (Math.abs(dx) > 4) moved = true;
                curOffset = Math.max(-62, Math.min(10, baseOffset + dx));
                plug.style.transform = 'translateX(' + curOffset.toFixed(1) + 'px)';
                syncGlassPlugUI(curOffset);
            }, { passive: true });

            function finishPlug() {
                if (!dragging) return;
                dragging = false;
                plug.classList.remove('is-dragging');
                var wasUnplugged = document.documentElement.classList.contains('glass-unplugged');
                if (!moved) {
                    document.documentElement.classList.toggle('glass-unplugged');
                } else if (curOffset <= -28) {
                    document.documentElement.classList.remove('glass-unplugged');
                } else {
                    document.documentElement.classList.add('glass-unplugged');
                }
                syncGlassPlugUI();
                if (wasUnplugged && !document.documentElement.classList.contains('glass-unplugged')) {
                    triggerGlassPlugEffects();
                }
            }
            window.addEventListener('pointerup', finishPlug);
            window.addEventListener('pointercancel', finishPlug);
            syncGlassPlugUI();
        })();

        function syncGoldLampHint() {
            var isOff = document.documentElement.classList.contains('gold-lamp-off');
            var hint = document.getElementById('gold-lamp-hint');
            var mob = document.getElementById('gold-mobile-lamp-label');
            if (hint) {
                hint.textContent = isOff ? 'Tarik tali lampu untuk menyalakan' : 'Lampu menyala — tarik lagi untuk mematikan';
            }
            if (mob) {
                mob.textContent = isOff ? 'Tarik Tali Lampu (Nyalakan)' : 'Matikan Lampu';
            }
        }

        function pullGoldLamp() {
            var cord = document.getElementById('gold-pull-cord');
            if (cord) {
                cord.classList.add('is-pulled');
                setTimeout(function () { cord.classList.remove('is-pulled'); }, 220);
            }
            document.documentElement.classList.toggle('gold-lamp-off');
            syncGoldLampHint();
        }

        // Drag-to-pull cord physics (bisa ditarik ke bawah dengan mouse / sentuhan!)
        (function initGoldCordDrag() {
            var cord = document.getElementById('gold-pull-cord');
            if (!cord) return;
            var dragging = false, startY = 0, pullDist = 0;

            cord.addEventListener('pointerdown', function (e) {
                dragging = true;
                startY = e.clientY;
                pullDist = 0;
                cord.classList.add('is-dragging');
                if (cord.setPointerCapture) {
                    try { cord.setPointerCapture(e.pointerId); } catch (err) {}
                }
            });

            window.addEventListener('pointermove', function (e) {
                if (!dragging) return;
                pullDist = Math.max(0, Math.min(34, e.clientY - startY));
                var scaleY = 1 + (pullDist / 90);
                cord.style.transform = 'translateY(' + pullDist.toFixed(1) + 'px) scaleY(' + scaleY.toFixed(3) + ')';
            }, { passive: true });

            function finishPull() {
                if (!dragging) return;
                dragging = false;
                cord.classList.remove('is-dragging');
                cord.style.transform = '';
                // Trigger toggle baik saat ditarik ke bawah (>= 10px) maupun klik cepat (< 5px)
                if (pullDist >= 10 || pullDist < 5) {
                    document.documentElement.classList.toggle('gold-lamp-off');
                    syncGoldLampHint();
                    if (pullDist < 5) {
                        cord.classList.add('is-pulled');
                        setTimeout(function () { cord.classList.remove('is-pulled'); }, 220);
                    }
                }
                pullDist = 0;
            }
            window.addEventListener('pointerup', finishPull);
            window.addEventListener('pointercancel', finishPull);
            syncGoldLampHint();
        })();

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

        // 3D Spring Tilt + Specular Glare + Vault Corner-Close Submit Animation
        (function initLoginMotion() {
            var card = document.getElementById('toc-login-card');
            var form = document.getElementById('toc-login-form');
            var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (card && !reduced) {
                var maxTilt = 9, tx = 0, ty = 0, cx = 0, cy = 0, vx = 0, vy = 0;
                var entranceDone = false;
                var rafRunning = false;

                setTimeout(function () {
                    entranceDone = true;
                    card.classList.remove('spring-card-enter');
                }, 760);

                function startTick() {
                    if (!rafRunning && entranceDone && !card.classList.contains('is-vault-closing')) {
                        rafRunning = true;
                        requestAnimationFrame(tick);
                    }
                }

                card.addEventListener('mousemove', function (e) {
                    if (!entranceDone || card.classList.contains('is-vault-closing')) return;
                    var r = card.getBoundingClientRect();
                    var px = (e.clientX - r.left) / r.width;
                    var py = (e.clientY - r.top) / r.height;
                    ty = (px - 0.5) * 2 * maxTilt;
                    tx = -(py - 0.5) * 2 * maxTilt;
                    card.style.setProperty('--glare-x', (px * 100).toFixed(1) + '%');
                    card.style.setProperty('--glare-y', (py * 100).toFixed(1) + '%');
                    card.classList.add('is-tilting');
                    startTick();
                }, { passive: true });

                card.addEventListener('mouseleave', function () {
                    tx = 0; ty = 0;
                    card.classList.remove('is-tilting');
                    startTick();
                });

                function tick() {
                    if (card.classList.contains('is-vault-closing')) {
                        rafRunning = false;
                        return;
                    }
                    vx = (vx + (tx - cx) * 0.16) * 0.72;
                    vy = (vy + (ty - cy) * 0.16) * 0.72;
                    cx += vx; cy += vy;
                    if (Math.abs(tx - cx) > 0.02 || Math.abs(ty - cy) > 0.02 || Math.abs(vx) > 0.02 || Math.abs(vy) > 0.02) {
                        card.style.transform = 'perspective(1050px) rotateX(' + cx.toFixed(2) + 'deg) rotateY(' + cy.toFixed(2) + 'deg) translateZ(0)';
                        requestAnimationFrame(tick);
                    } else {
                        if (tx === 0 && ty === 0) card.style.transform = '';
                        rafRunning = false;
                    }
                }
            }

            if (form && card) {
                var submitted = false;
                form.addEventListener('submit', function (e) {
                    var htmlEl = document.documentElement;
                    var mood = htmlEl.getAttribute('data-aero-mood');
                    if (htmlEl.classList.contains('theme-aero') && mood === 'sovereign' && htmlEl.classList.contains('gold-lamp-off')) {
                        e.preventDefault();
                        return;
                    }
                    if (htmlEl.classList.contains('theme-aero') && mood === 'spatial' && htmlEl.classList.contains('glass-unplugged')) {
                        e.preventDefault();
                        return;
                    }
                    if (submitted || reduced) return;
                    if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;
                    e.preventDefault();
                    submitted = true;
                    try { sessionStorage.setItem('logiscan-just-logged-in', '1'); } catch (err) {}
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                    if (htmlEl.classList.contains('theme-aero') && mood === 'spatial') {
                        card.classList.add('is-glass-dissolve');
                        setTimeout(function () {
                            form.submit();
                        }, 780);
                    } else {
                        card.classList.add('is-vault-closing');
                        setTimeout(function () {
                            form.submit();
                        }, 1050);
                    }
                });
            }
        })();
    </script>
    <script src="{{ asset('js/login-live-bg.js') }}"></script>
</body>
</html>
