/*!
 * LOGISTIK.TOC — Live Background: DATA STREAM (opsi C)
 * Diekstrak persis dari public/bg-preview.html (palet yang disetujui):
 *   TRAIL_MAIN   #d5fbff → #67e8f9 → #22d3ee → #38bdf8 → #0b84f3
 *   TRAIL_ACCENT aksen teal #2dd4bf hanya ~8% kolom
 *   Dua lapis kedalaman (BS 0.4), kepala bercahaya, mutasi karakter.
 *
 * Controller kecil:
 *   window.TocLiveBg.setEnabled(bool)  — nyalakan/matikan renderer
 *   window.TocLiveBg.redraw()          — gambar satu bingkai statis
 *
 * Perilaku: init hanya di tema Cyber; jeda saat html.theme-aero aktif
 * atau document.hidden; lanjut dengan resize segar saat kembali ke
 * Cyber; prefers-reduced-motion → satu bingkai statis tanpa rAF;
 * DPR dibatasi 2; resize debounce 120ms.
 */
(function () {
    'use strict';

    var canvas = document.getElementById('live-bg-canvas');
    if (!canvas || !canvas.getContext) { return; }
    var ctx = canvas.getContext('2d');
    if (!ctx) { return; }

    var W = 0, H = 0, DPR = 1;
    var reducedQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    var reduced = !!reducedQuery.matches;

    var rafId = 0;
    var lastTs = 0;
    var enabled = true;
    var stream = null;

    var MONO = '"JetBrains Mono", ui-monospace, Menlo, Consolas, monospace';

    function clamp(v, a, b) { return v < a ? a : (v > b ? b : v); }

    /* ── Sprite glow pra-render (murah, tanpa shadowBlur per frame) ── */
    function makeGlow(rgb) {
        var s = document.createElement('canvas');
        s.width = 64; s.height = 64;
        var c = s.getContext('2d');
        var g = c.createRadialGradient(32, 32, 0, 32, 32, 32);
        g.addColorStop(0, 'rgba(' + rgb + ',1)');
        g.addColorStop(0.22, 'rgba(' + rgb + ',0.42)');
        g.addColorStop(0.55, 'rgba(' + rgb + ',0.12)');
        g.addColorStop(1, 'rgba(' + rgb + ',0)');
        c.fillStyle = g;
        c.fillRect(0, 0, 64, 64);
        return s;
    }
    var GLOW_WHITE = makeGlow('186,250,255');

    /* ═══════════════════════════════════════════════════════════
       DATA STREAM — hujan kode biner/heksadesimal dua lapis:
       latar dirender di kanvas off-screen beresolusi rendah lalu
       di-scale-up (blur kedalaman murah), depan tajam dengan kepala
       bercahaya. Palet mengikuti token halaman login.
       ═══════════════════════════════════════════════════════════ */
    function makeStream() {
        var BS = 0.4;
        var back = document.createElement('canvas');
        var bctx = back.getContext('2d');
        if (!bctx) { bctx = null; }
        var frontCols = [];
        var backCols = [];
        var HEX = '0123456789ABCDEF';
        var BIN = '01';

        function newCol(x, cell, sMin, sMax, lMin, lMax, scatter, limit) {
            var len = Math.floor(lMin + Math.random() * (lMax - lMin));
            var chars = Math.random() < 0.55 ? HEX : BIN;
            var cells = [];
            for (var i = 0; i < len; i++) {
                cells.push(chars.charAt(Math.floor(Math.random() * chars.length)));
            }
            return {
                x: x, cell: cell, len: len, cells: cells, chars: chars,
                head: scatter ? Math.random() * (limit + len * cell * 0.8) : -Math.random() * 260,
                speed: sMin + Math.random() * (sMax - sMin),
                mut: 0.05 + Math.random() * 0.25,
                tint: Math.random()
            };
        }

        function makeCols(spacing, cell, sMin, sMax, lMin, lMax, scatter, limit) {
            var cols = [];
            var n = Math.ceil(W / spacing) + 2;
            for (var i = 0; i < n; i++) {
                cols.push(newCol(i * spacing + spacing * 0.5, cell, sMin, sMax, lMin, lMax, scatter, limit));
            }
            return cols;
        }

        function resetCol(c, limit) {
            var len = Math.floor(c.len * 0.7 + Math.random() * c.len * 0.6) + 6;
            var cells = [];
            for (var i = 0; i < len; i++) {
                cells.push(c.chars.charAt(Math.floor(Math.random() * c.chars.length)));
            }
            c.len = len;
            c.cells = cells;
            c.head = -Math.random() * 220;
            c.speed = c.speed * 0.7 + (c.speed * 0.6) * Math.random();
            c.tint = Math.random();
            c.limit = limit;
        }

        function build() {
            var bw = Math.max(2, Math.round(W * BS));
            var bh = Math.max(2, Math.round(H * BS));
            back.width = bw;
            back.height = bh;
            frontCols = makeCols(30, 18, 70, 200, 9, 16, true, H);
            backCols = makeCols(13, 13, 26, 70, 8, 14, true, bh);
            var i;
            for (i = 0; i < frontCols.length; i++) frontCols[i].limit = H;
            for (i = 0; i < backCols.length; i++) backCols[i].limit = bh;
        }
        build();

        /* Palet mengikuti token halaman login:
           kepala #d5fbff → #67e8f9 → #22d3ee → #38bdf8 → #0b84f3
           (bergema gradien tombol login), teal #2dd4bf hanya aksen ~8%. */
        var TRAIL_MAIN = [
            'rgba(213,251,255,1)', /* #d5fbff — kepala putih-cyan */
            'rgba(103,232,249,1)',      /* #67e8f9 — bright cyan    */
            'rgba(34,211,238,1)',       /* #22d3ee — primary cyan   */
            'rgba(56,189,248,1)',       /* #38bdf8 — sky            */
            'rgba(11,132,243,1)'        /* #0b84f3 — ekor biru redup*/
        ];
        var TRAIL_ACCENT = [
            'rgba(213,251,255,1)',
            'rgba(165,242,254,1)',      /* #a5f3fc                  */
            'rgba(45,212,191,1)',       /* #2dd4bf — teal accent    */
            'rgba(34,211,238,1)',       /* #22d3ee                  */
            'rgba(11,132,243,1)'        /* #0b84f3                  */
        ];

        function trailFor(tint) {
            return tint < 0.92 ? TRAIL_MAIN : TRAIL_ACCENT;
        }

        /* Posisi sel di sepanjang jejak → langkah gradien warna */
        function stepFor(f) {
            return f < 0.10 ? 0 : f < 0.30 ? 1 : f < 0.60 ? 2 : f < 0.85 ? 3 : 4;
        }

        function stepCols(cols, dt) {
            for (var i = 0; i < cols.length; i++) {
                var c = cols[i];
                c.head += c.speed * dt;
                if (c.head - c.len * c.cell > c.limit + 60) resetCol(c, c.limit);
                c.mut -= dt;
                if (c.mut <= 0 && c.cells.length) {
                    c.mut = 0.07 + Math.random() * 0.22;
                    c.cells[Math.floor(Math.random() * c.cells.length)] =
                        c.chars.charAt(Math.floor(Math.random() * c.chars.length));
                }
            }
        }

        function paintLayer(target, cols, fontPx, baseAlpha, glowAtHead) {
            target.font = '600 ' + fontPx + 'px ' + MONO;
            target.textAlign = 'center';
            target.textBaseline = 'middle';
            for (var i = 0; i < cols.length; i++) {
                var c = cols[i];
                var trail = trailFor(c.tint);
                var limit = c.limit;
                for (var k = 0; k < c.len; k++) {
                    var y = c.head - k * c.cell;
                    if (y < -c.cell || y > limit + c.cell) continue;
                    var a = k === 0 ? 1 : Math.pow(1 - k / c.len, 1.35);
                    /* Gradien vertikal: kepala terang → cyan → ekor biru redup */
                    target.globalAlpha = baseAlpha * (k === 0 ? 0.95 : a * 0.6);
                    target.fillStyle = trail[stepFor(k / c.len)];
                    target.fillText(c.cells[k % c.cells.length], c.x, y);
                }
                target.globalAlpha = 1;
                if (glowAtHead && c.head > -c.cell && c.head < limit + c.cell) {
                    target.globalAlpha = 0.5;
                    target.drawImage(GLOW_WHITE, c.x - 16, c.head - 16, 32, 32);
                    target.globalAlpha = 1;
                    target.fillStyle = 'rgba(213,251,255,0.95)';
                    target.fillText(c.cells[0], c.x, c.head);
                }
            }
            target.globalAlpha = 1;
        }

        function draw(dt) {
            /* Lapisan latar: render di kanvas kecil, lalu di-scale-up */
            if (bctx) {
                bctx.clearRect(0, 0, back.width, back.height);
                stepCols(backCols, dt);
                paintLayer(bctx, backCols, 10, 0.34, false);
            }
            ctx.clearRect(0, 0, W, H);
            if (bctx) {
                ctx.drawImage(back, 0, 0, W, H);
            }
            stepCols(frontCols, dt);
            paintLayer(ctx, frontCols, 13, 1, true);
        }

        return {
            draw: draw,
            resize: build,
            destroy: function () {
                frontCols.length = 0;
                backCols.length = 0;
                back.width = 1; back.height = 1;
            }
        };
    }

    /* ═══════════════════════════════════════════════════════════
       LOOP & KONDISI (tema / visibilitas / reduced-motion)
       ═══════════════════════════════════════════════════════════ */
    function isAero() {
        return document.documentElement.classList.contains('theme-aero');
    }

    function shouldAnimate() {
        return enabled && !reduced && !document.hidden && !isAero();
    }

    function shouldPaint() {
        return enabled && !isAero();
    }

    function stopLoop() {
        if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = 0;
        }
    }

    function loop(ts) {
        rafId = 0;
        var dt = lastTs ? Math.min((ts - lastTs) / 1000, 0.05) : 0;
        lastTs = ts;
        if (stream) stream.draw(dt, ts / 1000);
        if (shouldAnimate()) {
            rafId = requestAnimationFrame(loop);
        }
    }

    function startLoop() {
        if (rafId || !shouldAnimate()) return;
        lastTs = 0;
        rafId = requestAnimationFrame(loop);
    }

    function paintStatic() {
        if (stream && shouldPaint()) stream.draw(0, 0);
    }

    /* Resize: DPR dibatasi 2, debounce 120ms, rebuild kolom + bingkai segar */
    function doResize() {
        DPR = Math.min(window.devicePixelRatio || 1, 2);
        W = Math.max(1, window.innerWidth);
        H = Math.max(1, window.innerHeight);
        canvas.width = Math.round(W * DPR);
        canvas.height = Math.round(H * DPR);
        canvas.style.width = W + 'px';
        canvas.style.height = H + 'px';
        ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
        if (!stream) {
            stream = makeStream();
        } else {
            stream.resize();
        }
        paintStatic(); /* bingkai segar — tidak pernah kosong saat resume */
        if (shouldAnimate()) startLoop();
        else stopLoop();
    }

    var resizeTimer = 0;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(doResize, 120);
    }, { passive: true });

    /* Tab tersembunyi → jeda; terlihat → lanjut */
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopLoop();
        } else if (shouldAnimate()) {
            startLoop();
        }
    });

    /* Ganti tema Cyber ⇄ Aero (setLoginTheme tidak dispatch event) */
    var wasAero = isAero();
    if (typeof MutationObserver === 'function') {
        new MutationObserver(function () {
            var aero = isAero();
            if (aero === wasAero) return;
            wasAero = aero;
            if (aero) {
                stopLoop(); /* theme-aero: kanvas disembunyikan CSS + loop dijeda */
            } else {
                doResize(); /* kembali ke Cyber: resize segar, tidak ada latar kosong */
            }
        }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    }

    /* prefers-reduced-motion: ubahan sistem → bingkai statis / animasi penuh */
    function onMotionChange() {
        reduced = !!reducedQuery.matches;
        if (reduced) {
            stopLoop();
            paintStatic();
        } else {
            startLoop();
        }
    }
    if (typeof reducedQuery.addEventListener === 'function') {
        reducedQuery.addEventListener('change', onMotionChange);
    } else if (typeof reducedQuery.addListener === 'function') {
        reducedQuery.addListener(onMotionChange);
    }

    /* Font selesai memuat → gambar ulang agar glyph memakai JetBrains Mono */
    if (document.fonts && document.fonts.ready && document.fonts.ready.then) {
        document.fonts.ready.then(function () { paintStatic(); });
    }

    /* ═══════════════════════════════════════════════════════════
       CONTROLLER PUBLIK
       ═══════════════════════════════════════════════════════════ */
    window.TocLiveBg = {
        setEnabled: function (on) {
            on = !!on;
            if (on === enabled) return;
            enabled = on;
            if (enabled) {
                doResize();
            } else {
                stopLoop();
                ctx.clearRect(0, 0, W, H);
            }
        },
        redraw: function () {
            paintStatic();
        }
    };

    /* Init — hanya melukis/menganimasikan saat tema Cyber aktif */
    doResize();
    if (shouldAnimate()) startLoop();
})();
