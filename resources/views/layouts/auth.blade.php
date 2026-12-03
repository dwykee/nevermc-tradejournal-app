<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sign In') — NeverMC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        surface: '#0b0d12',
                        primary: '#aac4ff',
                        cobalt: '#3D63FF',
                        violet: '#7c6aff',
                        win: '#34d399',
                        loss: '#f87171',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }
        html, body { overflow-x: clip; }
        body {
            background-color: #07090e;
            color: #e6eaf5;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        .tnum { font-variant-numeric: tabular-nums; }

        /* Elevated Liquid Glass Right Panel (matching Payoneer right rounded panel) */
        .auth-panel-right {
            background:
                radial-gradient(520px 360px at 80% 0%, rgba(61, 99, 255, 0.11), transparent 65%),
                radial-gradient(460px 340px at 10% 100%, rgba(124, 106, 255, 0.08), transparent 65%),
                linear-gradient(160deg, rgba(20, 25, 38, 0.92) 0%, rgba(13, 16, 25, 0.97) 100%);
            backdrop-filter: blur(32px) saturate(180%);
            -webkit-backdrop-filter: blur(32px) saturate(180%);
            box-shadow:
                -24px 0 60px rgba(0, 0, 0, 0.55),
                inset 1px 0 0 rgba(255, 255, 255, 0.10);
        }

        /* Clean Pill Input */
        .auth-pill-input {
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .auth-pill-input:hover {
            border-color: rgba(255, 255, 255, 0.20);
        }
        .auth-pill-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(170, 196, 255, 0.55);
            box-shadow: 0 0 0 3px rgba(61, 99, 255, 0.18);
        }

        /* Clean Gradient Pill CTA (Payoneer-style single pill) */
        .auth-pill-cta {
            position: relative;
            overflow: hidden;
            background: linear-gradient(90deg, #3D63FF 0%, #5b62ff 52%, #7c6aff 100%);
            box-shadow:
                0 10px 28px rgba(61, 99, 255, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, filter 0.2s ease;
        }
        .auth-pill-cta:hover {
            filter: brightness(1.06);
            box-shadow:
                0 14px 34px rgba(61, 99, 255, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.36);
        }
        .auth-pill-cta:active {
            transform: scale(0.985);
        }

        /* Left Showcase Kinetic Animations */
        @keyframes phoneSlideInLeft {
            0%   { opacity: 0; transform: rotate(-13deg) translate3d(0, 48px, 0) scale(0.95); }
            100% { opacity: 1; transform: rotate(-10deg) translate3d(0, 0, 0) scale(1); }
        }
        @keyframes phoneSlideInRight {
            0%   { opacity: 0; transform: rotate(12deg) translate3d(0, 48px, 0) scale(0.95); }
            100% { opacity: 1; transform: rotate(9deg) translate3d(0, 0, 0) scale(1); }
        }
        @keyframes phoneLift {
            0%, 100% { transform: rotate(-10deg) translate3d(var(--px, 0px), var(--py, 0px), 0); }
            50%      { transform: rotate(-9.2deg) translate3d(var(--px, 0px), calc(var(--py, 0px) - 8px), 0); }
        }
        @keyframes phoneLiftRight {
            0%, 100% { transform: rotate(9deg) translate3d(var(--px, 0px), var(--py, 0px), 0); }
            50%      { transform: rotate(8.2deg) translate3d(var(--px, 0px), calc(var(--py, 0px) - 8px), 0); }
        }
        @keyframes fadeSlideUp {
            0%   { opacity: 0; transform: translate3d(0, 18px, 0); filter: blur(4px); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); filter: blur(0); }
        }
        @keyframes ringBreathe {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.7; }
            50%      { transform: translate(-50%, -50%) scale(1.06); opacity: 1; }
        }
        @keyframes orbitSpin {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to   { transform: translate(-50%, -50%) rotate(360deg); }
        }
        @keyframes barGrow {
            0%   { transform: scaleY(0); opacity: 0.3; }
            100% { transform: scaleY(1); opacity: 1; }
        }
        @keyframes sparkDraw {
            from { stroke-dashoffset: 340; }
            to   { stroke-dashoffset: 0; }
        }
        @keyframes rowIn {
            0%   { opacity: 0; transform: translate3d(-10px, 6px, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes glowDrift {
            0%, 100% { transform: translate3d(-50%, 0, 0) scale(1); }
            50%      { transform: translate3d(-46%, 14px, 0) scale(1.08); }
        }

        .showcase-fade-1 { animation: fadeSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both; }
        .showcase-fade-2 { animation: fadeSlideUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both; }
        .showcase-glow-anim { animation: glowDrift 12s ease-in-out infinite; will-change: transform; }
        .ring-breathe-1 { animation: ringBreathe 7s ease-in-out infinite; }
        .ring-breathe-2 { animation: ringBreathe 9s ease-in-out 1s infinite; }
        .ring-orbit { animation: orbitSpin 16s linear infinite; will-change: transform; }

        .phone-float {
            animation:
                phoneSlideInLeft 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both,
                phoneLift 6.5s ease-in-out 1.1s infinite;
            will-change: transform;
        }
        .phone-float-right {
            animation:
                phoneSlideInRight 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both,
                phoneLiftRight 6.5s ease-in-out 1.1s infinite;
            will-change: transform;
        }
        .bar-anim {
            transform-origin: bottom;
            animation: barGrow 0.75s cubic-bezier(0.34, 1.4, 0.64, 1) var(--d, 0.35s) both;
        }
        .spark-draw {
            stroke-dasharray: 340;
            stroke-dashoffset: 340;
            animation: sparkDraw 1.25s cubic-bezier(0.22, 1, 0.36, 1) 0.45s forwards;
        }
        .trade-row-anim {
            animation: rowIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) var(--d, 0.45s) both;
        }

        @media (max-width: 1024px) {
            .auth-panel-right {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                box-shadow: none !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .showcase-fade-1, .showcase-fade-2, .showcase-glow-anim,
            .ring-breathe-1, .ring-breathe-2, .ring-orbit,
            .bar-anim, .spark-draw, .trade-row-anim { animation: none !important; opacity: 1 !important; stroke-dashoffset: 0 !important; }
            .phone-float { animation: none !important; transform: rotate(-10deg); }
            .phone-float-right { animation: none !important; transform: rotate(9deg); }
        }
    </style>
</head>
<body class="font-sans text-[#e6eaf5] antialiased selection:bg-[#3D63FF]/35">

    <div class="grid min-h-screen lg:grid-cols-2 bg-[#07090e]">

        {{-- ── LEFT HALF: MINIMAL EDITORIAL SHOWCASE + TILTED PHONE MOCKUP ───── --}}
        <div id="authShowcasePanel" class="relative hidden lg:flex flex-col justify-between overflow-hidden px-12 pt-10 pb-0">
            {{-- Ambient Top Glow --}}
            @hasSection('showcase-glow')
                @yield('showcase-glow')
            @else
                <div class="showcase-glow-anim pointer-events-none absolute -top-24 left-1/2 h-[340px] w-[520px] rounded-full bg-[#3D63FF]/[0.15] blur-[120px]" aria-hidden="true"></div>
            @endif

            {{-- Quiet Top Tagline --}}
            <p class="showcase-fade-1 relative z-10 text-center text-xs tracking-[0.01em] text-white/45">
                @yield('showcase-tagline', 'Trade journaling made simple — every execution, screenshot, and edge in one place.')
            </p>

            {{-- Center Headline + Animated Concentric Radar Rings & Orbiting Dot --}}
            <div class="showcase-fade-2 relative z-10 mt-10 flex flex-col items-center text-center">
                <div class="ring-breathe-1 pointer-events-none absolute top-1/2 left-1/2 h-[230px] w-[230px] rounded-full border border-white/[0.06]" aria-hidden="true"></div>
                <div class="ring-breathe-2 pointer-events-none absolute top-1/2 left-1/2 h-[330px] w-[330px] rounded-full border border-white/[0.04]" aria-hidden="true"></div>
                <div class="ring-orbit pointer-events-none absolute top-1/2 left-1/2 h-[330px] w-[330px]" aria-hidden="true">
                    <span class="absolute -top-1 left-1/2 -translate-x-1/2 h-2 w-2 rounded-full bg-[#aac4ff] shadow-[0_0_12px_#3D63FF]"></span>
                </div>

                <h2 class="relative text-[48px] xl:text-[56px] font-medium leading-[1.03] tracking-[-0.045em] text-white">
                    @hasSection('showcase-title')
                        @yield('showcase-title')
                    @else
                        Manage<br>your edge
                    @endif
                </h2>
            </div>

            {{-- Bottom Tilted iPhone Mockup Peeking Up --}}
            <div class="relative z-10 mt-10 flex justify-center">
                @hasSection('showcase-phone')
                    @yield('showcase-phone')
                @else
                <div data-auth-phone class="phone-float -mb-14 w-[280px] xl:w-[300px] rounded-[42px] border-[5px] border-[#252c3f] bg-[#0b0d12] p-3 shadow-[0_30px_80px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.18)]">
                    {{-- Dynamic Island --}}
                    <div class="mx-auto mb-3 h-5 w-24 rounded-full bg-black"></div>

                    {{-- Phone Inner Screen --}}
                    <div class="rounded-[28px] bg-[#101420] border border-white/[0.07] p-4">
                        <div class="flex items-center justify-between text-[10px] text-white/45">
                            <span>This Month</span>
                            <span class="rounded-full bg-[#34d399]/15 px-2 py-0.5 text-[9px] font-medium text-[#34d399]">64.2% Win</span>
                        </div>
                        <p class="mt-1.5 text-[26px] font-semibold font-mono tnum tracking-tight text-white">
                            +$2,480<span class="text-sm text-white/40">.00</span>
                        </p>

                        {{-- Daily P&L Bars (Animated Grow) --}}
                        <div class="mt-4 grid grid-cols-7 items-end gap-1.5 h-20 pt-2">
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#34d399]" style="height:52%; --d:0.35s;"></div></div>
                                <span class="text-[8px] text-white/35">M</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#f87171]" style="height:30%; --d:0.42s;"></div></div>
                                <span class="text-[8px] text-white/35">T</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#34d399]" style="height:76%; --d:0.49s;"></div></div>
                                <span class="text-[8px] text-white/35">W</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#3D63FF]" style="height:64%; --d:0.56s;"></div></div>
                                <span class="text-[8px] text-white/35">T</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#34d399]" style="height:90%; --d:0.63s;"></div></div>
                                <span class="text-[8px] text-white/35">F</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#7c6aff]" style="height:44%; --d:0.70s;"></div></div>
                                <span class="text-[8px] text-white/35">S</span>
                            </div>
                            <div class="flex flex-col items-center gap-1 h-full justify-end">
                                <div class="w-full rounded-full bg-white/[0.06] h-full flex items-end overflow-hidden"><div class="bar-anim w-full rounded-full bg-[#34d399]" style="height:70%; --d:0.77s;"></div></div>
                                <span class="text-[8px] text-white/35">S</span>
                            </div>
                        </div>
                    </div>

                    {{-- Mini Account Tiles --}}
                    <div class="mt-2.5 grid grid-cols-2 gap-2 pb-4">
                        <div class="trade-row-anim rounded-2xl border border-white/[0.07] bg-white/[0.03] p-3" style="--d:0.65s;">
                            <p class="text-[9px] text-white/40">Funded</p>
                            <p class="mt-1 text-xs font-mono font-medium text-white">$102,480</p>
                        </div>
                        <div class="trade-row-anim rounded-2xl border border-white/[0.07] bg-white/[0.03] p-3" style="--d:0.75s;">
                            <p class="text-[9px] text-white/40">Profit Factor</p>
                            <p class="mt-1 text-xs font-mono font-medium text-[#34d399]">2.14</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ── RIGHT HALF: CLEAN ROUNDED LIQUID GLASS FORM SURFACE ───────────── --}}
        <div class="auth-panel-right flex min-h-screen flex-col justify-between px-6 py-7 sm:px-12 lg:rounded-l-[40px] lg:px-14 lg:py-9">
            {{-- Top Bar: Brand Left + Opposite Auth Link Right --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 group">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-br from-[#3D63FF] to-[#7c6aff] text-white shadow-sm transition-transform duration-300 group-hover:scale-105">
                        <i class="ph-bold ph-pulse text-sm"></i>
                    </span>
                    <span class="text-[16px] font-semibold tracking-[-0.02em] text-white">NeverMC</span>
                </a>

                @yield('top-action')
            </div>

            {{-- Center Form (Direct on Surface — No Nested Card!) --}}
            <div class="my-auto py-10">
                <div class="mx-auto w-full max-w-[360px]">
                    @yield('content')
                </div>
            </div>

            {{-- Quiet Footer --}}
            <div class="flex items-center justify-between text-xs text-white/35">
                <span>© {{ date('Y') }} NeverMC</span>
                <a href="{{ route('landing') }}" class="transition hover:text-white/75">Back to home</a>
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('ph-eye-slash', !show);
            icon.classList.toggle('ph-eye', show);
        }

        // Subtle Interactive Mouse Parallax on Left Showcase Panel
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const panel = document.getElementById('authShowcasePanel');
            const phone = panel?.querySelector('[data-auth-phone]');
            if (!panel || !phone) return;

            panel.addEventListener('pointermove', (e) => {
                const r = panel.getBoundingClientRect();
                const nx = (e.clientX - r.left) / r.width - 0.5;
                const ny = (e.clientY - r.top) / r.height - 0.5;
                phone.style.setProperty('--px', (nx * 14).toFixed(1) + 'px');
                phone.style.setProperty('--py', (ny * 10).toFixed(1) + 'px');
            }, { passive: true });

            panel.addEventListener('pointerleave', () => {
                phone.style.setProperty('--px', '0px');
                phone.style.setProperty('--py', '0px');
            });
        })();
    </script>
</body>
</html>
