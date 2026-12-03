<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NeverMC — Stop guessing, start building your edge</title>
    <meta name="description" content="NeverMC logs every trade, screenshot, and emotion, then shows you the setups that actually make money.">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        surface: '#0b0d12',
                        primary: '#aac4ff',
                        'primary-container': '#3D63FF',
                        accent: '#7c6aff',
                        win: '#34d399',
                        loss: '#f87171',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }
        body {
            background:
                radial-gradient(900px 460px at 50% -10%, rgba(61, 99, 255, 0.14), transparent 65%),
                radial-gradient(640px 420px at 85% 25%, rgba(124, 106, 255, 0.08), transparent 60%),
                #0b0d12;
            background-attachment: fixed;
            color: #e6eaf5;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .tnum { font-variant-numeric: tabular-nums; }
        .text-gradient {
            background: linear-gradient(180deg, #ffffff 0%, rgba(230, 234, 245, 0.65) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .grid-faint {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 56px 56px;
        }

        /* ── Clean Liquid Glass Surfaces ───────────────────────────────────── */
        @keyframes orbDrift {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(20px, 14px, 0) scale(1.05); }
        }
        .orb-drift { animation: orbDrift 18s ease-in-out infinite; will-change: transform; }

        .liquid-glass {
            --mx: 50%;
            --my: 0%;
            background:
                radial-gradient(320px circle at var(--mx) var(--my), rgba(170, 196, 255, 0.09), transparent 65%),
                linear-gradient(155deg, rgba(255, 255, 255, 0.055) 0%, rgba(17, 20, 27, 0.72) 100%);
            backdrop-filter: blur(24px) saturate(160%);
            -webkit-backdrop-filter: blur(24px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transition: border-color 0.25s ease, box-shadow 0.3s ease, transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .liquid-glass-nav {
            background: linear-gradient(180deg, rgba(22, 26, 35, 0.72) 0%, rgba(11, 13, 18, 0.78) 100%);
            backdrop-filter: blur(26px) saturate(175%);
            -webkit-backdrop-filter: blur(26px) saturate(175%);
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
        }

        .liquid-pill-btn {
            --pull-x: 0px;
            --pull-y: 0px;
            --pull-scale: 1;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transform: translate3d(var(--pull-x), var(--pull-y), 0) scale(var(--pull-scale));
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s ease, border-color 0.2s ease;
        }
        .liquid-pill-btn:hover { background: rgba(255, 255, 255, 0.10); border-color: rgba(255, 255, 255, 0.22); }
        .liquid-pill-btn:active { --pull-scale: 0.97; }

        .liquid-btn-primary {
            --pull-x: 0px;
            --pull-y: 0px;
            --pull-scale: 1;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(61, 99, 255, 0.94), rgba(124, 106, 255, 0.90));
            border: 1px solid rgba(170, 196, 255, 0.36);
            box-shadow: 0 6px 24px rgba(61, 99, 255, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transform: translate3d(var(--pull-x), var(--pull-y), 0) scale(var(--pull-scale));
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }
        .liquid-btn-primary::after {
            content: '';
            position: absolute;
            top: 0; left: -120%; width: 55%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.24), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .liquid-btn-primary:hover { box-shadow: 0 10px 30px rgba(61, 99, 255, 0.44), inset 0 1px 0 rgba(255, 255, 255, 0.38); }
        .liquid-btn-primary:hover::after { left: 145%; }
        .liquid-btn-primary:active { --pull-scale: 0.97; }

        /* Clean Scroll Reveal */
        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* SVG line draw */
        .draw-line {
            stroke-dasharray: 900;
            stroke-dashoffset: 900;
            transition: stroke-dashoffset 1.2s cubic-bezier(0.22, 1, 0.36, 1) 0.15s;
        }
        .is-visible .draw-line { stroke-dashoffset: 0; }

        @media (prefers-reduced-motion: reduce) {
            .orb-drift { animation: none !important; }
            [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
            .draw-line { stroke-dashoffset: 0 !important; transition: none !important; }
            .liquid-glass, .liquid-pill-btn, .liquid-btn-primary { transition: none !important; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="font-sans text-[#e6eaf5] antialiased selection:bg-[#3D63FF]/30 overflow-x-hidden">

    {{-- Subtle Ambient Glow --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <div class="orb-drift absolute -top-32 left-1/2 -translate-x-1/2 w-[38rem] h-[24rem] rounded-full bg-[#3D63FF]/[0.11] blur-[120px]"></div>
    </div>

    {{-- ── FLOATING PILL NAVIGATION ─────────────────────────────────────────── --}}
    <header class="fixed top-4 inset-x-0 z-50 px-4 sm:px-6 pointer-events-none">
        <nav class="pointer-events-auto mx-auto flex h-12 sm:h-13 max-w-5xl items-center justify-between rounded-full liquid-glass-nav px-2.5 sm:px-3.5">
            <a href="/" class="flex items-center gap-2 pl-1">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-[#3D63FF] to-[#7c6aff] text-white shadow-sm">
                    <i class="ph-bold ph-pulse text-sm"></i>
                </span>
                <span class="text-sm font-semibold tracking-tight text-white">NeverMC</span>
            </a>

            <div class="hidden items-center gap-1 text-[13px] font-medium text-white/60 md:flex">
                <a href="#preview" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/[0.06] hover:text-white">Dashboard</a>
                <a href="#features" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/[0.06] hover:text-white">Features</a>
                <a href="#accounts" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/[0.06] hover:text-white">Accounts</a>
                <a href="#traders" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/[0.06] hover:text-white">Traders</a>
            </div>

            <div class="flex items-center gap-1.5">
                <a href="{{ route('login') }}" class="hidden rounded-full px-3.5 py-1.5 text-[13px] font-medium text-white/70 transition hover:text-white sm:inline-flex">
                    Sign in
                </a>
                <a href="{{ route('register') }}"
                   class="liquid-btn-primary inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[13px] font-medium text-white">
                    <span>Get started</span>
                    <i class="ph-bold ph-arrow-right text-[11px]"></i>
                </a>
                <button type="button" onclick="toggleLandingMenu()" aria-label="Toggle menu"
                        class="md:hidden grid h-8 w-8 place-items-center rounded-full text-white/75 hover:bg-white/[0.08] hover:text-white">
                    <i class="ph-bold ph-list text-base"></i>
                </button>
            </div>
        </nav>

        {{-- Mobile Menu Sheet --}}
        <div id="landingMobileMenu" class="hidden md:hidden pointer-events-auto mx-auto mt-2 max-w-5xl rounded-2xl liquid-glass p-3">
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="#preview" onclick="toggleLandingMenu(false)" class="rounded-xl px-3.5 py-2 text-white/75 hover:bg-white/[0.06] hover:text-white">Dashboard</a>
                <a href="#features" onclick="toggleLandingMenu(false)" class="rounded-xl px-3.5 py-2 text-white/75 hover:bg-white/[0.06] hover:text-white">Features</a>
                <a href="#accounts" onclick="toggleLandingMenu(false)" class="rounded-xl px-3.5 py-2 text-white/75 hover:bg-white/[0.06] hover:text-white">Accounts</a>
                <a href="#traders" onclick="toggleLandingMenu(false)" class="rounded-xl px-3.5 py-2 text-white/75 hover:bg-white/[0.06] hover:text-white">Traders</a>
                <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-[#aac4ff] hover:bg-white/[0.06]">Sign in</a>
            </div>
        </div>
    </header>

    {{-- ── HERO ─────────────────────────────────────────────────────────────── --}}
    <section class="relative pt-32 sm:pt-40 pb-14 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 grid-faint opacity-50 [mask-image:radial-gradient(ellipse_at_top,black,transparent_65%)]"></div>

        <div class="relative mx-auto max-w-3xl px-5 text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/[0.1] bg-white/[0.04] px-3.5 py-1 text-xs font-medium text-[#aac4ff] backdrop-blur-md">
                <span class="h-1.5 w-1.5 rounded-full bg-[#34d399]"></span>
                <span>Trade Journal &amp; Execution Analytics</span>
            </div>

            <h1 class="mt-6 text-[40px] sm:text-[64px] lg:text-[72px] font-semibold leading-[1.04] tracking-[-0.04em] text-gradient">
                Stop margin-call,<br>start trading with proof.
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-[16px] sm:text-[18px] leading-relaxed text-white/55">
                NeverMC logs every trade, chart screenshot, and emotion — then shows you the setups that actually make money.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('register') }}"
                   class="liquid-btn-primary inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-medium text-white">
                    <span>Get started free</span>
                    <i class="ph-bold ph-arrow-right text-xs"></i>
                </a>
                <a href="#features"
                   class="liquid-pill-btn inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-medium text-white/80">
                    <span>See how it works</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ── HERO PRODUCT SHOWCASE (Single Unified Liquid Glass Window) ──────── --}}
    <section id="preview" class="relative px-4 sm:px-6 pb-20 sm:pb-28">
        <div data-reveal class="is-visible mx-auto max-w-5xl">
            <div class="liquid-glass overflow-hidden rounded-3xl">
                {{-- Window Topbar --}}
                <div class="flex items-center justify-between border-b border-white/[0.07] px-5 sm:px-7 py-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#3D63FF]"></span>
                        <span class="text-xs sm:text-sm font-medium text-white/80">Dashboard Overview</span>
                    </div>
                    <span class="rounded-full border border-white/[0.08] bg-white/[0.03] px-3 py-0.5 text-[11px] text-white/45">All accounts · 30d</span>
                </div>

                {{-- Hairline KPI Strip (Zero Nested Cards!) --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/[0.06] border-b border-white/[0.06]">
                    <div class="p-5 sm:p-6">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-white/40">Net P&amp;L</p>
                        <p class="mt-1.5 text-xl sm:text-2xl font-semibold tnum font-mono text-[#34d399]">+$2,480.00</p>
                        <p class="mt-1 text-[11px] text-white/30">after $42.00 fees</p>
                    </div>
                    <div class="p-5 sm:p-6">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-white/40">Win Rate</p>
                        <p class="mt-1.5 text-xl sm:text-2xl font-semibold tnum font-mono text-white">64.2%</p>
                        <p class="mt-1 text-[11px] text-white/30">18W / 10L of 28</p>
                    </div>
                    <div class="p-5 sm:p-6">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-white/40">Profit Factor</p>
                        <p class="mt-1.5 text-xl sm:text-2xl font-semibold tnum font-mono text-white">2.14</p>
                        <p class="mt-1 text-[11px] text-white/30">avg win +$245.00</p>
                    </div>
                    <div class="p-5 sm:p-6">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-white/40">Max Drawdown</p>
                        <p class="mt-1.5 text-xl sm:text-2xl font-semibold tnum font-mono text-[#f87171]">-$185.00</p>
                        <p class="mt-1 text-[11px] text-white/30">worst -$142.00</p>
                    </div>
                </div>

                {{-- Equity Curve + By Instrument (Hairline Split) --}}
                <div class="grid lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-white/[0.06]">
                    <div class="lg:col-span-2 p-5 sm:p-7">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="text-xs font-medium uppercase tracking-[0.12em] text-white/45">Equity Curve</span>
                            <span class="text-xs font-mono text-[#34d399]">+24.8%</span>
                        </div>
                        <svg viewBox="0 0 600 155" class="h-36 sm:h-44 w-full overflow-visible" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="cleanEq" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#34d399" stop-opacity="0.24" />
                                    <stop offset="100%" stop-color="#34d399" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <line x1="0" y1="50" x2="600" y2="50" stroke="rgba(255,255,255,.04)" />
                            <line x1="0" y1="105" x2="600" y2="105" stroke="rgba(255,255,255,.04)" />
                            <path d="M0,140 C110,132 180,104 260,110 C340,116 400,62 480,68 C535,72 570,32 600,18 L600,155 L0,155 Z" fill="url(#cleanEq)" />
                            <path class="draw-line" d="M0,140 C110,132 180,104 260,110 C340,116 400,62 480,68 C535,72 570,32 600,18" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="p-5 sm:p-7 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-[0.12em] text-white/45">By Instrument</span>
                            <div class="mt-5 space-y-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 text-xs font-mono text-white/65">NQ</span>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/[0.07]"><div class="h-full rounded-full bg-[#34d399]" style="width:82%"></div></div>
                                    <span class="text-xs font-mono text-[#34d399]">+$1,640</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-9 text-xs font-mono text-white/65">XAU</span>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/[0.07]"><div class="h-full rounded-full bg-[#34d399]" style="width:54%"></div></div>
                                    <span class="text-xs font-mono text-[#34d399]">+$980</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-9 text-xs font-mono text-white/65">EUR</span>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/[0.07]"><div class="h-full rounded-full bg-[#f87171]" style="width:22%"></div></div>
                                    <span class="text-xs font-mono text-[#f87171]">-$140</span>
                                </div>
                            </div>
                        </div>
                        <p class="mt-6 text-[11px] text-white/30">Live preview with sample data</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FEATURES (Single Unified 2x2 Hairline Liquid Glass Grid) ─────────── --}}
    <section id="features" class="mx-auto max-w-5xl px-4 sm:px-6 py-16 sm:py-24">
        <div data-reveal class="mx-auto max-w-xl text-center mb-12 sm:mb-14">
            <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-white">Everything you need to find your edge</h2>
            <p class="mt-3 text-base text-white/50">Log the trade, study the chart, and let clean data guide every decision.</p>
        </div>

        <div data-reveal class="liquid-glass overflow-hidden rounded-3xl grid md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-white/[0.06]">
            {{-- Cell 1 --}}
            <div class="p-7 sm:p-9 border-b border-white/[0.06]">
                <div class="flex items-center gap-2 text-[#34d399]">
                    <i class="ph ph-camera text-lg"></i>
                    <span class="text-[11px] font-medium uppercase tracking-[0.14em] text-white/45">Trade Log</span>
                </div>
                <h3 class="mt-3 text-xl font-medium text-white">Log every trade with proof</h3>
                <p class="mt-2 text-sm leading-relaxed text-white/50">
                    Attach before and after screenshots to each trade so your review is grounded in what the chart actually did.
                </p>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="flex aspect-[16/9] items-center justify-center rounded-xl border border-white/[0.06] bg-white/[0.02] text-white/30">
                        <span class="text-[10px] uppercase tracking-widest">Before</span>
                    </div>
                    <div class="flex aspect-[16/9] items-center justify-center rounded-xl border border-[#34d399]/20 bg-[#34d399]/[0.06] text-[#34d399]">
                        <span class="text-[10px] uppercase tracking-widest">After</span>
                    </div>
                </div>
            </div>

            {{-- Cell 2 --}}
            <div class="p-7 sm:p-9 border-b border-white/[0.06]">
                <div class="flex items-center gap-2 text-[#aac4ff]">
                    <i class="ph ph-calendar-dots text-lg"></i>
                    <span class="text-[11px] font-medium uppercase tracking-[0.14em] text-white/45">Calendar</span>
                </div>
                <h3 class="mt-3 text-xl font-medium text-white">Spot your winning days</h3>
                <p class="mt-2 text-sm leading-relaxed text-white/50">
                    An interactive monthly calendar reveals which days and sessions you trade best — and when to step back.
                </p>
                <div id="heatmap" class="mt-5 grid grid-cols-10 gap-1.5"></div>
            </div>

            {{-- Cell 3 --}}
            <div class="p-7 sm:p-9">
                <div class="flex items-center gap-2 text-[#aac4ff]">
                    <i class="ph ph-notebook text-lg"></i>
                    <span class="text-[11px] font-medium uppercase tracking-[0.14em] text-white/45">Journal</span>
                </div>
                <h3 class="mt-3 text-xl font-medium text-white">Capture the mindset</h3>
                <p class="mt-2 text-sm leading-relaxed text-white/50">
                    Track your emotional state, what went well, mistakes, and key lessons after every session.
                </p>
            </div>

            {{-- Cell 4 --}}
            <div class="p-7 sm:p-9">
                <div class="flex items-center gap-2 text-[#34d399]">
                    <i class="ph ph-file-csv text-lg"></i>
                    <span class="text-[11px] font-medium uppercase tracking-[0.14em] text-white/45">CSV Import</span>
                </div>
                <h3 class="mt-3 text-xl font-medium text-white">Bring your full history</h3>
                <p class="mt-2 text-sm leading-relaxed text-white/50">
                    Upload a CSV export from your broker and NeverMC maps your trades automatically from day one.
                </p>
            </div>
        </div>
    </section>

    {{-- ── MULTI-ACCOUNT & WORKFLOW ─────────────────────────────────────────── --}}
    <section id="accounts" class="mx-auto max-w-5xl px-4 sm:px-6 py-16 sm:py-24">
        <div data-reveal class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="text-[11px] font-medium uppercase tracking-[0.15em] text-[#aac4ff]">Multi-account</span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-semibold tracking-tight text-white">Manage every account in one view</h2>
                <p class="mt-4 text-base leading-relaxed text-white/55">
                    Funded, challenge, or personal — track them side by side with live balance, net P&amp;L, and status at a glance.
                </p>
                <ul class="mt-6 space-y-2.5 text-sm text-white/65">
                    <li class="flex items-center gap-2.5"><i class="ph-bold ph-check text-[#34d399]"></i> Combined balance across all accounts</li>
                    <li class="flex items-center gap-2.5"><i class="ph-bold ph-check text-[#34d399]"></i> Per-account net P&amp;L, color coded</li>
                    <li class="flex items-center gap-2.5"><i class="ph-bold ph-check text-[#34d399]"></i> Funded and challenge tracking</li>
                </ul>
            </div>

            <div class="liquid-glass overflow-hidden rounded-3xl p-2">
                <img src="/images/nevermc-accounts.png" alt="NeverMC accounts dashboard" class="w-full rounded-2xl" loading="lazy">
            </div>
        </div>

        {{-- Quiet 3-step row (Hairline top divider, no extra card clutter) --}}
        <div data-reveal class="mt-20 grid gap-8 border-t border-white/[0.07] pt-12 md:grid-cols-3">
            <div>
                <span class="text-xs font-mono text-[#aac4ff]">01</span>
                <h3 class="mt-2 text-base font-semibold text-white">Log the trade</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-white/50">Entry, exit, size, screenshots, and thesis in under two minutes.</p>
            </div>
            <div>
                <span class="text-xs font-mono text-[#34d399]">02</span>
                <h3 class="mt-2 text-base font-semibold text-white">Review the data</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-white/50">Spot the setups, sessions, and emotions that actually move the needle.</p>
            </div>
            <div>
                <span class="text-xs font-mono text-[#7c6aff]">03</span>
                <h3 class="mt-2 text-base font-semibold text-white">Refine the edge</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-white/50">Cut what leaks capital, size up what works, and compound consistency.</p>
            </div>
        </div>
    </section>

    {{-- ── TESTIMONIALS (Minimal Editorial Quotes) ──────────────────────────── --}}
    <section id="traders" class="mx-auto max-w-5xl px-4 sm:px-6 py-16 sm:py-24">
        <div data-reveal class="liquid-glass rounded-3xl grid md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-white/[0.06]">
            <figure class="p-7 sm:p-10">
                <div class="flex gap-1 text-[#34d399] text-sm"><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i></div>
                <blockquote class="mt-4 text-base sm:text-lg leading-relaxed text-white/85">
                    "The screenshot log changed how I review. I stopped trusting my memory and started trusting the chart, and my win rate followed."
                </blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-[#3D63FF]/20 text-xs font-semibold text-[#aac4ff]">JA</span>
                    <div><p class="text-sm font-medium text-white">Jafar Arif Hidayat</p><p class="text-xs text-white/40">Futures day trader</p></div>
                </figcaption>
            </figure>

            <figure class="p-7 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="flex gap-1 text-[#34d399] text-sm"><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i><i class="ph-fill ph-star"></i></div>
                    <blockquote class="mt-4 text-base sm:text-lg leading-relaxed text-white/85">
                        "Tracking my funded and challenge accounts in one place finally gave me a real picture of my performance."
                    </blockquote>
                </div>
                <figcaption class="mt-6 flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-[#34d399]/20 text-xs font-semibold text-[#34d399]">DS</span>
                    <div><p class="text-sm font-medium text-white">David Setyo Hardono</p><p class="text-xs text-white/40">Prop firm trader</p></div>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- ── FINAL CTA ────────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-5xl px-4 sm:px-6 pb-20 sm:pb-24">
        <div data-reveal class="liquid-glass relative overflow-hidden rounded-3xl px-6 py-14 sm:py-16 text-center">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(61,99,255,0.18),transparent_65%)]"></div>
            <div class="relative">
                <h2 class="mx-auto max-w-lg text-3xl sm:text-4xl font-semibold tracking-tight text-white">Start building your edge today</h2>
                <p class="mx-auto mt-3 max-w-md text-sm sm:text-base text-white/55">Your next hundred trades deserve a real record. Set up your journal in under a minute.</p>
                <div class="mt-7">
                    <a href="{{ route('register') }}"
                       class="liquid-btn-primary inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-medium text-white">
                        <span>Get started free</span>
                        <i class="ph-bold ph-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FOOTER ───────────────────────────────────────────────────────────── --}}
    <footer class="border-t border-white/[0.06]">
        <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-4 px-6 py-8 sm:flex-row">
            <a href="/" class="flex items-center gap-2 text-sm font-semibold text-white">
                <span class="grid h-6 w-6 place-items-center rounded-full bg-gradient-to-br from-[#3D63FF] to-[#7c6aff] text-white"><i class="ph-bold ph-pulse text-xs"></i></span>
                <span>NeverMC</span>
            </a>
            <div class="flex items-center gap-6 text-xs text-white/50">
                <a href="#preview" class="transition hover:text-white">Dashboard</a>
                <a href="#features" class="transition hover:text-white">Features</a>
                <a href="#accounts" class="transition hover:text-white">Accounts</a>
                <a href="{{ route('login') }}" class="transition hover:text-white">Sign in</a>
            </div>
            <p class="text-xs text-white/30">Built for traders who keep receipts.</p>
        </div>
    </footer>

    <script>
        function toggleLandingMenu(force) {
            const menu = document.getElementById('landingMobileMenu');
            if (!menu) return;
            if (typeof force === 'boolean') menu.classList.toggle('hidden', !force);
            else menu.classList.toggle('hidden');
        }

        // Scroll reveal
        (function () {
            const items = document.querySelectorAll('[data-reveal]');
            if (!('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
            items.forEach(el => io.observe(el));
        })();

        // Specular pointer tracking
        document.addEventListener('pointermove', (e) => {
            const card = e.target.closest('.liquid-glass');
            if (!card) return;
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--mx', x.toFixed(1) + '%');
            card.style.setProperty('--my', y.toFixed(1) + '%');
        }, { passive: true });

        // Gel-pull physics on pill buttons
        (function () {
            let activeEl = null, startX = 0, startY = 0;
            document.addEventListener('pointerdown', (e) => {
                const el = e.target.closest('.liquid-btn-primary, .liquid-pill-btn');
                if (!el) return;
                activeEl = el; startX = e.clientX; startY = e.clientY;
            });
            document.addEventListener('pointermove', (e) => {
                if (!activeEl) return;
                const dx = Math.max(-4, Math.min(4, (e.clientX - startX) * 0.16));
                const dy = Math.max(-3, Math.min(3, (e.clientY - startY) * 0.16));
                activeEl.style.setProperty('--pull-x', dx.toFixed(2) + 'px');
                activeEl.style.setProperty('--pull-y', dy.toFixed(2) + 'px');
            }, { passive: true });
            const release = () => {
                if (!activeEl) return;
                activeEl.style.setProperty('--pull-x', '0px');
                activeEl.style.setProperty('--pull-y', '0px');
                activeEl = null;
            };
            document.addEventListener('pointerup', release);
            document.addEventListener('pointercancel', release);
        })();

        // Minimal calendar heatmap
        (function () {
            var wrap = document.getElementById('heatmap');
            if (!wrap) return;
            var levels = ['bg-white/[0.04]', 'bg-[#34d399]/20', 'bg-[#34d399]/45', 'bg-[#34d399]/75', 'bg-[#f87171]/45'];
            var html = '';
            for (var i = 0; i < 30; i++) {
                var r = Math.random();
                var cls = r < 0.42 ? levels[0] : r < 0.60 ? levels[1] : r < 0.78 ? levels[2] : r < 0.90 ? levels[3] : levels[4];
                html += '<span class="aspect-square rounded-[4px] ' + cls + '"></span>';
            }
            wrap.innerHTML = html;
        })();
    </script>
</body>
</html>
