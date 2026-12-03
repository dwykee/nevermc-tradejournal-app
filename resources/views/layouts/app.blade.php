<!DOCTYPE html>
<html lang="en" class="dark">
    <style>
        select option {
            background-color: #1a1a1a;
            color: #ffffff;
        }
        select option:checked {
            background-color: #2563eb; /* blue-600 */
            color: #ffffff;
        }
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NeverMC') — NeverMC</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        background: '#0b0d12',

                        surface: '#0b0d12',
                        'surface-dim': '#0b0d12',

                        'surface-container-lowest': '#06070a',
                        'surface-container-low': '#11141b',
                        'surface-container': '#161a23',
                        'surface-container-high': '#1d2330',
                        'surface-container-highest': '#252c3c',

                        'surface-bright': '#2f3850',
                        'surface-variant': '#2a3142',

                        outline: '#7c8aa8',
                        'outline-variant': '#3a4257',

                        'on-surface': '#e6eaf5',
                        'on-surface-variant': '#b8c2d9',

                        'inverse-surface': '#e6eaf5',
                        'inverse-on-surface': '#2a3142',

                        primary: '#aac4ff',
                        'primary-container': '#3D63FF',

                        'on-primary': '#00205c',
                        'on-primary-container': '#EAF0FF',
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        * { box-sizing: border-box; }
        body {
            background:
                radial-gradient(900px 500px at 12% -5%, rgba(61, 99, 255, 0.14), transparent 60%),
                radial-gradient(700px 450px at 88% 8%, rgba(124, 106, 255, 0.11), transparent 58%),
                radial-gradient(600px 420px at 50% 100%, rgba(170, 196, 255, 0.06), transparent 65%),
                #0b0d12;
            background-attachment: fixed;
            color: #e6eaf5;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: -0.025em;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 9999px; }

        /* ── Liquid Glass Surfaces & iOS-style Animations ────────────────────── */
        @keyframes liquidFloatA {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(28px, 18px, 0) scale(1.06); }
        }
        @keyframes liquidFloatB {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(-24px, 22px, 0) scale(1.08); }
        }
        @keyframes liquidEnter {
            0% {
                opacity: 0;
                transform: translate3d(0, 10px, 0) scale(0.985);
                filter: blur(5px);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                filter: blur(0);
            }
        }
        @keyframes glass-in {
            from {
                opacity: 0;
                filter: blur(3px);
                transform: translateY(4px);
            }
        }
        @keyframes glass-draw {
            from { stroke-dashoffset: 25; }
        }
        @keyframes glass-spin {
            to { transform: rotate(1turn); }
        }
        @keyframes liquidSheetUp {
            0% {
                opacity: 0;
                transform: translate3d(0, 28px, 0) scale(0.97);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .liquid-orb-a {
            animation: liquidFloatA 16s ease-in-out infinite;
            will-change: transform;
        }
        .liquid-orb-b {
            animation: liquidFloatB 20s ease-in-out infinite;
            will-change: transform;
        }

        .liquid-enter {
            animation: liquidEnter 0.48s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }
        [data-glass-in] {
            animation: glass-in 0.38s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }
        [data-glass-draw] {
            stroke-dasharray: 25;
            animation: glass-draw 0.42s cubic-bezier(0.65, 0, 0.35, 1) 0.12s both;
        }
        [data-glass-spin] {
            animation: glass-spin 0.8s linear infinite;
        }
        .liquid-sheet-enter {
            animation: liquidSheetUp 0.38s cubic-bezier(0.34, 1.4, 0.64, 1) both;
        }

        /* Travelling Glass Lens (GlassTabs / BottomNav) */
        [data-glass-tabs] {
            position: relative;
        }
        .glass-lens-indicator {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 0;
            border-radius: 0.75rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.14) 0%, rgba(170, 196, 255, 0.08) 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow:
                0 4px 16px rgba(0, 0, 0, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            pointer-events: none;
            transition:
                transform 0.38s cubic-bezier(0.34, 1.45, 0.64, 1),
                width 0.38s cubic-bezier(0.34, 1.45, 0.64, 1);
            z-index: 0;
        }

        .liquid-glass {
            --mx: 50%;
            --my: 0%;
            background:
                radial-gradient(280px circle at var(--mx) var(--my), rgba(170, 196, 255, 0.13), transparent 65%),
                linear-gradient(145deg, rgba(255, 255, 255, 0.075) 0%, rgba(22, 26, 35, 0.54) 55%, rgba(17, 20, 27, 0.74) 100%);
            backdrop-filter: blur(22px) saturate(165%);
            -webkit-backdrop-filter: blur(22px) saturate(165%);
            border: 1px solid rgba(255, 255, 255, 0.11);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.18),
                inset 0 -1px 0 rgba(255, 255, 255, 0.04);
            transition:
                transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1),
                border-color 0.25s ease,
                box-shadow 0.3s ease;
        }

        .liquid-glass-subtle {
            --mx: 50%;
            --my: 0%;
            background:
                radial-gradient(240px circle at var(--mx) var(--my), rgba(170, 196, 255, 0.09), transparent 65%),
                linear-gradient(155deg, rgba(255, 255, 255, 0.055) 0%, rgba(22, 26, 35, 0.42) 100%);
            backdrop-filter: blur(16px) saturate(150%);
            -webkit-backdrop-filter: blur(16px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow:
                0 4px 24px rgba(0, 0, 0, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transition:
                transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1),
                border-color 0.25s ease,
                box-shadow 0.3s ease;
        }

        .liquid-glass-chrome {
            background: linear-gradient(180deg, rgba(17, 20, 27, 0.76) 0%, rgba(11, 13, 18, 0.84) 100%);
            backdrop-filter: blur(26px) saturate(175%);
            -webkit-backdrop-filter: blur(26px) saturate(175%);
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .liquid-pill {
            --pull-x: 0px;
            --pull-y: 0px;
            --pull-scale: 1;
            background: rgba(255, 255, 255, 0.055);
            backdrop-filter: blur(12px) saturate(150%);
            -webkit-backdrop-filter: blur(12px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transform: translate3d(var(--pull-x), var(--pull-y), 0) scale(var(--pull-scale));
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s ease, border-color 0.2s ease;
        }
        .liquid-pill:active { --pull-scale: 0.96; }

        .liquid-btn-primary {
            --pull-x: 0px;
            --pull-y: 0px;
            --pull-scale: 1;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(61, 99, 255, 0.92), rgba(124, 106, 255, 0.88));
            border: 1px solid rgba(170, 196, 255, 0.38);
            box-shadow:
                0 4px 18px rgba(61, 99, 255, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.32);
            transform: translate3d(var(--pull-x), var(--pull-y), 0) scale(var(--pull-scale));
            transition:
                transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.25s ease,
                background 0.25s ease;
        }
        .liquid-btn-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .liquid-btn-primary:hover {
            --pull-scale: 1.02;
            background: linear-gradient(135deg, rgba(77, 114, 255, 0.98), rgba(138, 122, 255, 0.95));
            box-shadow:
                0 8px 26px rgba(61, 99, 255, 0.46),
                inset 0 1px 0 rgba(255, 255, 255, 0.42);
        }
        .liquid-btn-primary:hover::after {
            left: 140%;
        }
        .liquid-btn-primary:active {
            --pull-scale: 0.96;
        }

        /* Sidebar active state */
        .nav-link {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s ease, color 0.2s ease;
        }
        .nav-link:active { transform: scale(0.97); }
        .nav-link.active {
            background: linear-gradient(135deg, rgba(124, 106, 255, 0.18), rgba(61, 99, 255, 0.12));
            color: #aac4ff;
            border: 1px solid rgba(170, 196, 255, 0.18);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
        }
        .nav-link.active svg { color: #aac4ff; }
        .nav-link:hover:not(.active) { background: rgba(255,255,255,0.05); }

        /* Stat card hover & tactile press */
        .stat-card {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(170, 196, 255, 0.24);
            box-shadow:
                0 12px 36px rgba(0, 0, 0, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .stat-card:active {
            transform: scale(0.98);
        }

        @media (max-width: 1024px), (hover: none) {
            body { background-attachment: scroll; }
            .liquid-orb-a, .liquid-orb-b { animation: none !important; }
            .liquid-glass, .liquid-glass-subtle {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                background: linear-gradient(155deg, rgba(26, 32, 48, 0.88) 0%, rgba(15, 19, 30, 0.94) 100%) !important;
            }
            .liquid-glass-chrome {
                backdrop-filter: blur(12px) saturate(150%) !important;
                -webkit-backdrop-filter: blur(12px) saturate(150%) !important;
            }
            .liquid-pill {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                background: rgba(24, 30, 44, 0.85) !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .liquid-orb-a, .liquid-orb-b, .liquid-enter, .liquid-sheet-enter { animation: none !important; }
            .liquid-glass, .liquid-glass-subtle, .liquid-btn-primary, .stat-card, .nav-link { transition: none !important; }
        }

        /* Table row hover */
        .trade-row:hover { background: rgba(255,255,255,0.035); }

        /* Input focus */
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: rgba(170, 196, 255, 0.45) !important;
            box-shadow: 0 0 0 3px rgba(61, 99, 255, 0.16);
        }

        /* Flash messages */
        .flash-success { background: rgba(52,211,153,0.12); border-color: rgba(52,211,153,0.28); color: #34d399; backdrop-filter: blur(14px); }
        .flash-error   { background: rgba(248,113,113,0.12); border-color: rgba(248,113,113,0.28); color: #f87171; backdrop-filter: blur(14px); }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex bg-surface">

    {{-- ── Ambient Liquid Light (Zero-cost radial gradient on mobile & desktop) ── --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true"
         style="background: radial-gradient(480px circle at 10% 8%, rgba(61,99,255,0.13), transparent 65%), radial-gradient(440px circle at 92% 30%, rgba(124,106,255,0.10), transparent 65%);">
    </div>

    {{-- ── Mobile Drawer Backdrop ───────────────────────────────────────────── --}}
    <div id="mobileSidebarBackdrop"
         onclick="toggleMobileSidebar(false)"
         class="fixed inset-0 bg-black/60 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    {{-- ── Sidebar ──────────────────────────────────────────────────────────── --}}
    <aside id="mobileSidebar"
           class="w-64 flex-shrink-0 flex flex-col border-r border-white/[0.08] liquid-glass-chrome fixed inset-y-0 left-0 z-40 -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">

        {{-- Logo --}}
        <div class="h-16 flex items-center justify-between px-5 border-b border-white/[0.07]">
            <span class="text-lg font-semibold tracking-tight">
                <span class="text-accent">Never</span><span class="text-white">MC</span>
            </span>
            <button type="button" onclick="toggleMobileSidebar(false)"
                    class="lg:hidden p-1.5 rounded-lg text-white/50 hover:text-white hover:bg-white/[0.06]"
                    aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

            @php $seg = request()->segment(1); @endphp

            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-white/70 transition-colors {{ $seg === 'dashboard' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M4 6h16M4 10h16M4 14h16M4 18h7"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('trades.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-white/70 transition-colors {{ $seg === 'trades' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 3h18M3 9h18M3 15h11M3 21h7"/>
                </svg>
                Trades
            </a>

            <a href="{{ route('journal.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-white/70 transition-colors {{ $seg === 'journal' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.966 8.966 0 00-6 2.292m0-14.25v14.25"/>
                </svg>
                Journal
            </a>

            <a href="{{ route('accounts.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-white/70 transition-colors {{ $seg === 'accounts' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                </svg>
                Accounts
            </a>

            <div class="pt-3 pb-1 px-3">
                <span class="text-[10px] uppercase tracking-widest text-white/25 font-medium">Import</span>
            </div>

            <a href="{{ route('trades.import') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-white/70 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                </svg>
                Import CSV
            </a>
        </nav>

        {{-- User footer --}}
        <div class="px-3 py-3 border-t border-white/[0.07]">
            <div class="flex items-center gap-3 px-3 py-2 rounded-lg">
                <div class="w-7 h-7 rounded-full bg-accent/20 flex items-center justify-center text-xs font-medium text-accent flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white/90 truncate font-medium">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-white/35 truncate">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-white/30 hover:text-white/70 transition-colors" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Main content ──────────────────────────────────────────────────────── --}}
    <main class="flex-1 lg:ml-64 min-w-0 min-h-screen flex flex-col">

        {{-- Top bar --}}
        <header class="h-14 sm:h-16 flex items-center gap-3 px-4 sm:px-6 lg:px-8 border-b border-white/[0.08] liquid-glass-chrome sticky top-0 z-20">
            <button type="button" onclick="toggleMobileSidebar(true)"
                    class="lg:hidden p-2 -ml-1 rounded-lg text-white/70 hover:text-white hover:bg-white/[0.06] transition-colors"
                    aria-label="Open menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex-1 min-w-0">
                <h1 class="text-base font-medium text-white/90 truncate">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @yield('header-actions')
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 px-4 py-3 rounded-lg border flash-success text-sm">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error') || $errors->any())
        <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 px-4 py-3 rounded-lg border flash-error text-sm">
            {{ session('error') ?? $errors->first() }}
        </div>
        @endif

        {{-- Page content --}}
        <div class="flex-1 px-4 sm:px-6 xl:px-8 py-4 sm:py-6 pb-24 lg:pb-6 overflow-x-hidden relative z-10">
            <div class="max-w-[1500px] mx-auto liquid-enter">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- ── Mobile Bottom Navigation ─────────────────────────────────────────── --}}
    <nav class="lg:hidden fixed bottom-3 inset-x-3 z-30 rounded-2xl liquid-glass border border-white/[0.12] pb-[env(safe-area-inset-bottom)]">
        <div data-glass-tabs class="grid grid-cols-4 h-14 px-1">
            <div class="glass-lens-indicator" aria-hidden="true"></div>
            <a href="{{ route('dashboard') }}" data-glass-tab {{ $seg === 'dashboard' ? 'data-active=true' : '' }}
               class="relative z-10 flex flex-col items-center justify-center gap-0.5 rounded-xl text-[11px] font-medium transition-colors {{ $seg === 'dashboard' ? 'text-[#aac4ff]' : 'text-white/50 hover:text-white/80' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 10h16M4 14h16M4 18h7"/>
                </svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('trades.index') }}" data-glass-tab {{ $seg === 'trades' ? 'data-active=true' : '' }}
               class="relative z-10 flex flex-col items-center justify-center gap-0.5 rounded-xl text-[11px] font-medium transition-colors {{ $seg === 'trades' ? 'text-[#aac4ff]' : 'text-white/50 hover:text-white/80' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h18M3 9h18M3 15h11M3 21h7"/>
                </svg>
                <span>Trades</span>
            </a>
            <a href="{{ route('journal.index') }}" data-glass-tab {{ $seg === 'journal' ? 'data-active=true' : '' }}
               class="relative z-10 flex flex-col items-center justify-center gap-0.5 rounded-xl text-[11px] font-medium transition-colors {{ $seg === 'journal' ? 'text-[#aac4ff]' : 'text-white/50 hover:text-white/80' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.966 8.966 0 00-6 2.292m0-14.25v14.25"/>
                </svg>
                <span>Journal</span>
            </a>
            <a href="{{ route('accounts.index') }}" data-glass-tab {{ $seg === 'accounts' ? 'data-active=true' : '' }}
               class="relative z-10 flex flex-col items-center justify-center gap-0.5 rounded-xl text-[11px] font-medium transition-colors {{ $seg === 'accounts' ? 'text-[#aac4ff]' : 'text-white/50 hover:text-white/80' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                </svg>
                <span>Accounts</span>
            </a>
        </div>
    </nav>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('mobileSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
            }
        }

        // Desktop-only specular light tracking + gel-pull (Zero touch/scroll overhead on iPhone)
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            document.addEventListener('pointermove', (e) => {
                if (e.pointerType !== 'mouse') return;
                const card = e.target.closest('.liquid-glass, .liquid-glass-subtle');
                if (!card) return;
                const rect = card.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                card.style.setProperty('--mx', x.toFixed(1) + '%');
                card.style.setProperty('--my', y.toFixed(1) + '%');
            }, { passive: true });

            (function initGlassPull() {
                let activeEl = null, startX = 0, startY = 0;
                document.addEventListener('pointerdown', (e) => {
                    if (e.pointerType !== 'mouse') return;
                    const el = e.target.closest('.liquid-btn-primary, .liquid-pill');
                    if (!el) return;
                    activeEl = el;
                    startX = e.clientX;
                    startY = e.clientY;
                });
                document.addEventListener('pointermove', (e) => {
                    if (!activeEl) return;
                    const dx = Math.max(-5, Math.min(5, (e.clientX - startX) * 0.18));
                    const dy = Math.max(-4, Math.min(4, (e.clientY - startY) * 0.18));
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
        }

        // Travelling glass lens indicator for [data-glass-tabs]
        function positionGlassLens(container, target) {
            const lens = container.querySelector('.glass-lens-indicator');
            if (!lens || !target) return;
            const cRect = container.getBoundingClientRect();
            const tRect = target.getBoundingClientRect();
            lens.style.width = tRect.width + 'px';
            lens.style.transform = `translate3d(${tRect.left - cRect.left}px, 0, 0)`;
        }
        function initGlassTabs() {
            document.querySelectorAll('[data-glass-tabs]').forEach((container) => {
                const active = container.querySelector('[data-glass-tab][data-active="true"]');
                if (active) positionGlassLens(container, active);
                container.querySelectorAll('[data-glass-tab]').forEach((tab) => {
                    tab.addEventListener('pointerdown', () => positionGlassLens(container, tab));
                });
            });
        }
        document.addEventListener('DOMContentLoaded', initGlassTabs);
        window.addEventListener('resize', initGlassTabs);
    </script>

    @stack('scripts')
</body>
</html>
