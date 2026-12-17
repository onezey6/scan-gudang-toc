<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F4F7FB]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LOGISTIK.TOC') — Sistem Barcode & Gudang Logistik</title>

    <!-- PWA Progressive Web App Meta Tags & Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0B1120">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="LOGISTIK.TOC">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-toc.jpg') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-toc.jpg') }}">
    <script>
        // Terapkan tema sebelum halaman dirender (anti kedip). Opsi: 'cyber' (default), 'aero' (Executive), 'light'.
        (function () {
            try {
                var savedTheme = localStorage.getItem('logiscan-theme') || 'cyber';
                if (savedTheme === 'aero') {
                    document.documentElement.classList.add('theme-aero');
                } else if (savedTheme !== 'light') {
                    document.documentElement.classList.add('theme-cyber');
                }
                var savedMood = localStorage.getItem('logiscan-aero-mood') || 'spatial';
                if (savedMood === 'daylight') savedMood = 'spatial';
                document.documentElement.setAttribute('data-aero-mood', savedMood);
                if (localStorage.getItem('logiscan-projector') === '1') {
                    document.documentElement.classList.add('aero-projector');
                }
                if (localStorage.getItem('logiscan-sidebar-collapsed') === '1') {
                    document.documentElement.classList.add('aero-sidebar-collapsed');
                }
                if (localStorage.getItem('logiscan-v20-expanded') === '1') {
                    document.documentElement.classList.add('v20-expanded');
                }
            } catch (e) {
                document.documentElement.classList.add('theme-cyber');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Orbitron:wght@500;700;800&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-image: radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.05) 0px, transparent 45%),
                              radial-gradient(at 100% 0%, rgba(15, 23, 42, 0.04) 0px, transparent 45%);
            background-attachment: fixed;
        }
        .font-mono-code { font-family: 'JetBrains Mono', monospace; }
        .table-fluid th, .table-fluid td {
            font-size: clamp(0.76rem, 1.45vw, 0.875rem);
            line-height: 1.45;
        }
        .card-elevated {
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .card-elevated:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08), 0 4px 8px -4px rgba(15, 23, 42, 0.04);
        }
        @keyframes scanLaser {
            0% { top: 8%; opacity: 0.4; }
            50% { top: 88%; opacity: 1; }
            100% { top: 8%; opacity: 0.4; }
        }
        .laser-line {
            position: absolute;
            left: 6%;
            right: 6%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #10b981, #34d399, #10b981, transparent);
            box-shadow: 0 0 12px 2px rgba(16, 185, 129, 0.75);
            animation: scanLaser 2.4s ease-in-out infinite;
        }
        /* UI/UX Pro Max: Tactile Micro-Interactions & Shimmer */
        button, a, input[type="submit"], input[type="button"] {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }
        button:active, a.active-scale:active, .btn-tactile:active {
            transform: scale(0.97);
            transition: transform 0.08s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes shimmerSweep {
            100% { transform: translateX(100%); }
        }
        .shimmer-active {
            position: relative;
            overflow: hidden;
        }
        .shimmer-active::after {
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            transform: translateX(-100%);
            background-image: linear-gradient(
                90deg,
                rgba(255, 255, 255, 0) 0,
                rgba(255, 255, 255, 0.06) 20%,
                rgba(255, 255, 255, 0.16) 60%,
                rgba(255, 255, 255, 0)
            );
            animation: shimmerSweep 1.8s infinite;
            content: '';
        }
        @keyframes radarSweep { to { transform: rotate(360deg); } }
        .radar-sweep {
            background: conic-gradient(from 0deg, rgba(34, 211, 238, 0.35), transparent 28%);
            animation: radarSweep 4s linear infinite;
        }
        @keyframes blinkCursor { 50% { opacity: 0; } }
        .blink-cursor { animation: blinkCursor 1s step-end infinite; }

        /* Pengalih elemen per tema */
        html:not(.theme-cyber) .cyber-only { display: none !important; }
        html:not(.theme-aero) .aero-only { display: none !important; }
        html.theme-aero .classic-only { display: none !important; }
        html.theme-cyber .light-only, html.theme-aero .light-only { display: none !important; }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* =====================================================================
           TEMA CYBER HUD — lapisan warna global (tidak mengubah logika apa pun)
           ===================================================================== */
        html.theme-cyber { color-scheme: dark; background-color: #05070D !important; }
        html.theme-cyber body {
            background-color: #05070D !important;
            color: #cbd5e1;
            background-image:
                linear-gradient(rgba(34, 211, 238, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34, 211, 238, 0.045) 1px, transparent 1px),
                radial-gradient(ellipse at top, rgba(34, 211, 238, 0.10), transparent 60%);
            background-size: 32px 32px, 32px 32px, 100% 100%;
        }
        html.theme-cyber body::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 60;
            background: repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.018) 0 1px, transparent 1px 3px);
        }
        #toc-live-bg-canvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            display: none;
        }
        html.theme-cyber #toc-live-bg-canvas,
        html.theme-aero #toc-live-bg-canvas {
            display: block;
        }
        @media print {
            #toc-live-bg-canvas { display: none !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            #toc-live-bg-canvas { display: none !important; }
        }

        /* Tipografi HUD */
        html.theme-cyber h1, html.theme-cyber h2, html.theme-cyber h3, html.theme-cyber h4 {
            font-family: 'Rajdhani', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.03em;
        }
        html.theme-cyber .text-2xl.font-extrabold,
        html.theme-cyber .text-3xl,
        html.theme-cyber .text-xl.font-extrabold {
            font-family: 'Orbitron', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.02em;
        }

        /* Panel / kartu kaca gelap */
        html.theme-cyber .bg-white,
        html.theme-cyber .bg-white\/95,
        html.theme-cyber .bg-white\/85,
        html.theme-cyber .bg-white\/80 { background-color: rgba(10, 16, 30, 0.86) !important; }
        html.theme-cyber .bg-white.border,
        html.theme-cyber .bg-white.rounded-2xl {
            border-color: rgba(34, 211, 238, 0.18) !important;
            box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(34, 211, 238, 0.08) !important;
        }
        html.theme-cyber .bg-white.rounded-2xl { position: relative; }
        html.theme-cyber .bg-white.rounded-2xl::before,
        html.theme-cyber .bg-white.rounded-2xl::after {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            pointer-events: none;
            z-index: 2;
        }
        html.theme-cyber .bg-white.rounded-2xl::before {
            top: 0; left: 0;
            border-top: 2px solid #22d3ee;
            border-left: 2px solid #22d3ee;
            border-top-left-radius: 1rem;
        }
        html.theme-cyber .bg-white.rounded-2xl::after {
            bottom: 0; right: 0;
            border-bottom: 2px solid #22d3ee;
            border-right: 2px solid #22d3ee;
            border-bottom-right-radius: 1rem;
        }
        html.theme-cyber .card-elevated:hover {
            box-shadow: 0 0 0 1px rgba(34, 211, 238, 0.35), 0 0 28px -6px rgba(34, 211, 238, 0.35) !important;
        }

        /* Latar tipis */
        html.theme-cyber .bg-slate-50, html.theme-cyber .bg-slate-50\/90, html.theme-cyber .bg-slate-50\/80,
        html.theme-cyber .bg-slate-50\/70, html.theme-cyber .bg-gray-50 { background-color: rgba(34, 211, 238, 0.045) !important; }
        html.theme-cyber .bg-slate-100, html.theme-cyber .bg-slate-100\/90, html.theme-cyber .bg-gray-100 { background-color: rgba(148, 163, 184, 0.10) !important; }
        html.theme-cyber .bg-slate-200 { background-color: rgba(148, 163, 184, 0.18) !important; }
        html.theme-cyber .bg-slate-900 { background-color: #0b1626 !important; box-shadow: inset 0 0 0 1px rgba(34, 211, 238, 0.32); }
        html.theme-cyber .bg-emerald-50, html.theme-cyber .bg-emerald-50\/50, html.theme-cyber .bg-emerald-50\/70,
        html.theme-cyber .bg-emerald-50\/80 { background-color: rgba(16, 185, 129, 0.10) !important; }
        html.theme-cyber .bg-emerald-100 { background-color: rgba(16, 185, 129, 0.18) !important; }
        html.theme-cyber .bg-amber-50, html.theme-cyber .bg-amber-50\/70, html.theme-cyber .bg-amber-50\/80 { background-color: rgba(245, 158, 11, 0.10) !important; }
        html.theme-cyber .bg-amber-100 { background-color: rgba(245, 158, 11, 0.18) !important; }
        html.theme-cyber .bg-rose-50, html.theme-cyber .bg-rose-50\/70 { background-color: rgba(244, 63, 94, 0.10) !important; }
        html.theme-cyber .bg-rose-100 { background-color: rgba(244, 63, 94, 0.18) !important; }
        html.theme-cyber .bg-indigo-50 { background-color: rgba(129, 140, 248, 0.12) !important; }
        html.theme-cyber .bg-purple-50, html.theme-cyber .bg-purple-50\/70, html.theme-cyber .bg-purple-50\/80,
        html.theme-cyber .bg-purple-100 { background-color: rgba(168, 85, 247, 0.12) !important; }
        html.theme-cyber .bg-blue-50 { background-color: rgba(56, 189, 248, 0.12) !important; }
        html.theme-cyber .bg-cyan-50, html.theme-cyber .bg-cyan-50\/50, html.theme-cyber .bg-cyan-100 { background-color: rgba(6, 182, 212, 0.12) !important; }
        html.theme-cyber .from-emerald-50 { background-image: none !important; background-color: rgba(16, 185, 129, 0.10) !important; }
        html.theme-cyber .from-rose-50 { background-image: none !important; background-color: rgba(244, 63, 94, 0.10) !important; }
        html.theme-cyber .from-purple-50 { background-image: none !important; background-color: rgba(168, 85, 247, 0.10) !important; }
        html.theme-cyber .from-slate-50 { background-image: none !important; background-color: rgba(34, 211, 238, 0.05) !important; }

        /* Hover */
        html.theme-cyber .hover\:bg-slate-50:hover, html.theme-cyber .hover\:bg-slate-50\/70:hover,
        html.theme-cyber .hover\:bg-slate-50\/80:hover, html.theme-cyber .hover\:bg-slate-100:hover,
        html.theme-cyber .hover\:bg-slate-200:hover, html.theme-cyber .hover\:bg-emerald-50\/70:hover,
        html.theme-cyber .hover\:bg-emerald-50\/60:hover, html.theme-cyber .hover\:bg-emerald-50\/30:hover,
        html.theme-cyber .hover\:bg-purple-50\/70:hover, html.theme-cyber .hover\:bg-purple-50:hover,
        html.theme-cyber .hover\:bg-emerald-100:hover { background-color: rgba(34, 211, 238, 0.09) !important; }
        html.theme-cyber tbody tr:hover { background-color: rgba(34, 211, 238, 0.05) !important; }
        html.theme-cyber .hover\:bg-emerald-600:hover { background-color: #0891b2 !important; box-shadow: 0 0 18px rgba(34, 211, 238, 0.45) !important; }

        /* Teks */
        html.theme-cyber .text-slate-900, html.theme-cyber .text-slate-800,
        html.theme-cyber .text-gray-900, html.theme-cyber .text-gray-800 { color: #e6f6ff !important; }
        html.theme-cyber .text-slate-700, html.theme-cyber .text-gray-700 { color: #c3d4e6 !important; }
        html.theme-cyber .text-slate-600, html.theme-cyber .text-gray-600 { color: #9fb3c8 !important; }
        html.theme-cyber .text-slate-500, html.theme-cyber .text-gray-500 { color: #8196ae !important; }
        html.theme-cyber .text-slate-400 { color: #667b93 !important; }
        html.theme-cyber .text-emerald-600, html.theme-cyber .text-emerald-700,
        html.theme-cyber .text-emerald-800, html.theme-cyber .text-emerald-900,
        html.theme-cyber .text-emerald-950 { color: #34d399 !important; text-shadow: 0 0 10px rgba(52, 211, 153, 0.25); }
        html.theme-cyber .text-amber-600, html.theme-cyber .text-amber-700,
        html.theme-cyber .text-amber-800 { color: #fbbf24 !important; }
        html.theme-cyber .text-rose-600, html.theme-cyber .text-rose-700,
        html.theme-cyber .text-rose-800, html.theme-cyber .text-rose-900 { color: #fb7185 !important; }
        html.theme-cyber .text-indigo-600, html.theme-cyber .text-indigo-700 { color: #a5b4fc !important; }
        html.theme-cyber .text-purple-600, html.theme-cyber .text-purple-700,
        html.theme-cyber .text-purple-800, html.theme-cyber .text-purple-900 { color: #d8b4fe !important; text-shadow: 0 0 10px rgba(192, 132, 252, 0.25); }
        html.theme-cyber .text-cyan-600, html.theme-cyber .text-cyan-700,
        html.theme-cyber .text-cyan-800 { color: #22d3ee !important; text-shadow: 0 0 10px rgba(34, 211, 238, 0.25); }
        html.theme-cyber .text-blue-600, html.theme-cyber .text-blue-700 { color: #7dd3fc !important; }
        html.theme-cyber thead th { color: #67e8f9 !important; letter-spacing: 0.08em; }

        /* Garis tepi */
        html.theme-cyber .border-slate-100, html.theme-cyber .border-slate-200, html.theme-cyber .border-slate-200\/90,
        html.theme-cyber .border-slate-200\/80, html.theme-cyber .border-slate-300, html.theme-cyber .border-gray-200,
        html.theme-cyber .border-gray-300 { border-color: rgba(34, 211, 238, 0.16) !important; }
        html.theme-cyber .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.theme-cyber .divide-slate-200 > :not([hidden]) ~ :not([hidden]),
        html.theme-cyber .divide-slate-200\/70 > :not([hidden]) ~ :not([hidden]),
        html.theme-cyber .divide-slate-200\/80 > :not([hidden]) ~ :not([hidden]) { border-color: rgba(34, 211, 238, 0.09) !important; }
        html.theme-cyber .border-emerald-200, html.theme-cyber .border-emerald-200\/70, html.theme-cyber .border-emerald-300,
        html.theme-cyber .border-emerald-400 { border-color: rgba(52, 211, 153, 0.38) !important; }
        html.theme-cyber .border-amber-200, html.theme-cyber .border-amber-200\/70 { border-color: rgba(251, 191, 36, 0.35) !important; }
        html.theme-cyber .border-rose-200, html.theme-cyber .border-rose-200\/80 { border-color: rgba(251, 113, 133, 0.35) !important; }
        html.theme-cyber .border-indigo-200, html.theme-cyber .border-blue-200,
        html.theme-cyber .border-purple-200, html.theme-cyber .border-purple-300 { border-color: rgba(168, 85, 247, 0.35) !important; }
        html.theme-cyber .border-cyan-200, html.theme-cyber .border-cyan-300 { border-color: rgba(34, 211, 238, 0.38) !important; }
        html.theme-cyber .ring-white { --tw-ring-color: #05070D !important; }

        /* Formulir */
        html.theme-cyber input:not([type=checkbox]):not([type=radio]),
        html.theme-cyber select,
        html.theme-cyber textarea {
            background-color: rgba(3, 7, 15, 0.88) !important;
            color: #e6f6ff !important;
            border-color: rgba(34, 211, 238, 0.28) !important;
        }
        html.theme-cyber input:not([type=checkbox]):not([type=radio]):focus,
        html.theme-cyber select:focus,
        html.theme-cyber textarea:focus {
            border-color: #22d3ee !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.16), 0 0 16px rgba(34, 211, 238, 0.25) !important;
        }
        html.theme-cyber ::placeholder { color: #5b6f86 !important; }
        html.theme-cyber option { background-color: #0a101e; color: #e6f6ff; }
        html.theme-cyber input[type=date]::-webkit-calendar-picker-indicator { filter: invert(1) hue-rotate(150deg); }

        /* Tombol utama gradien -> cyan ke emerald bercahaya */
        html.theme-cyber .from-emerald-600.to-teal-600 {
            --tw-gradient-from: #0891b2 var(--tw-gradient-from-position) !important;
            --tw-gradient-to: #10b981 var(--tw-gradient-to-position) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
            box-shadow: 0 0 20px -2px rgba(34, 211, 238, 0.45) !important;
        }

        /* Sidebar & navigasi terminal komando */
        html.theme-cyber .app-sidebar { background-color: #03050A !important; border-right-color: rgba(34, 211, 238, 0.18) !important; }
        html.theme-cyber .nav-link {
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.82rem;
            font-weight: 700;
        }
        html.theme-cyber .nav-active {
            background: linear-gradient(90deg, rgba(34, 211, 238, 0.22), rgba(34, 211, 238, 0.03)) !important;
            box-shadow: inset 3px 0 0 #22d3ee, 0 0 22px -8px rgba(34, 211, 238, 0.6) !important;
            color: #ecfeff !important;
        }
        html.theme-cyber .nav-active svg { color: #22d3ee !important; }
        html.theme-cyber .laser-line {
            background: linear-gradient(90deg, transparent, #06b6d4, #67e8f9, #06b6d4, transparent);
            box-shadow: 0 0 14px 2px rgba(34, 211, 238, 0.8);
        }
        html.theme-cyber ::-webkit-scrollbar-track { background: #05070D; }
        html.theme-cyber ::-webkit-scrollbar-thumb { background: rgba(34, 211, 238, 0.35); }

        /* Elemen yang WAJIB tetap terang (stiker barcode, kanvas tanda tangan) */
        html.theme-cyber .keep-light {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }
        html.theme-cyber .keep-light * { color: #0f172a !important; border-color: #e2e8f0 !important; text-shadow: none !important; }
        html.theme-cyber .keep-light .bg-slate-100 { background-color: #f1f5f9 !important; }
        html.theme-cyber .keep-light::before, html.theme-cyber .keep-light::after { display: none !important; }

        /* =====================================================================
           TEMA EXECUTIVE COMMAND (AERO GLASS SUITE — 3 NUANSA KURASI MEWAH)
           1. sovereign (Command Gold — Obsidian Carbon + Brushed Champagne Gold)
           2. daylight  (Executive Light — Alabaster + Precision Emerald)
           3. spatial   (Spatial Glass — Frosted VisionOS Dark Slate + Ice Blue)
           ===================================================================== */
        html.theme-aero,
        html.theme-aero[data-aero-mood="sovereign"] {
            color-scheme: dark;
            --ae-canvas: #090B10;
            --ae-canvas-glow:
                radial-gradient(ellipse 75% 48% at 20% -5%, rgba(212, 175, 99, 0.20), transparent 60%),
                radial-gradient(ellipse 55% 42% at 88% 12%, rgba(245, 158, 11, 0.11), transparent 55%),
                radial-gradient(ellipse 60% 45% at 50% 98%, rgba(212, 175, 99, 0.10), transparent 60%);
            --ae-surface: linear-gradient(145deg, rgba(28, 32, 44, 0.88) 0%, rgba(16, 19, 27, 0.92) 100%);
            --ae-surface-2: rgba(255, 255, 255, 0.055);
            --ae-surface-hover: rgba(212, 175, 99, 0.10);
            --ae-topbar: rgba(10, 12, 18, 0.82);
            --ae-popover: rgba(16, 20, 29, 0.96);
            --ae-border: rgba(212, 175, 99, 0.16);
            --ae-border-strong: rgba(212, 175, 99, 0.32);
            --ae-text: #F5F7FA;
            --ae-text-2: #B0B9C8;
            --ae-muted: #7B869B;
            --ae-accent: #E2BE70;
            --ae-accent-soft: rgba(212, 175, 99, 0.16);
            --ae-accent-border: rgba(212, 175, 99, 0.42);
            --ae-accent-text: #0A0C10;
            --ae-ok: #2DD4A8;
            --ae-ok-soft: rgba(45, 212, 168, 0.15);
            --ae-warn: #F0B44C;
            --ae-warn-soft: rgba(240, 180, 76, 0.16);
            --ae-danger: #F06A6A;
            --ae-danger-soft: rgba(240, 106, 106, 0.16);
            --ae-info: #6CA6F8;
            --ae-info-soft: rgba(108, 166, 248, 0.15);
            --ae-shadow: 0 1px 0 rgba(255, 232, 179, 0.10) inset, 0 20px 44px -22px rgba(0, 0, 0, 0.78);
            --ae-blur: blur(18px) saturate(140%);
            background-color: var(--ae-canvas) !important;
        }
        html.theme-aero[data-aero-mood="daylight"],
        html.theme-aero.aero-projector {
            color-scheme: light;
            --ae-canvas: #EEF2F7;
            --ae-canvas-glow:
                radial-gradient(ellipse 65% 45% at 15% 5%, rgba(16, 185, 129, 0.13), transparent 58%),
                radial-gradient(ellipse 60% 42% at 88% 10%, rgba(56, 189, 248, 0.13), transparent 55%),
                radial-gradient(ellipse 55% 45% at 50% 95%, rgba(99, 102, 241, 0.08), transparent 60%);
            --ae-surface: linear-gradient(155deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 251, 255, 0.90) 100%);
            --ae-surface-2: rgba(241, 245, 249, 0.85);
            --ae-surface-hover: rgba(13, 122, 99, 0.06);
            --ae-topbar: rgba(255, 255, 255, 0.84);
            --ae-popover: rgba(255, 255, 255, 0.98);
            --ae-border: rgba(15, 23, 42, 0.08);
            --ae-border-strong: rgba(13, 122, 99, 0.22);
            --ae-text: #0F172A;
            --ae-text-2: #475569;
            --ae-muted: #64748B;
            --ae-accent: #0D7A63;
            --ae-accent-soft: rgba(13, 122, 99, 0.11);
            --ae-accent-border: rgba(13, 122, 99, 0.32);
            --ae-accent-text: #FFFFFF;
            --ae-ok: #059669;
            --ae-ok-soft: rgba(16, 185, 129, 0.12);
            --ae-warn: #D97706;
            --ae-warn-soft: rgba(245, 158, 11, 0.13);
            --ae-danger: #DC2626;
            --ae-danger-soft: rgba(239, 68, 68, 0.11);
            --ae-info: #2563EB;
            --ae-info-soft: rgba(37, 99, 235, 0.11);
            --ae-shadow: 0 1px 0 rgba(255, 255, 255, 0.9) inset, 0 12px 30px -14px rgba(15, 23, 42, 0.12);
            --ae-blur: blur(16px) saturate(140%);
            background-color: var(--ae-canvas) !important;
        }
        html.theme-aero[data-aero-mood="spatial"]:not(.aero-projector) {
            color-scheme: dark;
            --ae-canvas: #09101D;
            --ae-canvas-glow:
                radial-gradient(ellipse 65% 55% at 12% 8%, rgba(56, 189, 248, 0.28), transparent 58%),
                radial-gradient(ellipse 55% 48% at 88% 14%, rgba(16, 185, 129, 0.20), transparent 55%),
                radial-gradient(ellipse 65% 55% at 50% 96%, rgba(129, 140, 248, 0.22), transparent 60%);
            --ae-surface: linear-gradient(145deg, rgba(255, 255, 255, 0.115) 0%, rgba(255, 255, 255, 0.045) 100%);
            --ae-surface-2: rgba(255, 255, 255, 0.095);
            --ae-surface-hover: rgba(255, 255, 255, 0.15);
            --ae-topbar: rgba(10, 17, 32, 0.72);
            --ae-popover: rgba(12, 20, 38, 0.93);
            --ae-border: rgba(255, 255, 255, 0.16);
            --ae-border-strong: rgba(255, 255, 255, 0.28);
            --ae-text: #F8FAFC;
            --ae-text-2: #CBD5E1;
            --ae-muted: #94A3B8;
            --ae-accent: #7DD3FC;
            --ae-accent-soft: rgba(125, 211, 252, 0.18);
            --ae-accent-border: rgba(125, 211, 252, 0.45);
            --ae-accent-text: #061426;
            --ae-ok: #34D399;
            --ae-ok-soft: rgba(52, 211, 153, 0.18);
            --ae-warn: #FBBF24;
            --ae-warn-soft: rgba(251, 191, 36, 0.18);
            --ae-danger: #FB7185;
            --ae-danger-soft: rgba(251, 113, 133, 0.18);
            --ae-info: #93C5FD;
            --ae-info-soft: rgba(147, 197, 253, 0.18);
            --ae-shadow: 0 1px 0 rgba(255, 255, 255, 0.24) inset, 0 20px 50px -22px rgba(2, 6, 23, 0.78);
            --ae-blur: blur(24px) saturate(160%);
            background-color: var(--ae-canvas) !important;
        }

        html.theme-aero body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--ae-canvas) !important;
            background-image: var(--ae-canvas-glow) !important;
            background-attachment: fixed !important;
            color: var(--ae-text);
        }
        html.theme-aero .ae-num {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
        }
        html.theme-aero h1, html.theme-aero h2, html.theme-aero h3 {
            font-family: 'Space Grotesk', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.025em;
        }

        /* ARSITEKTUR BERBEDA TOTAL: Sembunyikan Sidebar Kiri & Header Klasik di Mode Executive! */
        html.theme-aero aside.app-sidebar { display: none !important; }
        html.theme-aero .app-main-wrapper { padding-left: 0 !important; }
        html.theme-aero header.classic-header { display: none !important; }
        html.theme-aero main {
            max-width: 1380px;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        /* Top Architectural Command Bar */
        .ae-topbar {
            background: var(--ae-topbar);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--ae-border);
        }
        .ae-nav-tab {
            position: relative;
            height: 40px;
            margin: 12px 1px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0 13px;
            border-radius: 11px;
            border: 1px solid transparent;
            color: var(--ae-text-2);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.26s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .ae-nav-tab::after {
            content: '';
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: -12px;
            height: 2px;
            background: var(--ae-accent);
            border-radius: 2px 2px 0 0;
            transform: scaleX(0);
            opacity: 0;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s ease;
        }
        .ae-nav-tab:hover {
            color: var(--ae-text);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.14) 0%, var(--ae-accent-soft) 100%);
            border-color: var(--ae-border-strong);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), 0 8px 18px -6px var(--ae-accent-border);
            transform: translateY(-2px) scale(1.05);
        }
        .ae-nav-tab:hover::after {
            transform: scaleX(0.65);
            opacity: 0.7;
        }
        .ae-nav-tab.ae-active {
            color: var(--ae-text);
            font-weight: 700;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, var(--ae-accent-soft) 100%);
            border-color: var(--ae-accent-border);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.30), 0 6px 16px -8px var(--ae-accent-border);
        }
        .ae-nav-tab.ae-active::after {
            transform: scaleX(1);
            opacity: 1;
            box-shadow: 0 0 10px var(--ae-accent);
        }
        .ae-panel {
            background: var(--ae-surface);
            border: 1px solid var(--ae-border);
            border-radius: 18px;
            box-shadow: var(--ae-shadow);
            backdrop-filter: var(--ae-blur);
            -webkit-backdrop-filter: var(--ae-blur);
            transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .ae-panel:hover {
            border-color: var(--ae-border-strong);
        }
        .ae-btn-primary {
            background: linear-gradient(135deg, var(--ae-accent) 0%, color-mix(in srgb, var(--ae-accent) 78%, #ffffff) 100%) !important;
            color: var(--ae-accent-text) !important;
            border: 1px solid transparent !important;
            font-weight: 700 !important;
            box-shadow: 0 6px 18px -6px var(--ae-accent-border) !important;
            transition: filter 0.18s ease, transform 0.16s ease, box-shadow 0.18s ease;
        }
        .ae-btn-primary:hover { filter: brightness(1.09); transform: translateY(-1.5px); box-shadow: 0 10px 24px -6px var(--ae-accent-border) !important; }
        /* Mode Terang Klasik agar lebih hidup dan modern */
        html:not(.theme-cyber):not(.theme-aero) body {
            background-color: #EEF3F9 !important;
            background-image:
                radial-gradient(ellipse 65% 45% at 10% 0%, rgba(16, 185, 129, 0.12), transparent 55%),
                radial-gradient(ellipse 60% 45% at 92% 8%, rgba(56, 189, 248, 0.12), transparent 55%) !important;
        }
        html:not(.theme-cyber):not(.theme-aero) .bg-white {
            box-shadow: 0 1px 0 rgba(255,255,255,0.9) inset, 0 10px 26px -14px rgba(15, 23, 42, 0.10);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .ae-btn-secondary {
            background: var(--ae-surface-2) !important;
            color: var(--ae-text) !important;
            border: 1px solid var(--ae-border-strong) !important;
            font-weight: 600 !important;
        }
        .ae-btn-secondary:hover { background: var(--ae-surface-hover) !important; }

        /* Penyesuaian Otomatis Seluruh Halaman Lain (Scan, BAST, Laporan, Audit, Profil, Sampah) */
        html.theme-aero .bg-white:not(.keep-light),
        html.theme-aero .bg-white\/95:not(.keep-light),
        html.theme-aero .bg-white\/85:not(.keep-light),
        html.theme-aero .bg-white\/80:not(.keep-light) {
            background: var(--ae-surface) !important;
            border-color: var(--ae-border) !important;
            box-shadow: var(--ae-shadow) !important;
            backdrop-filter: var(--ae-blur);
            -webkit-backdrop-filter: var(--ae-blur);
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-slate-50:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-slate-50\/90:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-slate-100:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-slate-100\/90:not(.keep-light) {
            background: var(--ae-surface-2) !important;
            border-color: var(--ae-border) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-900:not(.keep-light *),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-800:not(.keep-light *) {
            color: var(--ae-text) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-700:not(.keep-light *),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-600:not(.keep-light *) {
            color: var(--ae-text-2) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-500:not(.keep-light *),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .text-slate-400:not(.keep-light *) {
            color: var(--ae-muted) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .border-slate-200:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .border-slate-300:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .divide-slate-200 > :not([hidden]) ~ :not([hidden]),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--ae-border) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) input:not([type=checkbox]):not([type=radio]):not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) select:not(.keep-light),
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) textarea:not(.keep-light) {
            background-color: var(--ae-surface-2) !important;
            color: var(--ae-text) !important;
            border-color: var(--ae-border-strong) !important;
        }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) select option {
            background-color: #12151C;
            color: #F1F4F9;
        }
        html.theme-aero input:not([type=checkbox]):not([type=radio]):focus,
        html.theme-aero select:focus,
        html.theme-aero textarea:focus {
            border-color: var(--ae-accent) !important;
            box-shadow: 0 0 0 2px var(--ae-accent-soft) !important;
            outline: none !important;
        }
        html.theme-aero .keep-light {
            background-color: #FFFFFF !important;
            color: #0F172A !important;
        }
        html.theme-aero .keep-light * { color: inherit; }

        /* Tabel & Tombol Aksi di Mode Executive */
        html.theme-aero thead tr { background-color: var(--ae-surface-2) !important; }
        html.theme-aero thead th { color: var(--ae-text-2) !important; font-weight: 700 !important; letter-spacing: 0.04em !important; }
        html.theme-aero tbody tr:hover { background-color: var(--ae-surface-hover) !important; }
        html.theme-aero .from-emerald-600.to-teal-600 {
            background-image: none !important;
            background-color: var(--ae-accent) !important;
            color: var(--ae-accent-text) !important;
            box-shadow: none !important;
        }
        /* Pastikan SEMUA kartu bergaya Cyber HUD di seluruh halaman (BAST, Scan, Profil, Laporan) berubah total ke gaya Aero / Glass */
        html.theme-aero [class*="from-[#"]:not(.keep-light),
        html.theme-aero [class*="bg-[#"]:not(.keep-light),
        html.theme-aero .bg-slate-900:not(.keep-light) {
            background-image: none !important;
            background: var(--ae-surface) !important;
            border: 1px solid var(--ae-border) !important;
            backdrop-filter: var(--ae-blur) !important;
            -webkit-backdrop-filter: var(--ae-blur) !important;
            box-shadow: var(--ae-shadow) !important;
            color: var(--ae-text) !important;
        }
        html.theme-aero [class*="from-[#"] [class*="from-[#"]:not(.keep-light),
        html.theme-aero [class*="bg-[#"] [class*="from-[#"]:not(.keep-light) {
            background: var(--ae-surface-2) !important;
            border: 1px solid var(--ae-border-strong) !important;
            box-shadow: none !important;
        }
        /* Hilangkan efek neon glow & border tebal Cyber di mode Aero / Glass */
        html.theme-aero [class*="shadow-[0_0_"] { box-shadow: var(--ae-shadow) !important; }
        html.theme-aero [class*="drop-shadow-[0_0_"] { filter: none !important; }
        html.theme-aero [class*="border-cyan-"],
        html.theme-aero [class*="border-emerald-400"],
        html.theme-aero [class*="border-amber-400"],
        html.theme-aero [class*="border-purple-400"] {
            border-color: var(--ae-border-strong) !important;
            border-width: 1px !important;
        }
        html.theme-aero[data-aero-mood="daylight"] [class*="bg-[#"] .text-white,
        html.theme-aero[data-aero-mood="daylight"] [class*="from-[#"] .text-white { color: var(--ae-text) !important; }
        html.theme-aero[data-aero-mood="daylight"] [class*="bg-[#"] .text-slate-300,
        html.theme-aero[data-aero-mood="daylight"] [class*="from-[#"] .text-slate-300 { color: var(--ae-text-2) !important; }
        /* Pill/Badge lembut kaca agar tidak pakai gaya neon Cyber */
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-emerald-50,
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-emerald-50\/70 { background-color: var(--ae-ok-soft) !important; color: var(--ae-ok) !important; border-color: rgba(52, 211, 153, 0.25) !important; }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-cyan-50,
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-indigo-50,
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-blue-50 { background-color: var(--ae-info-soft) !important; color: var(--ae-info) !important; border-color: rgba(147, 197, 253, 0.25) !important; }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-amber-50 { background-color: var(--ae-warn-soft) !important; color: var(--ae-warn) !important; border-color: rgba(251, 191, 36, 0.25) !important; }
        html.theme-aero:not([data-aero-mood="daylight"]):not(.aero-projector) .bg-rose-50 { background-color: var(--ae-danger-soft) !important; color: var(--ae-danger) !important; border-color: rgba(251, 113, 133, 0.25) !important; }
        html.theme-aero footer.bg-white\/80 {
            background: var(--ae-topbar) !important;
            border-top-color: var(--ae-border) !important;
            color: var(--ae-muted) !important;
        }
        /* Mobile Bottom Dock menyesuaikan 3 Nuansa Executive */
        html.theme-aero .mobile-bottom-dock {
            background: var(--ae-topbar) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border-top: 1px solid var(--ae-border) !important;
            box-shadow: 0 -10px 28px -10px rgba(0, 0, 0, 0.28) !important;
        }
        html.theme-aero .mobile-bottom-dock a,
        html.theme-aero .mobile-bottom-dock button {
            color: var(--ae-text-2) !important;
        }
        html.theme-aero .mobile-bottom-dock .dock-icon-box {
            background: var(--ae-surface-2) !important;
            color: var(--ae-text-2) !important;
            border-color: var(--ae-border) !important;
        }
        html.theme-aero .mobile-bottom-dock .dock-active,
        html.theme-aero .mobile-bottom-dock .dock-active .dock-icon-box {
            color: var(--ae-accent) !important;
        }
        html.theme-aero .mobile-bottom-dock .dock-active .dock-icon-box {
            background: var(--ae-accent-soft) !important;
            border-color: var(--ae-accent-border) !important;
            box-shadow: none !important;
        }
        html.theme-aero .mobile-bottom-dock .dock-fab-btn {
            background: var(--ae-accent) !important;
            border-color: var(--ae-border-strong) !important;
            color: var(--ae-accent-text) !important;
            box-shadow: 0 8px 22px -4px rgba(0, 0, 0, 0.4) !important;
        }
        html.theme-aero .mobile-bottom-dock .dock-fab-label {
            color: var(--ae-accent) !important;
        }

        /* Optimasi Ringan HP 60fps */
        @media (max-width: 768px) {
            html.theme-aero .ae-panel,
            html.theme-aero .bg-white {
                backdrop-filter: blur(10px) !important;
                -webkit-backdrop-filter: blur(10px) !important;
            }
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; background-image: none !important; }
        }
        /* =====================================================================
           GLASSY SIDE BAR V20 + WAVE AURORA (KHUSUS TEMA GLASS / SPATIAL)
           ===================================================================== */
        /* Tetap pertahankan layout Topbar horizontal untuk semua nuansa Aero (Gold / Light / Glass) */
        .v20-only, aside.v20-sidebar-wrap { display: none !important; }
        .v20-wave-stage {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background: radial-gradient(ellipse 80% 60% at 25% 15%, rgba(88, 28, 135, 0.32), transparent 60%),
                        radial-gradient(ellipse 70% 60% at 75% 85%, rgba(29, 78, 216, 0.24), transparent 60%),
                        #04060e;
        }
        .v20-wave-arc-1 {
            position: absolute;
            width: 120vw; height: 75vh; left: -25vw; bottom: -28vh;
            border-radius: 50%;
            background: radial-gradient(ellipse at 45% 20%, rgba(56, 189, 248, 0.30), rgba(30, 58, 138, 0.65) 45%, rgba(6, 10, 24, 0.96) 78%);
            box-shadow: 0 -2px 60px rgba(96, 165, 250, 0.28), inset 0 2px 24px rgba(186, 230, 253, 0.30);
            transform: rotate(-8deg);
        }
        .v20-wave-arc-2 {
            position: absolute;
            width: 110vw; height: 62vh; left: -18vw; bottom: -36vh;
            border-radius: 50%;
            background: radial-gradient(ellipse at 50% 10%, rgba(125, 211, 252, 0.36), rgba(15, 23, 42, 0.90) 55%, #03050c 85%);
            box-shadow: 0 -3px 50px rgba(125, 211, 252, 0.24), inset 0 2px 18px rgba(224, 242, 254, 0.38);
            transform: rotate(-3deg);
        }
        .v20-wave-purple {
            position: absolute;
            width: 75vw; height: 36vh; right: -10vw; top: -8vh;
            background: linear-gradient(125deg, transparent 20%, rgba(168, 85, 247, 0.40) 48%, rgba(192, 132, 252, 0.10) 68%, transparent 82%);
            filter: blur(28px);
            transform: rotate(-18deg);
        }
        .v20-sidebar-wrap {
            position: fixed;
            left: 16px;
            top: 16px;
            bottom: 16px;
            width: 64px;
            z-index: 45;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px;
            border-radius: 20px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.11) 0%, rgba(255, 255, 255, 0.045) 55%, rgba(255, 255, 255, 0.07) 100%);
            backdrop-filter: blur(30px) saturate(165%);
            -webkit-backdrop-filter: blur(30px) saturate(165%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.30), inset 1px 0 0 rgba(255, 255, 255, 0.10), 0 28px 60px -15px rgba(0, 0, 0, 0.78);
            transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            overflow-y: auto;
            overflow-x: visible;
        }
        html.v20-expanded .v20-sidebar-wrap { width: 218px; }
        .v20-label { opacity: 0; width: 0; overflow: hidden; white-space: nowrap; transition: opacity 0.2s ease, width 0.2s ease; }
        html.v20-expanded .v20-label { opacity: 1; width: auto; }
        html.v20-expanded #v20-chevron { transform: rotate(180deg); }
        .v20-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            height: 38px;
            border-radius: 11px;
            color: rgba(226, 232, 240, 0.74);
            border: 1px solid transparent;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
        }
        .v20-item svg { transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.22s ease; }
        html.v20-expanded .v20-item { justify-content: flex-start; padding: 0 12px; }
        .v20-item:hover {
            color: #ffffff;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.16) 0%, rgba(125, 211, 252, 0.08) 100%);
            border-color: rgba(255, 255, 255, 0.22);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 6px 18px -6px rgba(56, 189, 248, 0.38);
            transform: scale(1.06);
        }
        html.v20-expanded .v20-item:hover { transform: translateX(3px); }
        .v20-item:hover svg { transform: scale(1.22) translateY(-1px); filter: drop-shadow(0 0 8px rgba(125, 211, 252, 0.7)); }
        .v20-item.v20-active {
            color: #ffffff;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.06) 100%);
            border: 1px solid rgba(255, 255, 255, 0.30);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 8px 20px -8px rgba(56, 189, 248, 0.5);
        }
        html:not(.v20-expanded) .v20-item::after {
            content: attr(data-tip);
            position: absolute;
            left: calc(100% + 14px);
            padding: 6px 12px;
            border-radius: 10px;
            background: rgba(12, 18, 34, 0.92);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(125, 211, 252, 0.32);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 10px 25px -8px rgba(0, 0, 0, 0.7);
            color: #f8fafc;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transform: translateX(-8px) scale(0.92);
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 60;
        }
        html:not(.v20-expanded) .v20-item:hover::after { opacity: 1; transform: translateX(0) scale(1); }

        /* ═══ STAGGERED ENTRANCE SETELAH LOGIN ═══ */
        @keyframes postLoginStaggerIn {
            0%   { opacity: 0; transform: translateY(22px) scale(0.97); }
            65%  { opacity: 1; transform: translateY(-2px) scale(1.008); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        html.just-logged-in main > div > *,
        html.just-logged-in main > section > * {
            opacity: 0;
            animation: postLoginStaggerIn 0.56s cubic-bezier(0.22, 1.32, 0.36, 1) both;
        }
        html.just-logged-in main > div > *:nth-child(1),
        html.just-logged-in main > section > *:nth-child(1) { animation-delay: 60ms; }
        html.just-logged-in main > div > *:nth-child(2),
        html.just-logged-in main > section > *:nth-child(2) { animation-delay: 140ms; }
        html.just-logged-in main > div > *:nth-child(3),
        html.just-logged-in main > section > *:nth-child(3) { animation-delay: 220ms; }
        html.just-logged-in main > div > *:nth-child(4),
        html.just-logged-in main > section > *:nth-child(4) { animation-delay: 300ms; }
        html.just-logged-in main > div > *:nth-child(5),
        html.just-logged-in main > section > *:nth-child(5) { animation-delay: 380ms; }
    </style>
    <script>
        (function () {
            try {
                if (sessionStorage.getItem('logiscan-just-logged-in') === '1') {
                    sessionStorage.removeItem('logiscan-just-logged-in');
                    document.documentElement.classList.add('just-logged-in');
                    setTimeout(function () {
                        document.documentElement.classList.remove('just-logged-in');
                    }, 1200);
                }
            } catch (e) {}
        })();
    </script>
    @stack('styles')
</head>
<body class="h-full text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">
    <canvas id="toc-live-bg-canvas" aria-hidden="true"></canvas>
    @php
        $menuSections = [
            'Operasional Utama' => [
                [
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                    'code' => '01',
                    'label' => 'Dashboard Analitik',
                    'icon' => 'M3 4a1 1 0 011-1h5a1 1 0 011 1v7a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm11-1a1 1 0 011-1h5a1 1 0 011 1v4a1 1 0 01-1 1h-5a1 1 0 01-1-1V3zm0 9a1 1 0 011-1h5a1 1 0 011 1v7a1 1 0 01-1 1h-5a1 1 0 01-1-1v-7zM3 16a1 1 0 011-1h5a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4z',
                    'color' => 'text-cyan-400',
                    'bg' => 'bg-cyan-500/15 border-cyan-400/30 text-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.25)]',
                ],
                [
                    'route' => 'scan.index',
                    'active' => 'scan.*',
                    'code' => '02',
                    'label' => 'Scan Barcode (In/Out)',
                    'live' => true,
                    'icon' => 'M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2M3 17v2a2 2 0 002 2h2m10 0h2a2 2 0 002-2v-2M2 12h20M7 8v2m3-2v2m4-2v2m3-2v2m-10 4v2m3-2v2m4-2v2m3-2v2',
                    'color' => 'text-emerald-400',
                    'bg' => 'bg-emerald-500/15 border-emerald-400/30 text-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.25)]',
                ],
                [
                    'route' => 'items.index',
                    'active' => 'items.index',
                    'code' => '03',
                    'label' => 'Data Barang & Gudang',
                    'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4M12 11l4-2M8 9l4 2',
                    'color' => 'text-amber-400',
                    'bg' => 'bg-amber-500/15 border-amber-400/30 text-amber-400 shadow-[0_0_12px_rgba(251,191,36,0.25)]',
                ],
                [
                    'route' => 'items.barcode-studio',
                    'active' => 'items.barcode-studio',
                    'code' => '04',
                    'label' => 'Studio Pembuat Barcode',
                    'icon' => 'M6 9V4a1 1 0 011-1h10a1 1 0 011 1v5M6 18H5a2 2 0 01-2-2v-5a2 2 0 012-2h14a2 2 0 012 2v5a2 2 0 01-2 2h-1M17 12h.01M6 14h12v7a1 1 0 01-1 1H7a1 1 0 01-1-1v-7zm3 2v3m2-3v3m3-3v3m2-3v3',
                    'color' => 'text-purple-400',
                    'bg' => 'bg-purple-500/15 border-purple-400/30 text-purple-400 shadow-[0_0_12px_rgba(167,139,250,0.25)]',
                ],
            ],
            'Dokumen & Pelaporan' => [
                [
                    'route' => 'handovers.index',
                    'active' => 'handovers.*',
                    'code' => '05',
                    'label' => 'Berita Acara (BAST & BAP)',
                    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9 2 2 4-4m-6 5h6',
                    'color' => 'text-sky-400',
                    'bg' => 'bg-sky-500/15 border-sky-400/30 text-sky-400 shadow-[0_0_12px_rgba(56,189,248,0.25)]',
                ],
                [
                    'route' => 'reports.index',
                    'active' => 'reports.*',
                    'code' => '06',
                    'label' => 'Laporan Keluar & Masuk',
                    'icon' => 'M3 3v18h18M7 16v-4m4 4v-7m4 7v-10m4 2l2-2m0 0l2 2m-2-2v7',
                    'color' => 'text-teal-400',
                    'bg' => 'bg-teal-500/15 border-teal-400/30 text-teal-400 shadow-[0_0_12px_rgba(45,212,191,0.25)]',
                ],
            ],
            'Audit & Pengaturan' => [
                [
                    'route' => 'access-logs.index',
                    'active' => 'access-logs.*',
                    'code' => '07',
                    'label' => 'History Akses Web',
                    'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10zM12 8v4l3 2',
                    'color' => 'text-rose-400',
                    'bg' => 'bg-rose-500/15 border-rose-400/30 text-rose-400 shadow-[0_0_12px_rgba(251,113,133,0.25)]',
                ],
                [
                    'route' => 'profile.edit',
                    'active' => 'profile.*',
                    'code' => '08',
                    'label' => 'Setingan Profil & User',
                    'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                    'color' => 'text-fuchsia-400',
                    'bg' => 'bg-fuchsia-500/15 border-fuchsia-400/30 text-fuchsia-400 shadow-[0_0_12px_rgba(232,121,249,0.25)]',
                ],
                [
                    'route' => 'trash.index',
                    'active' => 'trash.*',
                    'code' => '09',
                    'label' => 'Menu Sampah (Trash)',
                    'badge' => 'trash',
                    'icon' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                    'color' => 'text-amber-400',
                    'bg' => 'bg-amber-500/15 border-amber-400/30 text-amber-400 shadow-[0_0_12px_rgba(251,191,36,0.25)]',
                ],
            ],
        ];

        $globalTrashCount = \App\Models\HandoverDocument::onlyTrashed()->count() + \App\Models\Item::onlyTrashed()->count();
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- SIDEBAR DESKTOP -->
        <aside class="app-sidebar no-print hidden lg:flex lg:flex-col lg:w-[272px] lg:fixed lg:inset-y-0 bg-[#0B1120] text-slate-200 border-r border-slate-800/80 z-30 shadow-2xl overflow-hidden">
            <div class="pointer-events-none absolute -top-24 -left-24 w-64 h-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div class="cyber-only pointer-events-none absolute -bottom-24 -right-24 w-64 h-64 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <!-- Brand Header -->
            <div class="relative flex items-center justify-between gap-2 px-4 h-20 border-b border-slate-800/80 bg-slate-950/40">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-full p-[2px] bg-gradient-to-b from-cyan-300 via-teal-400 to-cyan-500 shadow-[0_0_15px_rgba(34,211,238,0.45)] shrink-0">
                        <img src="{{ asset('images/logo-toc.jpg') }}" alt="Logo Korps Brimob Polri TOC Gegana" class="w-full h-full rounded-full object-cover">
                    </div>
                    <div class="sidebar-hide-on-collapse min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-white tracking-wider text-base leading-none font-mono-code">LOGISTIK.<span class="text-cyan-400">TOC</span></span>
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1 font-medium light-only">Korps Brimob Polri • TOC</div>
                        <div class="text-[10px] text-sky-300 mt-1 font-mono-code aero-only font-bold">AERO GLASS PRO</div>
                        <div class="text-[10px] text-cyan-400 mt-1 font-mono-code cyber-only flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse inline-block"></span>By xZeyyOne • ONLINE
                        </div>
                    </div>
                </div>
                <!-- Saran #1: Tombol Ciutkan / Lebarkan Sidebar Kaca (Khusus Aero Glass) -->
                <button type="button" onclick="toggleAeroSidebar()" title="Ciutkan / Lebarkan Sidebar"
                        class="aero-only w-7 h-7 rounded-lg border border-white/20 bg-white/10 hover:bg-sky-400/25 text-white flex items-center justify-center shrink-0 transition-all cursor-pointer">
                    <svg class="aero-sidebar-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="relative flex-1 px-3.5 py-5 space-y-1 overflow-y-auto">
                @foreach ($menuSections as $sectionLabel => $menus)
                    <div class="sidebar-hide-on-collapse px-3 pb-2 {{ $loop->first ? '' : 'pt-5' }} text-[10px] font-bold uppercase tracking-widest text-slate-500">
                        {{ $sectionLabel }}
                    </div>
                    @foreach ($menus as $menu)
                        @php $isActive = request()->routeIs($menu['active']); @endphp
                        <a href="{{ route($menu['route']) }}" title="{{ $menu['label'] }}"
                           class="nav-link group relative flex items-center justify-between px-3 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ $isActive ? 'nav-active bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md shadow-emerald-950/50' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border transition-all duration-200 group-hover:scale-110 {{ $isActive ? 'bg-white/20 border-white/40 text-white shadow-[0_0_12px_rgba(255,255,255,0.4)]' : $menu['bg'] }}">
                                    <svg class="w-4.5 h-4.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}"/>
                                    </svg>
                                </div>
                                <span class="sidebar-hide-on-collapse truncate">{{ $menu['label'] }}</span>
                            </div>
                            @if (!empty($menu['live']))
                                <span class="sidebar-hide-on-collapse inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-white/20 text-white' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                                    LIVE
                                </span>
                            @endif
                            @if (($menu['badge'] ?? null) === 'trash' && $globalTrashCount > 0)
                                <span class="sidebar-hide-on-collapse px-2 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-white text-rose-700' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40' }}">
                                    {{ $globalTrashCount }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <!-- User Footer Card -->
            <div class="relative p-4 border-t border-slate-800/80 bg-slate-950/60">
                <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 flex items-center gap-3">
                    @if (auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-xl object-cover border border-emerald-400/50 shadow-sm shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center font-extrabold text-sm shrink-0 shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="sidebar-hide-on-collapse min-w-0 flex-1">
                        <div class="text-[10px] font-mono-code text-cyan-400 cyber-only">OPERATOR</div>
                        <div class="text-sm font-bold text-white leading-tight truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] {{ auth()->user()->isSuperAdmin() ? 'text-amber-400' : 'text-emerald-400' }} font-semibold mt-0.5 flex items-center gap-1.5">
                            <span class="inline-block w-1.5 h-1.5 rounded-full {{ auth()->user()->isSuperAdmin() ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                            <span>{{ auth()->user()->isSuperAdmin() ? '👑 Super Admin' : (auth()->user()->isAdmin() ? 'Admin Logistik' : 'Petugas / Staff') }}</span>
                        </div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-2.5">
                    @csrf
                    <button type="submit" title="Keluar Sesi (Logout)"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:text-white bg-slate-800/80 hover:bg-rose-600 border border-slate-700/70 hover:border-rose-500 transition-all duration-200">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="sidebar-hide-on-collapse">Keluar Sesi (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- LATAR GELOMBANG 3D & FLOATING GLASSY SIDEBAR V20 (KHUSUS TEMA GLASS) -->
        <div class="v20-only v20-wave-stage no-print">
            <div class="v20-wave-purple"></div>
            <div class="v20-wave-arc-1"></div>
            <div class="v20-wave-arc-2"></div>
        </div>

        <aside id="v20-glass-sidebar" class="v20-only v20-sidebar-wrap hidden no-print">
            <div>
                <div class="flex flex-col items-center gap-1.5 pt-1 pb-3">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f57]"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-[#febc2e]"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-[#28c840]"></span>
                    </div>
                    <button type="button" onclick="toggleV20Sidebar()" title="Lebarkan / Ciutkan Sidebar"
                            class="w-7 h-6 rounded-lg flex items-center justify-center text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer">
                        <svg id="v20-chevron" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2.5 pb-3.5 mb-2.5 border-b border-white/10">
                    <div class="w-9 h-9 rounded-xl p-[2px] overflow-hidden shrink-0"
                         style="background:linear-gradient(145deg, rgba(255,255,255,0.22), rgba(255,255,255,0.06));border:1px solid rgba(255,255,255,0.25);">
                        <img src="{{ asset('images/logo-toc.jpg') }}" alt="TOC" class="w-full h-full rounded-[9px] object-cover">
                    </div>
                    <div class="v20-label">
                        <div class="ae-num font-bold text-xs leading-tight text-white">LOGISTIK.TOC</div>
                        <div class="text-[10px] text-sky-300">Glass V20</div>
                    </div>
                </a>

                <div class="text-[9px] font-bold tracking-[0.18em] text-slate-400 text-center mb-1.5">MENU</div>

                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="v20-item {{ request()->routeIs('dashboard') ? 'v20-active' : '' }}" data-tip="Dashboard">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="v20-label text-xs font-semibold">Ringkasan</span>
                    </a>
                    <a href="{{ route('items.index') }}" class="v20-item {{ request()->routeIs('items.index', 'items.activity', 'items.stock-card') ? 'v20-active' : '' }}" data-tip="Inventaris Barang">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span class="v20-label text-xs font-semibold">Inventaris</span>
                    </a>
                    <a href="{{ route('scan.index') }}" class="v20-item {{ request()->routeIs('scan.*') ? 'v20-active' : '' }}" data-tip="Scan Barcode">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        <span class="v20-label text-xs font-semibold">Scan Barcode</span>
                    </a>
                    <a href="{{ route('handovers.index') }}" class="v20-item {{ request()->routeIs('handovers.*') ? 'v20-active' : '' }}" data-tip="BAST / BAP">
                        <div class="relative shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></span>
                        </div>
                        <span class="v20-label text-xs font-semibold">BAST / BAP</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="v20-item {{ request()->routeIs('reports.*') ? 'v20-active' : '' }}" data-tip="Laporan Mutasi">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="v20-label text-xs font-semibold">Laporan</span>
                    </a>
                </nav>

                <div class="my-2.5 border-t border-white/10"></div>

                <nav class="space-y-1">
                    <a href="{{ route('items.barcode-studio') }}" class="v20-item {{ request()->routeIs('items.barcode-studio') ? 'v20-active' : '' }}" data-tip="Studio Barcode">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2z"/></svg>
                        <span class="v20-label text-xs font-semibold">Cetak Label</span>
                    </a>
                    <a href="{{ route('access-logs.index') }}" class="v20-item {{ request()->routeIs('access-logs.*') ? 'v20-active' : '' }}" data-tip="History Akses">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span class="v20-label text-xs font-semibold">History Akses</span>
                    </a>
                    <a href="{{ route('trash.index') }}" class="v20-item {{ request()->routeIs('trash.*') ? 'v20-active' : '' }}" data-tip="Sampah{{ $globalTrashCount > 0 ? ' (' . $globalTrashCount . ')' : '' }}">
                        <div class="relative shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            @if ($globalTrashCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-rose-400 shadow-[0_0_8px_#fb7185]"></span>
                            @endif
                        </div>
                        <span class="v20-label text-xs font-semibold">Sampah</span>
                    </a>
                </nav>
            </div>

            <div class="pt-2.5 border-t border-white/10 space-y-1">
                <a href="{{ route('profile.edit') }}" class="v20-item {{ request()->routeIs('profile.*') ? 'v20-active' : '' }}" data-tip="Profil & Bot WA">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span class="v20-label text-xs font-semibold">Pengaturan</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="v20-item w-full text-rose-300 hover:text-rose-200" data-tip="Logout">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.36 6.64a9 9 0 11-12.73 0M12 2v10"/></svg>
                        <span class="v20-label text-xs font-semibold">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="app-main-wrapper relative z-10 flex-1 min-w-0 lg:pl-[272px] flex flex-col min-h-screen pb-20 lg:pb-0 transition-all duration-200">
            <!-- EXECUTIVE COMMAND TOP NAVIGATION BAR (1 BARIS BERSIH, TANPA SIDEBAR KIRI) -->
            <div class="aero-only no-print sticky top-0 z-40 ae-topbar">
                <nav class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-7 h-16 flex items-center justify-between gap-3">
                    <!-- Brand Crest -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-[10px] p-[2px] overflow-hidden shrink-0" style="border:1px solid var(--ae-accent-border);background:var(--ae-surface-2);">
                            <img src="{{ asset('images/logo-toc.jpg') }}" alt="Logo TOC" class="w-full h-full rounded-[7px] object-cover">
                        </div>
                        <div class="hidden sm:block leading-tight">
                            <div class="ae-num text-[15px] font-bold" style="color:var(--ae-text);">LOGISTIK.TOC</div>
                            <div class="text-[10.5px] font-medium" style="color:var(--ae-muted);">Executive Command</div>
                        </div>
                    </a>

                    <!-- Underline Navigation Tabs (Desktop, disembunyikan di Glass V20 karena pakai Floating Sidebar) -->
                    <div class="ae-topbar-tabs hidden lg:flex items-center gap-0.5 h-16">
                        <a href="{{ route('dashboard') }}" class="ae-nav-tab {{ request()->routeIs('dashboard') ? 'ae-active' : '' }}">Ringkasan</a>
                        <a href="{{ route('items.index') }}" class="ae-nav-tab {{ request()->routeIs('items.index') ? 'ae-active' : '' }}">Inventaris</a>
                        <a href="{{ route('scan.index') }}" class="ae-nav-tab {{ request()->routeIs('scan.*') ? 'ae-active' : '' }}">Scan Barcode</a>
                        <a href="{{ route('handovers.index') }}" class="ae-nav-tab {{ request()->routeIs('handovers.*') ? 'ae-active' : '' }}">BAST / BAP</a>
                        <a href="{{ route('reports.index') }}" class="ae-nav-tab {{ request()->routeIs('reports.*') ? 'ae-active' : '' }}">Laporan</a>

                        <!-- Dropdown Menu Sekunder (Studio Barcode, Audit, Profil, Sampah) -->
                        <div class="relative h-16 flex items-center" id="aero-more-wrapper">
                            <button type="button" onclick="toggleAeroMoreMenu(event)"
                                    class="ae-nav-tab cursor-pointer {{ request()->routeIs('items.barcode-studio', 'access-logs.*', 'profile.*', 'trash.*') ? 'ae-active' : '' }}">
                                <span>Lainnya</span>
                                @if ($globalTrashCount > 0)
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" style="background:var(--ae-danger-soft);color:var(--ae-danger);">{{ $globalTrashCount }}</span>
                                @endif
                                <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="aero-more-menu"
                                 class="hidden absolute left-0 top-14 w-60 rounded-2xl p-2 z-[60] shadow-2xl space-y-0.5"
                                 style="background:var(--ae-popover);border:1px solid var(--ae-border-strong);backdrop-filter:blur(28px) saturate(180%);-webkit-backdrop-filter:blur(28px) saturate(180%);box-shadow:0 24px 48px -12px rgba(0,0,0,0.65);">
                                <a href="{{ route('items.barcode-studio') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors" style="color:var(--ae-text);" onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <span>Studio Cetak Barcode</span>
                                </a>
                                <a href="{{ route('access-logs.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors" style="color:var(--ae-text);" onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <span>History Akses Web</span>
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors" style="color:var(--ae-text);" onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <span>Profil &amp; Manajemen User</span>
                                </a>
                                <a href="{{ route('trash.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors" style="color:var(--ae-text);" onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <span>Menu Sampah (Trash)</span>
                                    @if ($globalTrashCount > 0)
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" style="background:var(--ae-danger-soft);color:var(--ae-danger);">{{ $globalTrashCount }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Controls: 3-Mood Executive Switcher + Theme Switcher + Session + Avatar + Logout -->
                    <div class="flex items-center gap-2 shrink-0">
                        <!-- 2 Curated Executive Moods: Gold / Glass (Tampil di Desktop & HP) -->
                        <div class="inline-flex items-center p-[2px] sm:p-[3px] rounded-[9px] sm:rounded-[10px] gap-0.5" style="background:var(--ae-surface-2);border:1px solid var(--ae-border);">
                            <button type="button" data-aero-mood-btn="sovereign" onclick="setAeroMood('sovereign')"
                                    title="Command Gold (Obsidian & Champagne Gold)"
                                    class="ae-mood-btn inline-flex items-center gap-1 sm:gap-1.5 px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-[7px] text-[10px] sm:text-[11px] font-semibold cursor-pointer transition-all">
                                <span class="w-2 h-2 rounded-full shrink-0" style="background:#D4AF63;"></span>
                                <span>Gold</span>
                            </button>
                            <button type="button" data-aero-mood-btn="spatial" onclick="setAeroMood('spatial')"
                                    title="Spatial Glass (Frosted VisionOS Slate)"
                                    class="ae-mood-btn inline-flex items-center gap-1 sm:gap-1.5 px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-[7px] text-[10px] sm:text-[11px] font-semibold cursor-pointer transition-all">
                                <span class="w-2 h-2 rounded-full shrink-0" style="background:#7DD3FC;"></span>
                                <span>Glass</span>
                            </button>
                        </div>

                        <!-- Session Timer (XL+) -->
                        <div class="hidden 2xl:flex items-center gap-1.5 px-2.5 py-1.5 rounded-[9px] text-[11px] font-mono-code font-bold"
                             style="background:var(--ae-ok-soft);color:var(--ae-ok);">
                            <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background:var(--ae-ok);"></span>
                            <span id="aero-session-timer">15:00</span>
                        </div>

                        <!-- Switch Theme (Executive ↔ Cyber HUD Asli ↔ Terang) -->
                        <div class="relative" id="aero-theme-wrapper">
                            <button type="button" onclick="toggleAeroThemeMenu(event)"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-[9px] text-xs font-bold cursor-pointer transition-all"
                                    style="background:var(--ae-surface-2);border:1px solid var(--ae-border-strong);color:var(--ae-text);">
                                <span class="hidden md:inline">Tema</span>
                                <span class="md:hidden">Tema</span>
                                <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div id="aero-theme-menu"
                                 class="hidden absolute right-0 mt-2 w-64 rounded-2xl p-2 z-[60] shadow-2xl"
                                 style="background:var(--ae-popover);border:1px solid var(--ae-border-strong);color:var(--ae-text);backdrop-filter:blur(28px) saturate(180%);-webkit-backdrop-filter:blur(28px) saturate(180%);">
                                <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider" style="color:var(--ae-muted);">
                                    Pilih Arsitektur Tampilan
                                </div>
                                <button type="button" onclick="setAppTheme('aero')"
                                        class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left cursor-pointer"
                                        style="background:var(--ae-accent-soft);border:1px solid var(--ae-accent-border);">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background:#D4AF63;"></span>
                                        <div>
                                            <div class="text-xs font-bold" style="color:var(--ae-text);">Executive Command</div>
                                            <div class="text-[10px]" style="color:var(--ae-text-2);">Topbar bersih + Gold / Light / Glass</div>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-xs" style="color:var(--ae-accent);">✓</span>
                                </button>
                                <button type="button" onclick="setAppTheme('cyber')"
                                        class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left mt-1 transition-all cursor-pointer"
                                        onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3.5 h-3.5 rounded-full bg-slate-900 ring-2 ring-cyan-400 shrink-0"></span>
                                        <div>
                                            <div class="text-xs font-bold" style="color:var(--ae-text);">Cyber HUD (Asli)</div>
                                            <div class="text-[10px]" style="color:var(--ae-muted);">Sidebar kiri + neon gelap klasik</div>
                                        </div>
                                    </div>
                                </button>
                                <button type="button" onclick="setAppTheme('light')"
                                        class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left mt-1 transition-all cursor-pointer"
                                        onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3.5 h-3.5 rounded-full bg-amber-300 border border-amber-500 shrink-0"></span>
                                        <div>
                                            <div class="text-xs font-bold" style="color:var(--ae-text);">Mode Terang Klasik</div>
                                            <div class="text-[10px]" style="color:var(--ae-muted);">Sidebar kiri + putih standar</div>
                                        </div>
                                    </div>
                                </button>
                                <div class="mt-2 pt-2" style="border-top:1px solid var(--ae-border);">
                                    <button type="button" onclick="toggleAeroProjector()"
                                            class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-xs font-semibold cursor-pointer"
                                            style="background:var(--ae-surface-2);color:var(--ae-text);">
                                        <span>Mode Proyektor Rapat</span>
                                        <span id="aero-proj-pill" class="px-2 py-0.5 rounded-full text-[10px] font-mono-code">OFF</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Operator Chip -->
                        <a href="{{ route('profile.edit') }}" title="{{ auth()->user()->name }} — {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin' : 'Staff') }}"
                           class="hidden sm:flex items-center gap-2 p-1 xl:pr-2.5 rounded-[10px] transition-all"
                           style="background:var(--ae-surface);border:1px solid var(--ae-border);">
                            @if (auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-[7px] object-cover">
                            @else
                                <span class="w-7 h-7 rounded-[7px] flex items-center justify-center font-extrabold text-[11px]"
                                      style="background:var(--ae-accent-soft);border:1px solid var(--ae-accent-border);color:var(--ae-accent);">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </span>
                            @endif
                            <span class="hidden xl:inline text-xs font-bold max-w-[92px] truncate" style="color:var(--ae-text);">{{ auth()->user()->name }}</span>
                        </a>

                        <!-- 1-Click Logout (Desktop) -->
                        <form action="{{ route('logout') }}" method="POST" class="hidden lg:inline-flex">
                            @csrf
                            <button type="submit" title="Keluar Sesi (Logout)"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-[9px] transition-all cursor-pointer"
                                    style="background:var(--ae-danger-soft);color:var(--ae-danger);border:1px solid transparent;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>

                        <!-- Mobile Drawer Trigger -->
                        <button type="button" onclick="toggleMobileDrawer()"
                                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-[9px] cursor-pointer"
                                style="background:var(--ae-surface-2);border:1px solid var(--ae-border-strong);color:var(--ae-text);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </nav>
            </div>

            <!-- Classic Top Header Bar (Cyber HUD & Mode Terang) -->
            <header class="classic-header no-print sticky top-0 z-20 bg-white/95 border-b border-slate-200/80 px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2.5 sm:gap-4 shadow-2xs">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <!-- Mobile Brand Icon & Logo TOC -->
                    <a href="{{ route('dashboard') }}" class="lg:hidden flex items-center gap-2 shrink-0">
                        <div class="w-9 h-9 rounded-full p-[2px] bg-gradient-to-b from-cyan-300 via-teal-400 to-cyan-500 shadow-[0_0_10px_rgba(34,211,238,0.45)]">
                            <img src="{{ asset('images/logo-toc.jpg') }}" alt="Logo TOC" class="w-full h-full rounded-full object-cover">
                        </div>
                    </a>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base lg:text-lg font-extrabold text-slate-900 tracking-tight leading-tight truncate">
                            <span class="cyber-only text-cyan-400 font-mono-code text-xs sm:text-sm">&gt;_&nbsp;</span>@yield('page_title', 'Dashboard Logistik')
                        </h1>
                        <p class="hidden sm:block text-xs text-slate-500 font-medium truncate">@yield('page_subtitle', 'Sistem Informasi Gudang Penyimpanan & Scan Barcode')</p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                    <!-- Sesi HP (Mobile Session Countdown Pill) -->
                    <div class="md:hidden flex items-center gap-1 px-2 py-1 rounded-lg bg-emerald-50/90 border border-emerald-300 text-[10px] font-bold text-emerald-700 font-mono-code"
                         title="Sisa sesi aktif (15 Menit)">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span id="session-countdown-mobile">15:00</span>
                    </div>

                    <!-- HUD status (Mode Cyber) -->
                    <div class="cyber-only hidden 2xl:flex items-center gap-2 px-3 py-1.5 rounded-xl border border-emerald-400/30 bg-emerald-500/10 text-[11px] font-mono-code text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        DB LINK: CONNECTED
                    </div>

                    <!-- Indikator Sesi 15 Menit (Desktop) -->
                    <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700"
                         title="Sesi aktif 15 menit (Otomatis reset saat beraktivitas & kembali ke login jika 15 menit tanpa aktivitas)">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="font-mono-code">SESI: <strong id="session-countdown-timer">15:00</strong></span>
                    </div>

                    <!-- Jam WIB live (Desktop) -->
                    <div class="hidden xl:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/90 border border-slate-200/80 text-xs font-medium text-slate-700">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span id="live-wib-clock" class="font-mono-code font-semibold text-slate-800">{{ now()->format('d/m/Y • H:i:s') }} WIB</span>
                    </div>

                    <!-- Pengalih Tema Multi-Mode (Aero Glass / Cyber HUD / Terang) -->
                    <div class="relative" id="theme-picker-wrapper">
                        <button type="button" onclick="toggleThemeMenu(event)" title="Pilih tema tampilan sesuai selera"
                                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-slate-700 transition-all cursor-pointer">
                            <span class="aero-only inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-tr from-sky-400 to-emerald-400 shadow-xs"></span>
                                <span class="hidden sm:inline">Aero Glass</span>
                            </span>
                            <span class="cyber-only inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-xs"></span>
                                <span class="hidden sm:inline">Cyber HUD</span>
                            </span>
                            <span class="light-only inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-xs"></span>
                                <span class="hidden sm:inline">Mode Terang</span>
                            </span>
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="theme-picker-menu"
                             class="hidden absolute right-0 mt-2 w-60 rounded-2xl border border-slate-700/80 bg-[#0B1324]/95 backdrop-blur-xl text-white shadow-2xl p-2 z-50">
                            <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Pilih Tema Tampilan
                            </div>

                            <button type="button" data-theme-option="aero" onclick="setAppTheme('aero')"
                                    class="theme-opt-btn w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left hover:bg-white/10 transition-all cursor-pointer">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-4 h-4 rounded-full bg-gradient-to-tr from-sky-400 to-emerald-400 ring-2 ring-sky-400/30 shrink-0"></span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-white leading-tight">Executive Command</div>
                                        <div class="text-[10px] text-slate-400 truncate">Topbar bersih + Gold / Light / Glass</div>
                                    </div>
                                </div>
                                <span class="theme-check hidden text-emerald-400 font-extrabold text-xs">✓</span>
                            </button>

                            <button type="button" data-theme-option="cyber" onclick="setAppTheme('cyber')"
                                    class="theme-opt-btn w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left hover:bg-white/10 transition-all cursor-pointer mt-0.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-4 h-4 rounded-full bg-cyan-400 ring-2 ring-cyan-400/30 shrink-0"></span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-white leading-tight">Cyber HUD (Asli)</div>
                                        <div class="text-[10px] text-slate-400 truncate">Taktis neon gelap klasik</div>
                                    </div>
                                </div>
                                <span class="theme-check hidden text-cyan-400 font-extrabold text-xs">✓</span>
                            </button>

                            <button type="button" data-theme-option="light" onclick="setAppTheme('light')"
                                    class="theme-opt-btn w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-left hover:bg-white/10 transition-all cursor-pointer mt-0.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-4 h-4 rounded-full bg-amber-300 ring-2 ring-amber-300/30 shrink-0"></span>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-white leading-tight">Mode Terang</div>
                                        <div class="text-[10px] text-slate-400 truncate">Putih bersih siap cetak</div>
                                    </div>
                                </div>
                                <span class="theme-check hidden text-amber-300 font-extrabold text-xs">✓</span>
                            </button>

                            <!-- Saran #3: Mode Proyektor Kontras Tajam (Aero Glass) -->
                            <div class="aero-only mt-2 pt-2 border-t border-white/10">
                                <button type="button" id="aero-projector-toggle-btn" onclick="toggleAeroProjector()"
                                        class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl bg-sky-500/10 hover:bg-sky-500/20 border border-sky-400/25 text-left transition-all cursor-pointer">
                                    <div>
                                        <div class="text-[11px] font-bold text-sky-300">Mode Proyektor Rapat</div>
                                        <div class="text-[10px] text-slate-400">Kontras tinggi ruang terang</div>
                                    </div>
                                    <span id="aero-projector-state" class="text-[10px] font-mono-code font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">OFF</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════════════════════════════════════════════
                         BELL NOTIFIKASI IN-APP — BAST JATUH TEMPO
                         ═══════════════════════════════════════════════ --}}
                    @php
                        $notifOverdueCount = \App\Models\HandoverDocument::where('document_type','bast')
                            ->where('status','active')
                            ->whereNotNull('expected_return_date')
                            ->where('expected_return_date','<', now()->toDateString())
                            ->count();
                    @endphp
                    <div class="relative" id="notif-bell-wrapper">
                        <button type="button" onclick="toggleNotifPanel()" title="Notifikasi Jatuh Tempo BAST"
                                class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-rose-50 hover:border-rose-300 text-slate-600 shadow-2xs transition-all duration-200 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if($notifOverdueCount > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] flex items-center justify-center rounded-full bg-rose-500 text-white text-[9px] font-extrabold px-1 shadow animate-pulse border border-white">
                                    {{ $notifOverdueCount > 9 ? '9+' : $notifOverdueCount }}
                                </span>
                            @endif
                        </button>

                        {{-- Dropdown Notifikasi --}}
                        <div id="notif-panel"
                             class="hidden absolute right-0 mt-2 w-80 rounded-2xl border border-slate-200 bg-white shadow-2xl z-50 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 bg-slate-50">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                    <span class="text-xs font-extrabold uppercase tracking-wide text-slate-700">Notifikasi Jatuh Tempo</span>
                                </div>
                                @if($notifOverdueCount > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">{{ $notifOverdueCount }} Dokumen</span>
                                @endif
                            </div>
                            @if($notifOverdueCount > 0)
                                @php
                                    $notifDocs = \App\Models\HandoverDocument::where('document_type','bast')
                                        ->where('status','active')
                                        ->whereNotNull('expected_return_date')
                                        ->where('expected_return_date','<', now()->toDateString())
                                        ->with('user')
                                        ->orderBy('expected_return_date')
                                        ->limit(5)
                                        ->get();
                                @endphp
                                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                                    @foreach($notifDocs as $nDoc)
                                        <a href="{{ route('handovers.show', $nDoc) }}"
                                           class="flex items-start gap-3 px-4 py-3 hover:bg-rose-50 transition-colors">
                                            <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-xs font-bold text-slate-900 truncate">{{ $nDoc->document_no }}</div>
                                                <div class="text-[11px] text-slate-500 truncate">{{ $nDoc->second_party_name }} • {{ $nDoc->expected_return_date?->format('d/m/Y') }}</div>
                                                <div class="text-[10px] font-bold text-rose-600 mt-0.5">
                                                    Terlambat {{ $nDoc->days_overdue ?? \Carbon\Carbon::parse($nDoc->expected_return_date)->diffInDays(now()) }} Hari
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                                <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100">
                                    <a href="{{ route('handovers.index', ['status' => 'active']) }}"
                                       class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Lihat semua →</a>
                                </div>
                            @else
                                <div class="px-4 py-6 text-center">
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div class="text-xs font-semibold text-slate-600">Semua dokumen BAST on-track!</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Tidak ada jatuh tempo hari ini</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('scan.index', ['camera' => 1]) }}"
                       onclick="if ((window.location.pathname.endsWith('/scan') || window.location.pathname.indexOf('/scan') !== -1) && typeof startCameraScanner === 'function') { event.preventDefault(); startCameraScanner(true); return false; }"
                       class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white shadow-sm shadow-emerald-600/20 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                        <span>Scan Barcode</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="hidden md:inline-flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-2xs transition-all duration-200">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-lg object-cover border border-emerald-400/50 shadow-xs shrink-0">
                        @else
                            <span class="w-7 h-7 rounded-lg bg-slate-900 text-emerald-400 flex items-center justify-center font-extrabold text-xs shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                        @endif
                        <div class="text-left leading-tight">
                            <div class="text-xs font-bold text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-400 font-medium">{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin' : 'Staff') }}</div>
                        </div>
                    </a>

                    <button type="button" onclick="toggleMobileDrawer()"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="no-print px-4 sm:px-6 lg:px-8 pt-4">
                @if (session('success'))
                    <div id="flash-success" class="mb-4 flex items-start justify-between gap-3 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50/70 border border-emerald-200 text-emerald-950 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Berhasil Diproses</div>
                                <div class="text-sm font-semibold text-slate-900 mt-0.5">{{ session('success') }}</div>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('flash-success').remove()" class="text-emerald-600 hover:text-emerald-900 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div id="flash-error" class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-950 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-7 h-7 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-rose-900">Periksa kembali data yang Anda masukkan:</div>
                                    <ul class="mt-1 text-xs list-disc list-inside space-y-0.5 text-rose-800 font-medium">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" onclick="document.getElementById('flash-error').remove()" class="text-rose-600 hover:text-rose-900 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="no-print border-t border-slate-200/80 bg-white/95 px-4 sm:px-6 lg:px-8 py-3.5 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>&copy; {{ date('Y') }} <strong class="text-slate-800">LogiScan Pro</strong> — Sistem Gudang Penyimpanan & Scan Barcode Logistik (Laravel 12)</span>
                </div>
                <div>Petugas Aktif: <strong class="text-slate-800">{{ auth()->user()->name }}</strong> ({{ strtoupper(auth()->user()->role) }})</div>
            </footer>
        </div>

        <!-- Overlay Backdrop for Mobile Quick Hub (UI/UX Pro Max) -->
        <div id="mobile-quick-hub-backdrop" class="fixed inset-0 z-35 bg-black/60 backdrop-blur-xs hidden transition-opacity" onclick="toggleMobileQuickHub(event)"></div>

        <!-- Floating Quick Action Menu Hub on Mobile (UI/UX Pro Max) -->
        <div id="mobile-quick-hub" class="no-print lg:hidden fixed bottom-20 inset-x-4 max-w-sm mx-auto bg-slate-950/95 backdrop-blur-xl border border-emerald-500/40 rounded-3xl p-3 shadow-[0_0_35px_rgba(0,0,0,0.85)] z-40 hidden space-y-2.5 transition-all duration-200">
            <div class="flex items-center justify-between px-2 pb-1.5 border-b border-slate-800 text-[10px] font-bold text-slate-400">
                <span class="flex items-center gap-1.5 text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>AKSI CEPAT TRANSAKSI GUDANG</span>
                </span>
                <button type="button" onclick="toggleMobileQuickHub(event)" class="text-slate-400 hover:text-white p-1 text-sm font-bold">&times;</button>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('scan.index', ['mode' => 'in', 'camera' => 1]) }}" class="flex flex-col p-2.5 rounded-2xl bg-emerald-950/50 border border-emerald-500/40 text-emerald-300 text-xs font-bold active:scale-95 transition-all shadow-xs">
                    <div class="flex items-center justify-between text-emerald-400">
                        <span class="text-base">📥</span>
                        <span class="text-[9px] font-mono px-1 rounded bg-emerald-500/20 font-bold">+Stok</span>
                    </div>
                    <span class="mt-1 text-white text-xs font-extrabold">Scan Masuk</span>
                </a>
                <a href="{{ route('scan.index', ['mode' => 'out', 'camera' => 1]) }}" class="flex flex-col p-2.5 rounded-2xl bg-amber-950/50 border border-amber-500/40 text-amber-300 text-xs font-bold active:scale-95 transition-all shadow-xs">
                    <div class="flex items-center justify-between text-amber-400">
                        <span class="text-base">📤</span>
                        <span class="text-[9px] font-mono px-1 rounded bg-amber-500/20 font-bold">-Stok</span>
                    </div>
                    <span class="mt-1 text-white text-xs font-extrabold">Scan Keluar</span>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-900">
                <a href="{{ route('handovers.create', ['type' => 'bast']) }}" class="py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-teal-300 text-xs font-semibold active:scale-95 text-center transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Buat BAST</span>
                </a>
                <a href="{{ route('scan.index', ['camera' => 1]) }}" class="py-2 px-3 rounded-xl bg-cyan-950/60 hover:bg-cyan-900/60 border border-cyan-500/40 text-cyan-200 text-xs font-semibold active:scale-95 text-center transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Kamera HP</span>
                </a>
            </div>
        </div>

        <!-- MOBILE BOTTOM DOCK (Native App Style with Elevated Center Scan Action) -->
        <nav class="mobile-bottom-dock no-print lg:hidden fixed bottom-0 inset-x-0 z-30 bg-[#0B1120]/95 backdrop-blur-lg border-t border-cyan-500/20 shadow-[0_-8px_30px_rgba(0,0,0,0.6)] px-2 pt-1 pb-2">
            <div class="grid grid-cols-5 items-end max-w-md mx-auto">
                <!-- 1. Dashboard -->
                <a href="{{ route('dashboard') }}" class="group flex flex-col items-center justify-center gap-1 py-1 text-[10px] font-bold transition-all {{ request()->routeIs('dashboard') ? 'dock-active text-cyan-400' : 'text-slate-400 hover:text-slate-200' }}">
                    <div class="dock-icon-box w-8 h-8 rounded-lg flex items-center justify-center transition-transform group-active:scale-95 {{ request()->routeIs('dashboard') ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-400/30 shadow-[0_0_10px_rgba(34,211,238,0.3)]' : 'bg-slate-900/60 text-slate-400' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menuSections['Operasional Utama'][0]['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="leading-none tracking-tight">Beranda</span>
                </a>

                <!-- 2. Barang & Stok -->
                <a href="{{ route('items.index') }}" class="group flex flex-col items-center justify-center gap-1 py-1 text-[10px] font-bold transition-all {{ request()->routeIs('items.*') ? 'dock-active text-amber-400' : 'text-slate-400 hover:text-slate-200' }}">
                    <div class="dock-icon-box w-8 h-8 rounded-lg flex items-center justify-center transition-transform group-active:scale-95 {{ request()->routeIs('items.*') ? 'bg-amber-500/20 text-amber-400 border border-amber-400/30 shadow-[0_0_10px_rgba(251,191,36,0.3)]' : 'bg-slate-900/60 text-slate-400' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menuSections['Operasional Utama'][2]['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="leading-none tracking-tight">Barang</span>
                </a>

                <!-- 3. CENTER ELEVATED SCAN BUTTON (FAB) -->
                <div class="flex flex-col items-center justify-center -mt-5">
                    <button type="button"
                       onclick="handleCenterScanClick(event)"
                       title="Buka Menu Aksi Cepat Scan Barcode & Kamera"
                       class="dock-fab-btn group relative flex items-center justify-center w-13 h-13 rounded-full bg-gradient-to-tr from-emerald-600 via-teal-500 to-cyan-400 text-white shadow-[0_0_20px_rgba(52,211,153,0.55)] border-2 border-emerald-300/80 transition-transform active:scale-90 hover:scale-105">
                        <div class="absolute inset-0 rounded-full bg-emerald-400/30 animate-ping pointer-events-none"></div>
                        <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menuSections['Operasional Utama'][1]['icon'] }}"/>
                        </svg>
                    </button>
                    <span class="dock-fab-label text-[9px] font-extrabold uppercase font-mono-code text-emerald-400 mt-1 leading-none">SCAN</span>
                </div>

                <!-- 4. Berita Acara BAST/BAP -->
                <a href="{{ route('handovers.index') }}" class="group flex flex-col items-center justify-center gap-1 py-1 text-[10px] font-bold transition-all {{ request()->routeIs('handovers.*') ? 'dock-active text-sky-400' : 'text-slate-400 hover:text-slate-200' }}">
                    <div class="dock-icon-box w-8 h-8 rounded-lg flex items-center justify-center transition-transform group-active:scale-95 {{ request()->routeIs('handovers.*') ? 'bg-sky-500/20 text-sky-400 border border-sky-400/30 shadow-[0_0_10px_rgba(56,189,248,0.3)]' : 'bg-slate-900/60 text-slate-400' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menuSections['Dokumen & Pelaporan'][0]['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="leading-none tracking-tight">BAST/BAP</span>
                </a>

                <!-- 5. Drawer Lainnya -->
                <button type="button" onclick="toggleMobileDrawer()" class="group flex flex-col items-center justify-center gap-1 py-1 text-[10px] font-bold text-slate-400 hover:text-white transition-all">
                    <div class="dock-icon-box w-8 h-8 rounded-lg flex items-center justify-center bg-slate-900/60 text-slate-400 group-hover:text-white transition-transform group-active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>
                    <span class="leading-none tracking-tight">Lainnya</span>
                </button>
            </div>
        </nav>

        <!-- MOBILE OVERFLOW DRAWER -->
        <div id="mobile-drawer" class="no-print fixed inset-0 z-50 hidden">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="toggleMobileDrawer()"></div>
            <div class="app-sidebar fixed right-0 inset-y-0 w-72 bg-[#0B1120] text-white p-5 flex flex-col justify-between shadow-2xl">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                        <span class="font-bold text-base">Menu Navigasi Lengkap</span>
                        <button type="button" onclick="toggleMobileDrawer()" class="p-1.5 rounded-lg text-slate-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="mt-4 space-y-3 overflow-y-auto max-h-[calc(100vh-210px)] pr-1">
                        @foreach ($menuSections as $sectionLabel => $menus)
                            <div>
                                <div class="px-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                                    {{ $sectionLabel }}
                                </div>
                                <div class="space-y-1">
                                    @foreach ($menus as $menu)
                                        @php $isActive = request()->routeIs($menu['active']); @endphp
                                        <a href="{{ route($menu['route']) }}"
                                           class="nav-link flex items-center justify-between px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 {{ $isActive ? 'nav-active bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 border {{ $isActive ? 'bg-white/20 border-white/40 text-white' : $menu['bg'] }}">
                                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}"/>
                                                    </svg>
                                                </div>
                                                <span class="truncate">{{ $menu['label'] }}</span>
                                            </div>
                                            @if (!empty($menu['live']))
                                                <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-full {{ $isActive ? 'bg-white/20 text-white' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' }}">LIVE</span>
                                            @endif
                                            @if (($menu['badge'] ?? null) === 'trash' && $globalTrashCount > 0)
                                                <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-full {{ $isActive ? 'bg-white text-rose-700' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40' }}">
                                                    {{ $globalTrashCount }}
                                                </span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="space-y-2">
                    <button type="button" id="pwa-install-btn-mobile" onclick="triggerPwaInstall()"
                            class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-lg shadow-emerald-950/40 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 18h16"/>
                        </svg>
                        <span>Pasang / Install di Layar HP</span>
                    </button>
                    <div class="p-2 rounded-xl border border-slate-700/80 bg-slate-900/70">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5 px-1">Pilih Tema Tampilan</div>
                        <div class="grid grid-cols-3 gap-1.5">
                            <button type="button" data-theme-option="aero" onclick="setAppTheme('aero')"
                                    class="theme-opt-btn py-2 px-1.5 rounded-lg border border-slate-700 text-[11px] font-bold text-slate-200 hover:bg-slate-800 flex flex-col items-center gap-1 cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-gradient-to-tr from-sky-400 to-emerald-400"></span>
                                <span>Aero Glass</span>
                            </button>
                            <button type="button" data-theme-option="cyber" onclick="setAppTheme('cyber')"
                                    class="theme-opt-btn py-2 px-1.5 rounded-lg border border-slate-700 text-[11px] font-bold text-slate-200 hover:bg-slate-800 flex flex-col items-center gap-1 cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-cyan-400"></span>
                                <span>Cyber HUD</span>
                            </button>
                            <button type="button" data-theme-option="light" onclick="setAppTheme('light')"
                                    class="theme-opt-btn py-2 px-1.5 rounded-lg border border-slate-700 text-[11px] font-bold text-slate-200 hover:bg-slate-800 flex flex-col items-center gap-1 cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-amber-300"></span>
                                <span>Terang</span>
                            </button>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileDrawer() {
            var drawer = document.getElementById('mobile-drawer');
            if (drawer) drawer.classList.toggle('hidden');
        }

        function getActiveAppTheme() {
            var root = document.documentElement;
            if (root.classList.contains('theme-aero')) return 'aero';
            if (root.classList.contains('theme-cyber')) return 'cyber';
            return 'light';
        }

        function syncThemePickerUI() {
            var active = getActiveAppTheme();
            document.querySelectorAll('.theme-opt-btn').forEach(function (btn) {
                var opt = btn.getAttribute('data-theme-option');
                var isMatch = (opt === active);
                var chk = btn.querySelector('.theme-check');
                if (chk) {
                    chk.classList.toggle('hidden', !isMatch);
                }
                btn.classList.toggle('bg-white/15', isMatch);
                btn.classList.toggle('border-sky-400', isMatch);
            });
            var isProj = document.documentElement.classList.contains('aero-projector');
            var projState = document.getElementById('aero-projector-state');
            if (projState) {
                projState.textContent = isProj ? 'ON' : 'OFF';
                projState.className = isProj
                    ? 'text-[10px] font-mono-code font-bold px-2 py-0.5 rounded-full bg-emerald-500 text-slate-950'
                    : 'text-[10px] font-mono-code font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-300';
            }
            var aeroProjPill = document.getElementById('aero-proj-pill');
            if (aeroProjPill) {
                aeroProjPill.textContent = isProj ? 'ON' : 'OFF';
                aeroProjPill.style.background = isProj ? 'var(--ae-accent)' : 'var(--ae-surface-hover)';
                aeroProjPill.style.color = isProj ? 'var(--ae-accent-text)' : 'var(--ae-text-2)';
            }
            var curMood = document.documentElement.getAttribute('data-aero-mood') || 'sovereign';
            document.querySelectorAll('[data-aero-mood-btn]').forEach(function (btn) {
                var match = btn.getAttribute('data-aero-mood-btn') === curMood;
                btn.style.background = match ? 'var(--ae-surface)' : 'transparent';
                btn.style.color = match ? 'var(--ae-text)' : 'var(--ae-text-2)';
                btn.style.border = match ? '1px solid var(--ae-border-strong)' : '1px solid transparent';
                btn.style.boxShadow = match ? '0 1px 4px rgba(0,0,0,0.18)' : 'none';
            });
        }

        function setAeroMood(mood) {
            document.documentElement.setAttribute('data-aero-mood', mood);
            document.documentElement.classList.remove('aero-projector');
            try {
                localStorage.setItem('logiscan-aero-mood', mood);
                localStorage.setItem('logiscan-projector', '0');
            } catch (e) {}
            syncThemePickerUI();
        }

        function toggleAeroMoreMenu(e) {
            if (e) e.stopPropagation();
            var m = document.getElementById('aero-more-menu');
            if (m) m.classList.toggle('hidden');
        }

        function toggleAeroSidebar() {
            var collapsed = document.documentElement.classList.toggle('aero-sidebar-collapsed');
            try {
                localStorage.setItem('logiscan-sidebar-collapsed', collapsed ? '1' : '0');
            } catch (e) {}
        }

        function toggleAeroProjector() {
            var active = document.documentElement.classList.toggle('aero-projector');
            try {
                localStorage.setItem('logiscan-projector', active ? '1' : '0');
            } catch (e) {}
            syncThemePickerUI();
        }

        function escapeHtml(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        var aeroSearchTimer = null;
        function scheduleAeroGlobalSearch(val) {
            var box = document.getElementById('aero-global-search-results');
            if (!box) return;
            var q = (val || '').trim();
            if (!q) {
                box.classList.add('hidden');
                box.innerHTML = '';
                return;
            }
            if (aeroSearchTimer) clearTimeout(aeroSearchTimer);
            aeroSearchTimer = setTimeout(function () {
                fetch('{{ route('global.search') }}?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function (r) {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.json();
                })
                .then(function (data) {
                    var rows = (data && data.results) ? data.results : [];
                    if (rows.length === 0) {
                        box.innerHTML = '<div class="p-3.5 text-xs font-medium text-center" style="color:var(--ae-muted)">Tidak ditemukan data untuk "' + escapeHtml(q) + '"</div>';
                    } else {
                        box.innerHTML = rows.map(function (item) {
                            return '<a href="' + escapeHtml(item.url) + '" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl transition-colors" onmouseover="this.style.background=\'var(--ae-surface-hover)\'" onmouseout="this.style.background=\'transparent\'">' +
                                '<div class="min-w-0">' +
                                    '<div class="text-xs font-bold truncate" style="color:var(--ae-text)">' + escapeHtml(item.title) + '</div>' +
                                    '<div class="text-[11px] truncate mt-0.5" style="color:var(--ae-text-2)">' + escapeHtml(item.subtitle) + '</div>' +
                                '</div>' +
                                '<span class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold" style="background:var(--ae-accent-soft);color:var(--ae-accent);border:1px solid var(--ae-accent-border)">' + escapeHtml(item.type) + ' • ' + escapeHtml(item.badge) + '</span>' +
                            '</a>';
                        }).join('');
                    }
                    box.classList.remove('hidden');
                })
                .catch(function () {
                    box.innerHTML = '<div class="p-3.5 text-xs font-medium text-center text-rose-400">Gagal memuat hasil pencarian. Periksa koneksi Anda.</div>';
                    box.classList.remove('hidden');
                });
            }, 180);
        }

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key && e.key.toLowerCase() === 'k') {
                var inp = document.getElementById('aero-global-search-input');
                if (inp && document.documentElement.classList.contains('theme-aero')) {
                    e.preventDefault();
                    inp.focus();
                    inp.select();
                }
            }
        });

        // ═══ Bell Notifikasi Toggle ═══
        function toggleNotifPanel() {
            var panel = document.getElementById('notif-panel');
            if (panel) panel.classList.toggle('hidden');
        }
        document.addEventListener('click', function(e) {
            var wrapper = document.getElementById('notif-bell-wrapper');
            var panel = document.getElementById('notif-panel');
            if (wrapper && panel && !wrapper.contains(e.target)) {
                panel.classList.add('hidden');
            }
        });

        function toggleV20Sidebar() {
            var root = document.documentElement;
            var expanded = root.classList.toggle('v20-expanded');
            try { localStorage.setItem('logiscan-v20-expanded', expanded ? '1' : '0'); } catch (e) {}
        }

        function toggleThemeMenu(e) {
            if (e) e.stopPropagation();
            var menu = document.getElementById('theme-picker-menu');
            if (menu) {
                menu.classList.toggle('hidden');
                syncThemePickerUI();
            }
        }

        function toggleAeroThemeMenu(e) {
            if (e) e.stopPropagation();
            var menu = document.getElementById('aero-theme-menu');
            if (menu) {
                menu.classList.toggle('hidden');
                syncThemePickerUI();
            }
        }

        function setAppTheme(theme) {
            var root = document.documentElement;
            root.classList.remove('theme-cyber', 'theme-aero');
            if (theme === 'aero') {
                root.classList.add('theme-aero');
            } else if (theme === 'cyber') {
                root.classList.add('theme-cyber');
            }
            try {
                localStorage.setItem('logiscan-theme', theme);
            } catch (e) {}
            syncThemePickerUI();
            var menu = document.getElementById('theme-picker-menu');
            if (menu) menu.classList.add('hidden');
            var aeroMenu = document.getElementById('aero-theme-menu');
            if (aeroMenu) aeroMenu.classList.add('hidden');
            setTimeout(renderAllBarcodes, 30);
        }

        function toggleAppTheme() {
            var cur = getActiveAppTheme();
            var next = cur === 'cyber' ? 'aero' : (cur === 'aero' ? 'light' : 'cyber');
            setAppTheme(next);
        }

        document.addEventListener('click', function (e) {
            var wrapper = document.getElementById('theme-picker-wrapper');
            var menu = document.getElementById('theme-picker-menu');
            if (wrapper && menu && !wrapper.contains(e.target)) {
                menu.classList.add('hidden');
            }
            var aeroWrap = document.getElementById('aero-theme-wrapper');
            var aeroMenu = document.getElementById('aero-theme-menu');
            if (aeroWrap && aeroMenu && !aeroWrap.contains(e.target)) {
                aeroMenu.classList.add('hidden');
            }
            var moreWrap = document.getElementById('aero-more-wrapper');
            var moreMenu = document.getElementById('aero-more-menu');
            if (moreWrap && moreMenu && !moreWrap.contains(e.target)) {
                moreMenu.classList.add('hidden');
            }
            var searchWrap = document.getElementById('aero-global-search-wrap');
            var searchBox = document.getElementById('aero-global-search-results');
            if (searchWrap && searchBox && !searchWrap.contains(e.target)) {
                searchBox.classList.add('hidden');
            }
        });

        // Saat mencetak (stiker barcode, dll) selalu gunakan tampilan terang
        var themeBeforePrint = 'light';
        window.addEventListener('beforeprint', function () {
            themeBeforePrint = getActiveAppTheme();
            document.documentElement.classList.remove('theme-cyber', 'theme-aero');
        });
        window.addEventListener('afterprint', function () {
            if (themeBeforePrint === 'cyber') document.documentElement.classList.add('theme-cyber');
            if (themeBeforePrint === 'aero') document.documentElement.classList.add('theme-aero');
        });

        function renderAllBarcodes() {
            if (typeof JsBarcode === 'undefined') return;
            var elements = document.querySelectorAll('.js-barcode');
            elements.forEach(function (el) {
                var code = el.getAttribute('data-barcode');
                var height = parseInt(el.getAttribute('data-height') || '36', 10);
                var width = parseFloat(el.getAttribute('data-width') || '1.4');
                var fontSize = parseInt(el.getAttribute('data-fontsize') || '11', 10);
                var margin = parseInt(el.getAttribute('data-margin') || '4', 10);
                if (code) {
                    try {
                        JsBarcode(el, code, {
                            format: 'CODE128',
                            lineColor: '#0f172a',
                            background: '#ffffff',
                            width: width,
                            height: height,
                            displayValue: true,
                            fontSize: fontSize,
                            margin: margin
                        });
                    } catch (err) {}
                }
            });
        }

        function openPhotoLightbox(url, title) {
            if (!url) return;
            var modal = document.getElementById('global-photo-lightbox');
            var img = document.getElementById('global-photo-lightbox-img');
            var caption = document.getElementById('global-photo-lightbox-title');
            var downloadBtn = document.getElementById('global-photo-lightbox-download');
            if (!modal || !img) return;
            img.src = url;
            if (caption) caption.textContent = title || 'Foto Barang Logistik';
            if (downloadBtn) {
                downloadBtn.href = url;
                downloadBtn.download = (title ? title.toLowerCase().replace(/[^a-z0-9]/g, '-') : 'foto-barang') + '.jpg';
            }
            modal.classList.remove('hidden');
        }

        function closePhotoLightbox() {
            var modal = document.getElementById('global-photo-lightbox');
            if (modal) modal.classList.add('hidden');
        }

        var currentBarcodeData = { code: '', name: '', itemCode: '' };

        function openBarcodeModal(barcode, name, itemCode, categoryName, brand, stock) {
            currentBarcodeData = { code: barcode, name: name, itemCode: itemCode };
            var modal = document.getElementById('global-barcode-modal');
            var svg = document.getElementById('barcode-modal-svg');
            var nameEl = document.getElementById('barcode-modal-name');
            var detailsEl = document.getElementById('barcode-modal-details');
            var printBtn = document.getElementById('barcode-modal-print-btn');

            if (nameEl) nameEl.textContent = name;
            if (detailsEl) detailsEl.textContent = 'Kode: ' + itemCode + ' • Kategori: ' + (categoryName || '-') + (brand ? ' • Merek: ' + brand : '') + (stock ? ' • Stok: ' + stock : '');
            if (printBtn) printBtn.href = '{{ route('items.barcode-studio') }}?barcode=' + encodeURIComponent(barcode);

            if (svg && typeof JsBarcode === 'function') {
                try {
                    JsBarcode(svg, barcode, {
                        format: "CODE128",
                        width: 2.2,
                        height: 64,
                        displayValue: true,
                        fontSize: 14,
                        margin: 8,
                        background: "#ffffff",
                        lineColor: "#000000"
                    });
                } catch (e) {
                    console.error('Barcode render error:', e);
                }
            }

            if (modal) modal.classList.remove('hidden');
        }

        function closeBarcodeModal() {
            var modal = document.getElementById('global-barcode-modal');
            if (modal) modal.classList.add('hidden');
        }

        function downloadCurrentBarcodePng() {
            var svg = document.getElementById('barcode-modal-svg');
            var canvas = document.getElementById('barcode-modal-canvas');
            if (!svg || !canvas) return;

            var xml = new XMLSerializer().serializeToString(svg);
            var svg64 = btoa(unescape(encodeURIComponent(xml)));
            var image64 = 'data:image/svg+xml;base64,' + svg64;

            var img = new Image();
            img.onload = function () {
                var padding = 20;
                canvas.width = img.width + (padding * 2);
                canvas.height = img.height + 70;
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.font = 'bold 13px sans-serif';
                ctx.fillStyle = '#0f172a';
                ctx.textAlign = 'center';
                ctx.fillText('LOGISTIK.TOC • ' + (currentBarcodeData.name || 'BARCODE BARANG'), canvas.width / 2, 22);

                ctx.font = '11px monospace';
                ctx.fillStyle = '#64748b';
                ctx.fillText('KODE: ' + (currentBarcodeData.itemCode || '-'), canvas.width / 2, 38);

                ctx.drawImage(img, padding, 48);

                var a = document.createElement('a');
                a.download = 'barcode-' + (currentBarcodeData.code || 'export') + '.png';
                a.href = canvas.toDataURL('image/png');
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            };
            img.src = image64;
        }

        // Fitur 15 Menit Sesi Ketat Persisten (900 Detik Tanpa Reset Gerak Mouse)
        function startSession15MinTimer() {
            var sessionDuration = 15 * 60 * 1000; // 15 menit = 900.000 ms
            var storedExpires = sessionStorage.getItem('toc_session_expires_at');
            var now = Date.now();

            if (!storedExpires || parseInt(storedExpires, 10) <= now) {
                storedExpires = String(now + sessionDuration);
                sessionStorage.setItem('toc_session_expires_at', storedExpires);
            }

            var expiresAt = parseInt(storedExpires, 10);
            var timerEl = document.getElementById('session-countdown-timer');
            var mobileTimerEl = document.getElementById('session-countdown-mobile');
            var aeroTimerEl = document.getElementById('aero-session-timer');

            function updateDisplay() {
                var remainingMs = Math.max(0, expiresAt - Date.now());
                var remainingSec = Math.floor(remainingMs / 1000);
                var mm = String(Math.floor(remainingSec / 60)).padStart(2, '0');
                var ss = String(remainingSec % 60).padStart(2, '0');
                var timeText = mm + ':' + ss;

                if (timerEl) timerEl.textContent = timeText;
                if (mobileTimerEl) mobileTimerEl.textContent = timeText;
                if (aeroTimerEl) aeroTimerEl.textContent = timeText;

                if (remainingSec <= 0) {
                    sessionStorage.removeItem('toc_session_expires_at');
                    var logoutForm = document.getElementById('auto-logout-form');
                    if (logoutForm) {
                        logoutForm.submit();
                    } else {
                        window.location.href = '{{ route('login') }}';
                    }
                }
            }

            updateDisplay();
            setInterval(updateDisplay, 1000);
        }

        // Web Audio API Sound Feedback (Crisp Beep & Warning Buzzer)
        function playScanSound(type) {
            try {
                var AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                var ctx = new AudioContextClass();
                if (ctx.state === 'suspended') {
                    ctx.resume();
                }
                if (type === 'success' || !type) {
                    var osc = ctx.createOscillator();
                    var gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(880, ctx.currentTime);
                    osc.frequency.setValueAtTime(1760, ctx.currentTime + 0.08);
                    gain.gain.setValueAtTime(0.2, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.22);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.22);
                } else if (type === 'error') {
                    var oscErr = ctx.createOscillator();
                    var gainErr = ctx.createGain();
                    oscErr.type = 'sawtooth';
                    oscErr.frequency.setValueAtTime(220, ctx.currentTime);
                    oscErr.frequency.linearRampToValueAtTime(160, ctx.currentTime + 0.28);
                    gainErr.gain.setValueAtTime(0.25, ctx.currentTime);
                    gainErr.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.28);
                    oscErr.connect(gainErr);
                    gainErr.connect(ctx.destination);
                    oscErr.start();
                    oscErr.stop(ctx.currentTime + 0.28);
                }
            } catch (err) {}
        }

        // PWA Service Worker & Install Prompt
        var deferredPwaPrompt = null;
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPwaPrompt = e;
            var installBanner = document.getElementById('pwa-install-banner');
            if (installBanner) installBanner.classList.remove('hidden');
            var installBtnMobile = document.getElementById('pwa-install-btn-mobile');
            if (installBtnMobile) installBtnMobile.classList.remove('hidden');
        });

        function triggerPwaInstall() {
            if (deferredPwaPrompt) {
                deferredPwaPrompt.prompt();
                deferredPwaPrompt.userChoice.then(function (choice) {
                    deferredPwaPrompt = null;
                    var installBanner = document.getElementById('pwa-install-banner');
                    if (installBanner) installBanner.classList.add('hidden');
                });
            } else {
                alert('Untuk memasang aplikasi di HP: Tekan tombol Menu browser (titik 3 di kanan atas Chrome, atau tombol Share di Safari iOS), lalu pilih "Tambahkan ke Layar Utama" (Add to Home Screen).');
            }
        }

        function startLiveClock() {
            var clockEl = document.getElementById('live-wib-clock');
            if (!clockEl) return;
            setInterval(function () {
                var now = new Date();
                var d = String(now.getDate()).padStart(2, '0');
                var m = String(now.getMonth() + 1).padStart(2, '0');
                var y = now.getFullYear();
                var hh = String(now.getHours()).padStart(2, '0');
                var mm = String(now.getMinutes()).padStart(2, '0');
                var ss = String(now.getSeconds()).padStart(2, '0');
                clockEl.textContent = d + '/' + m + '/' + y + ' • ' + hh + ':' + mm + ':' + ss + ' WIB';
            }, 1000);
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderAllBarcodes();
            startLiveClock();
            startSession15MinTimer();
            syncThemePickerUI();

            // Register PWA Service Worker
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            }
        });
    </script>

    <!-- Form Auto-Logout 15 Menit -->
    <form id="auto-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <!-- Modal Lightbox Foto Barang Global -->
    <div id="global-photo-lightbox" class="no-print fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closePhotoLightbox()"></div>
        <div class="relative z-10 max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between">
                <h4 id="global-photo-lightbox-title" class="text-sm font-bold truncate">Foto Barang Logistik</h4>
                <div class="flex items-center gap-2">
                    <a id="global-photo-lightbox-download" href="#" download="foto-barang.jpg"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-all shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh Foto</span>
                    </a>
                    <button type="button" onclick="closePhotoLightbox()" class="text-slate-400 hover:text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-4 flex items-center justify-center bg-slate-950/40">
                <img id="global-photo-lightbox-img" src="" alt="Foto Barang" class="max-h-[420px] w-auto rounded-xl object-contain">
            </div>
        </div>
    </div>

    <!-- Modal Pratinjau & Unduh Barcode Global (Gambar 3) -->
    <div id="global-barcode-modal" class="no-print fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm" onclick="closeBarcodeModal()"></div>
        <div class="relative z-10 max-w-md w-full bg-[#0B1120] text-white rounded-3xl border-2 border-cyan-500/40 shadow-2xl overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#070D18] via-[#0B1528] to-[#070D18] border-b border-cyan-500/20 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-cyan-500/20 border border-cyan-400/50 flex items-center justify-center text-cyan-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold uppercase tracking-wide text-white">Pratinjau & Unduh Barcode</h4>
                        <p class="text-[11px] text-slate-400">Label barcode siap cetak dan simpan ke galeri perangkat</p>
                    </div>
                </div>
                <button type="button" onclick="closeBarcodeModal()" class="text-slate-400 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-4">
                <div class="p-4 rounded-2xl bg-white text-slate-900 border-2 border-slate-200 text-center shadow-inner flex flex-col items-center justify-center">
                    <div id="barcode-modal-title" class="text-xs font-bold text-slate-500 uppercase tracking-widest font-mono-code mb-1">LOGISTIK.TOC</div>
                    <div id="barcode-modal-name" class="text-base font-extrabold text-slate-900 leading-tight mb-2">Nama Barang</div>
                    <div class="w-full flex justify-center py-2">
                        <svg id="barcode-modal-svg" class="max-w-[260px] h-auto"></svg>
                    </div>
                    <div id="barcode-modal-details" class="text-xs text-slate-500 font-medium mt-1">Kode: BRG-001 • Kategori: Aset</div>
                </div>

                <canvas id="barcode-modal-canvas" class="hidden"></canvas>

                <div class="grid grid-cols-2 gap-2.5 pt-1">
                    <button type="button" onclick="downloadCurrentBarcodePng()"
                            class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs flex items-center justify-center gap-2 shadow-lg shadow-emerald-950/40 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh Barcode (PNG)</span>
                    </button>
                    <a id="barcode-modal-print-btn" href="#" target="_blank"
                       class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-cyan-300 border border-slate-700 font-extrabold text-xs flex items-center justify-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Cetak Stiker Label</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- UI/UX Pro Max: Micro-Haptic & Mobile Quick Hub Scripts -->
    <script>
        function handleCenterScanClick(e) {
            if ((window.location.pathname.endsWith('/scan') || window.location.pathname.indexOf('/scan') !== -1) && typeof startCameraScanner === 'function') {
                startCameraScanner(true);
                return;
            }
            toggleMobileQuickHub(e);
        }

        function toggleMobileQuickHub(e) {
            if (e) e.stopPropagation();
            const hub = document.getElementById('mobile-quick-hub');
            const backdrop = document.getElementById('mobile-quick-hub-backdrop');
            if (!hub) return;
            const isHidden = hub.classList.contains('hidden');
            if (isHidden) {
                hub.classList.remove('hidden');
                backdrop?.classList.remove('hidden');
                if (navigator.vibrate) {
                    try { navigator.vibrate(30); } catch (err) {}
                }
            } else {
                hub.classList.add('hidden');
                backdrop?.classList.add('hidden');
            }
        }

        // Global Micro-Haptic Tactile Feedback on Mobile
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('button, a[href*="scan"], a[href*="handovers"], a[href*="items"], .btn');
            if (btn && navigator.vibrate) {
                try { navigator.vibrate(25); } catch (err) {}
            }
        }, { passive: true });

        // Global Double-Submit Protection untuk semua form mutasi (POST/PUT/PATCH/DELETE)
        window.resetFormSubmitLock = function(form) {
            if (!form) return;
            delete form.dataset.submitting;
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function(btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-60', 'cursor-not-allowed');
                if (btn.dataset.originalHtml !== undefined) {
                    btn.innerHTML = btn.dataset.originalHtml;
                } else if (btn.dataset.originalValue !== undefined) {
                    btn.value = btn.dataset.originalValue;
                }
            });
        };

        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            if (e.defaultPrevented) return;

            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET' || form.hasAttribute('data-no-submit-lock')) return;

            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function(btn) {
                if (btn.tagName === 'INPUT') {
                    if (btn.dataset.originalValue === undefined) {
                        btn.dataset.originalValue = btn.value;
                    }
                    btn.value = 'Memproses...';
                } else {
                    if (btn.dataset.originalHtml === undefined) {
                        btn.dataset.originalHtml = btn.innerHTML;
                    }
                    btn.textContent = 'Memproses...';
                }
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        });

        window.addEventListener('pageshow', function() {
            document.querySelectorAll('form[data-submitting="true"]').forEach(function(form) {
                window.resetFormSubmitLock(form);
            });
        });

        /* =====================================================================
           LIVE BACKGROUND OPSI 1 — NEURAL TACTICAL GRID (60FPS GPU CANVAS)
           ===================================================================== */
        (function () {
            var canvas = document.getElementById('toc-live-bg-canvas');
            if (!canvas || !canvas.getContext) return;
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var ctx = canvas.getContext('2d');
            var w = 0, h = 0, t = 0, rafId = null;
            var nodes = [];

            function getPalette() {
                var root = document.documentElement;
                if (root.classList.contains('theme-aero')) {
                    var mood = root.getAttribute('data-aero-mood') || 'spatial';
                    if (mood === 'sovereign') {
                        return {
                            grid: 'rgba(245, 158, 11, 0.032)',
                            beam: 'rgba(251, 191, 36, 0.055)',
                            primary: '251, 191, 36',
                            secondary: '217, 119, 6'
                        };
                    }
                    return {
                        grid: 'rgba(56, 189, 248, 0.032)',
                        beam: 'rgba(56, 189, 248, 0.05)',
                        primary: '56, 189, 248',
                        secondary: '16, 185, 129'
                    };
                }
                return {
                    grid: 'rgba(34, 211, 238, 0.042)',
                    beam: 'rgba(34, 211, 238, 0.075)',
                    primary: '34, 211, 238',
                    secondary: '16, 185, 129'
                };
            }

            function initNodes() {
                nodes.length = 0;
                var count = Math.min(70, Math.max(32, Math.floor((w * h) / 24000)));
                for (var i = 0; i < count; i++) {
                    nodes.push({
                        x: Math.random() * w,
                        y: Math.random() * h,
                        vx: (Math.random() - 0.5) * 0.42,
                        vy: (Math.random() - 0.5) * 0.42,
                        r: 1.3 + Math.random() * 1.7,
                        alt: Math.random() > 0.65
                    });
                }
            }

            function resize() {
                var dpr = Math.min(window.devicePixelRatio || 1, 2);
                w = window.innerWidth;
                h = window.innerHeight;
                canvas.width = w * dpr;
                canvas.height = h * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                initNodes();
            }

            function draw() {
                var root = document.documentElement;
                var active = root.classList.contains('theme-cyber') || root.classList.contains('theme-aero');
                if (!active || document.hidden) {
                    rafId = requestAnimationFrame(draw);
                    return;
                }

                t += 0.016;
                var pal = getPalette();
                ctx.clearRect(0, 0, w, h);

                // Subtle drifting tactical grid
                ctx.strokeStyle = pal.grid;
                ctx.lineWidth = 1;
                var step = 64;
                var offset = (t * 10) % step;
                for (var gx = offset; gx < w; gx += step) {
                    ctx.beginPath();
                    ctx.moveTo(gx, 0);
                    ctx.lineTo(gx, h);
                    ctx.stroke();
                }
                for (var gy = offset; gy < h; gy += step) {
                    ctx.beginPath();
                    ctx.moveTo(0, gy);
                    ctx.lineTo(w, gy);
                    ctx.stroke();
                }

                // Soft horizontal radar sweep
                var scanY = ((t * 50) % (h + 160)) - 80;
                var grad = ctx.createLinearGradient(0, scanY - 55, 0, scanY + 55);
                grad.addColorStop(0, 'rgba(0,0,0,0)');
                grad.addColorStop(0.5, pal.beam);
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = grad;
                ctx.fillRect(0, scanY - 55, w, 110);

                // Neural nodes & connecting telemetry links
                for (var i = 0; i < nodes.length; i++) {
                    var a = nodes[i];
                    a.x += a.vx;
                    a.y += a.vy;
                    if (a.x < 0 || a.x > w) a.vx *= -1;
                    if (a.y < 0 || a.y > h) a.vy *= -1;

                    for (var j = i + 1; j < nodes.length; j++) {
                        var b = nodes[j];
                        var dist = Math.hypot(a.x - b.x, a.y - b.y);
                        if (dist < 150) {
                            var alpha = (1 - dist / 150) * 0.25;
                            var rgb = a.alt ? pal.secondary : pal.primary;
                            ctx.strokeStyle = 'rgba(' + rgb + ',' + alpha + ')';
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                        }
                    }

                    var dotRgb = a.alt ? pal.secondary : pal.primary;
                    ctx.fillStyle = 'rgba(' + dotRgb + ',0.72)';
                    ctx.beginPath();
                    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                    ctx.fill();
                }

                rafId = requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize);
            resize();
            rafId = requestAnimationFrame(draw);
        })();

        /* =====================================================================
           PENCATATAN LOKASI GPS PASCA-LOGIN (AMAN DARI SCANNER HALAMAN PUBLIK)
           ===================================================================== */
        (function () {
            try {
                if (!('geolocation' in navigator)) return;
                if (sessionStorage.getItem('toc_gps_synced') === '1') return;

                navigator.geolocation.getCurrentPosition(function (pos) {
                    sessionStorage.setItem('toc_gps_synced', '1');
                    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    fetch('{{ route('access-logs.location') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            latitude: pos.coords.latitude,
                            longitude: pos.coords.longitude
                        })
                    }).catch(function () {});
                }, function () {
                    sessionStorage.setItem('toc_gps_synced', '1');
                }, { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 });
            } catch (e) {}
        })();
    </script>

    @stack('scripts')
</body>
</html>
