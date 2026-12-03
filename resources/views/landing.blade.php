<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NeverMC — Stop margin-call, trade with proof.</title>
    <meta name="description" content="NeverMC logs every trade, chart screenshot, and emotion — then shows you the setups that actually make money.">

    <script>document.documentElement.classList.add('js-anim');</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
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
                        display: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                }
            }
        }
    </script>

    <style>
        /* hallmark-v2: cobalt-liquid-glass | inter-scale | floor-compliant */
        :root {
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, monospace;
            --color-canvas: #0b0d12;
            --color-primary: #aac4ff;
            --color-cobalt: #3D63FF;
            --color-cobalt-deep: #2c4ee0;
            --color-indigo: #4e46e5;
            --color-violet: #7c6aff;
            --color-win: #34d399;
            --color-loss: #f87171;
            --color-ink: #e6eaf5;
            --color-nav-surface: rgba(16, 22, 38, 0.46);
            --color-glass-border: rgba(255, 255, 255, 0.16);
        }

        * { box-sizing: border-box; }

        html, body {
            overflow-x: clip;
        }

        body {
            background-color: var(--color-canvas);
            color: var(--color-ink);
            font-family: var(--font-sans);
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, .display-hero, .display-cta, .heading-editorial, .heading-card {
            font-family: var(--font-display);
        }

        /* Instant :focus-visible ring for keyboard navigation */
        :focus-visible {
            outline: 2px solid var(--color-primary);
            outline-offset: 2px;
        }

        .tnum { font-variant-numeric: tabular-nums; }

        /* Hide scrollbars cleanly on horizontal mobile tracks */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-: none; scrollbar-width: none; }

        /* ── Responsive Display & Editorial Typography ─────────────────────── */
        .display-hero {
            font-size: clamp(2.4rem, 8.6vw, 7.75rem);
            font-weight: 500;
            line-height: 0.96;
            letter-spacing: -0.055em;
            overflow-wrap: break-word;
            min-width: 0;
        }

        .display-cta {
            font-size: clamp(2.4rem, 8.4vw, 7.5rem);
            font-weight: 500;
            line-height: 0.96;
            letter-spacing: -0.055em;
            overflow-wrap: break-word;
            min-width: 0;
        }

        .heading-editorial {
            font-size: clamp(1.85rem, 4.4vw, 3.2rem);
            font-weight: 500;
            line-height: 1.12;
            letter-spacing: -0.04em;
            overflow-wrap: break-word;
            min-width: 0;
        }

        .heading-card {
            font-size: clamp(1.6rem, 3vw, 2.35rem);
            font-weight: 500;
            line-height: 1.16;
            letter-spacing: -0.035em;
            overflow-wrap: break-word;
            min-width: 0;
        }

        /* ── Ambient Motion (transform & opacity only) ────────────────────── */
        @keyframes orbFloatA {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(24px, 16px, 0) scale(1.06); }
        }
        @keyframes orbFloatB {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(-20px, -14px, 0) scale(1.08); }
        }
        @keyframes gentleBob {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50%      { transform: translate3d(0, -7px, 0); }
        }

        .orb-a { animation: orbFloatA 18s ease-in-out infinite; }
        .orb-b { animation: orbFloatB 22s ease-in-out infinite; }
        .float-art { animation: gentleBob 6s ease-in-out infinite; }

        /* Mobile / Touch Performance Mode (iPhone / iOS Safari 60fps) */
        @media (max-width: 1024px), (hover: none) {
            .orb-a, .orb-b, .float-art, .chip-float, .chip-float-delay {
                animation: none !important;
            }
            .liquid-glass {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                background:
                    radial-gradient(130% 65% at 50% -12%, rgba(255, 255, 255, 0.13), transparent 58%),
                    linear-gradient(155deg, rgba(28, 36, 58, 0.88) 0%, rgba(15, 20, 34, 0.94) 100%) !important;
                transform: none !important;
                transform-style: flat !important;
            }
            .liquid-badge, .pill-btn-glass {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                background: linear-gradient(145deg, rgba(255, 255, 255, 0.12), rgba(20, 26, 44, 0.85)) !important;
            }
            .liquid-nav-pill {
                backdrop-filter: blur(12px) saturate(160%) !important;
                -webkit-backdrop-filter: blur(12px) saturate(160%) !important;
            }
        }

        /* Full-Bleed Cobalt Liquid Band (Hero & Bottom Closing CTA) */
        .liquid-band-cobalt {
            background:
                radial-gradient(920px 500px at 18% 8%, rgba(170, 196, 255, 0.36), transparent 60%),
                radial-gradient(760px 520px at 86% 86%, rgba(124, 106, 255, 0.48), transparent 65%),
                linear-gradient(145deg, var(--color-cobalt) 0%, var(--color-cobalt-deep) 52%, var(--color-indigo) 100%);
            box-shadow:
                0 24px 70px rgba(61, 99, 255, 0.26),
                inset 0 1px 0 rgba(255, 255, 255, 0.42),
                inset 0 -1px 0 rgba(11, 13, 18, 0.32);
        }

        /* Crisp Concentric Floating Liquid Glass Nav Capsules */
        .liquid-nav-pill {
            background:
                radial-gradient(120% 90% at 50% -20%, rgba(255, 255, 255, 0.18), transparent 65%),
                var(--color-nav-surface);
            backdrop-filter: blur(32px) saturate(210%) brightness(1.08);
            -webkit-backdrop-filter: blur(32px) saturate(210%) brightness(1.08);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow:
                0 10px 28px rgba(6, 9, 18, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.34),
                inset 0 -1px 0 rgba(170, 196, 255, 0.12);
            transition: border-color 0.25s ease, background-color 0.25s ease;
        }
        .liquid-nav-pill:hover {
            background:
                radial-gradient(120% 90% at 50% -20%, rgba(255, 255, 255, 0.22), transparent 65%),
                rgba(18, 24, 42, 0.56);
            border-color: rgba(255, 255, 255, 0.34);
        }

        /* True Translucent Apple- Liquid Glass Surface + 3D Tilt */
        .liquid-glass {
            --mx: 50%;
            --my: 0%;
            --rx: 0deg;
            --ry: 0deg;
            position: relative;
            isolation: isolate;
            background:
                radial-gradient(420px circle at var(--mx) var(--my), rgba(170, 196, 255, 0.18), transparent 60%),
                radial-gradient(130% 65% at 50% -12%, rgba(255, 255, 255, 0.15), transparent 58%),
                linear-gradient(155deg, rgba(255, 255, 255, 0.095) 0%, rgba(22, 29, 48, 0.40) 52%, rgba(12, 16, 28, 0.56) 100%);
            backdrop-filter: blur(36px) saturate(215%) brightness(1.08);
            -webkit-backdrop-filter: blur(36px) saturate(215%) brightness(1.08);
            box-shadow:
                0 22px 54px rgba(3, 5, 12, 0.44),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.34),
                inset 1px 0 0 0 rgba(170, 196, 255, 0.14),
                inset 0 -1px 0 0 rgba(124, 106, 255, 0.20);
            transform: perspective(1000px) rotateX(var(--rx)) rotateY(var(--ry));
            transform-: preserve-3d;
            transition:
                box-shadow 0.4s ease,
                transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Travelling Glass Lens (Nav & Feature Chapter Switcher) */
        [data-glass-tabs] {
            position: relative;
        }
        .glass-lens-pill {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 0;
            border-radius: 9999px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.18) 0%, rgba(170, 196, 255, 0.10) 100%);
            border: 1px solid rgba(255, 255, 255, 0.26);
            box-shadow:
                0 4px 16px rgba(0, 0, 0, 0.26),
                inset 0 1px 0 rgba(255, 255, 255, 0.34);
            pointer-events: none;
            transition:
                transform 0.42s cubic-bezier(0.34, 1.45, 0.64, 1),
                width 0.42s cubic-bezier(0.34, 1.45, 0.64, 1),
                opacity 0.25s ease;
            z-index: 0;
        }

        /* Feature Card Spotlight Pulse when selected from Chapter Bar */
        @keyframes cardSpotlight {
            0%   { box-shadow: 0 0 0 0 rgba(170, 196, 255, 0.55), 0 28px 66px rgba(3, 5, 12, 0.54); }
            60%  { box-shadow: 0 0 0 10px rgba(170, 196, 255, 0), 0 28px 66px rgba(3, 5, 12, 0.54); }
            100% { box-shadow: 0 22px 54px rgba(3, 5, 12, 0.44); }
        }
        .feature-spotlight {
            animation: cardSpotlight 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Micro-badge floating animation + Liquid Glass Badge Pill */
        .liquid-badge {
            position: relative;
            background:
                radial-gradient(120% 90% at 50% -25%, rgba(255, 255, 255, 0.24), transparent 65%),
                linear-gradient(145deg, rgba(255, 255, 255, 0.10) 0%, var(--badge-tint, rgba(255, 255, 255, 0.06)) 100%);
            backdrop-filter: blur(20px) saturate(190%) brightness(1.08);
            -webkit-backdrop-filter: blur(20px) saturate(190%) brightness(1.08);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow:
                0 6px 18px rgba(3, 5, 12, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.36),
                inset 0 -1px 0 var(--badge-rim, rgba(170, 196, 255, 0.18));
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .liquid-badge:hover {
            border-color: rgba(255, 255, 255, 0.36);
            box-shadow:
                0 8px 22px rgba(3, 5, 12, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.45),
                inset 0 -1px 0 var(--badge-rim, rgba(170, 196, 255, 0.28));
        }

        @keyframes chipPulse {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-4px); }
        }
        .chip-float { animation: chipPulse 4.5s ease-in-out infinite; }
        .chip-float-delay { animation: chipPulse 5.2s ease-in-out 0.8s infinite; }

        /* 3D Vertical Marquee Testimonials */
        @keyframes marqueeVertical {
            from { transform: translate3d(0, 0, 0); }
            to   { transform: translate3d(0, calc(-100% - var(--gap, 0.85rem)), 0); }
        }
        .marquee-track-v {
            display: flex;
            flex-direction: column;
            gap: var(--gap, 0.85rem);
            flex-shrink: 0;
            animation: marqueeVertical var(--duration, 34s) linear infinite;
            will-change: transform;
        }
        .marquee-track-v.is-reverse {
            animation-direction: reverse;
        }
        .marquee-col:hover .marquee-track-v,
        .marquee-col:active .marquee-track-v {
            animation-play-state: paused;
        }
        .marquee-3d-plane {
            transform: translateX(0px) translateY(0px) translateZ(-55px) rotateX(16deg) rotateY(-8deg) rotateZ(12deg) scale(0.88);
        }
        @media (min-width: 640px) {
            .marquee-3d-plane {
                transform: translateX(-48px) translateY(0px) translateZ(-80px) rotateX(20deg) rotateY(-10deg) rotateZ(18deg) scale(1);
            }
        }

        /* Seamless Multi-Layer Ocean Wave Animation (#ready) */
        @keyframes oceanWave {
            0%   { transform: translate3d(-90px, 0, 0); }
            100% { transform: translate3d(85px, 0, 0); }
        }
        .ready-waves > use {
            animation: oceanWave 16s cubic-bezier(0.55, 0.5, 0.45, 0.5) infinite;
            will-change: transform;
        }
        .ready-waves > use:nth-child(1) { animation-delay: -2s; animation-duration: 9s; }
        .ready-waves > use:nth-child(2) { animation-delay: -3s; animation-duration: 12s; }
        .ready-waves > use:nth-child(3) { animation-delay: -4s; animation-duration: 16s; }
        .ready-waves > use:nth-child(4) { animation-delay: -5s; animation-duration: 21s; }

        /* Scroll Progress Top Hairline */
        #scrollProgressBar {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 0%;
            background: linear-gradient(90deg, var(--color-cobalt), var(--color-primary), var(--color-win));
            z-index: 60;
            pointer-events: none;
            box-shadow: 0 0 10px rgba(170, 196, 255, 0.65);
        }

        /* Fresnel Chromatic Glass Rim Bevel */
        .liquid-glass::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(
                138deg,
                rgba(255, 255, 255, 0.44) 0%,
                rgba(170, 196, 255, 0.20) 32%,
                rgba(255, 255, 255, 0.05) 62%,
                rgba(124, 106, 255, 0.32) 100%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: 2;
        }

        .liquid-glass:hover {
            box-shadow:
                0 28px 66px rgba(3, 5, 12, 0.54),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.42),
                inset 1px 0 0 0 rgba(170, 196, 255, 0.18),
                inset 0 -1px 0 0 rgba(124, 106, 255, 0.24);
        }

        /* Morphing Accent Frame -> Liquid Glass Card */
        [data-morph-card] {
            position: relative;
        }
        [data-morph-card]::before {
            content: '';
            position: absolute;
            inset: -5px;
            border-radius: inherit;
            background: var(--frame-accent, var(--color-cobalt));
            opacity: 0.82;
            transform: scale(0.93);
            transition:
                transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: -1;
            pointer-events: none;
        }
        [data-morph-card].is-visible::before {
            transform: scale(1.015);
            opacity: 0;
        }

        /* Scroll Reveal (Visible by default when scripting is off) */
        .js-anim [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 22px, 0) scale(0.98);
            transition:
                opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0ms),
                transform 0.7s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0ms);
        }
        .js-anim [data-reveal].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Pill Buttons (GPU-composited shimmer using transform only) */
        .pill-btn {
            --pull-x: 0px;
            --pull-y: 0px;
            --pull-scale: 1;
            position: relative;
            overflow: hidden;
            border-radius: 9999px;
            transform: translate3d(var(--pull-x), var(--pull-y), 0) scale(var(--pull-scale));
            transition:
                transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.25s ease,
                background-color 0.25s ease,
                border-color 0.25s ease;
        }
        .pill-btn::after {
            content: '';
            position: absolute;
            inset: 0 auto 0 0;
            width: 55%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transform: translateX(-160%) skewX(-20deg);
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .pill-btn:hover::after {
            transform: translateX(280%) skewX(-20deg);
        }
        .pill-btn:active { --pull-scale: 0.97; }

        .pill-btn-glass {
            background:
                radial-gradient(120% 80% at 50% -20%, rgba(255, 255, 255, 0.18), transparent 65%),
                rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(28px) saturate(200%);
            -webkit-backdrop-filter: blur(28px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow:
                0 10px 26px rgba(0, 0, 0, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }
        .pill-btn-glass:hover {
            background:
                radial-gradient(120% 80% at 50% -20%, rgba(255, 255, 255, 0.24), transparent 65%),
                rgba(255, 255, 255, 0.13);
            border-color: rgba(170, 196, 255, 0.38);
        }

        .pill-btn-light {
            background: rgba(255, 255, 255, 0.96);
            color: var(--color-canvas);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 8px 24px rgba(11, 13, 18, 0.18), inset 0 1px 0 #ffffff;
        }
        .pill-btn-light:hover {
            background: #ffffff;
            box-shadow: 0 12px 30px rgba(11, 13, 18, 0.26);
        }

        @media (prefers-reduced-motion: reduce) {
            .orb-a, .orb-b, .float-art, .marquee-track-v, .ready-waves > use { animation: none !important; }
            .js-anim [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
            [data-morph-card]::before { display: none !important; }
            .liquid-glass, .pill-btn, .pill-btn::after { transition: none !important; }
            html { scroll-behavior: auto; }
        }
        @supports (-webkit-touch-callout: none) {
          .js-anim [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        
          .liquid-glass[style*="perspective"] { perspective: none !important; }
          .marquee-3d-plane { transform: none !important; }
          .marquee-col figure {
            -webkit-backdrop-filter: none !important;
            backdrop-filter: none !important;
            background: #0e1424 !important;
          }
          .marquee-track-v { will-change: auto !important; }
        
          .liquid-glass {
            transform: none !important;
            transform-style: flat !important;
            -webkit-backdrop-filter: blur(16px) saturate(150%) !important;
            backdrop-filter: blur(16px) saturate(150%) !important;
          }
          .liquid-nav-pill, .liquid-badge, .pill-btn-glass {
            -webkit-backdrop-filter: blur(12px) !important;
            backdrop-filter: blur(12px) !important;
          }
        
          .orb-a, .orb-b { animation: none !important; will-change: auto !important; filter: blur(50px) !important; }
          .float-art, .chip-float, .chip-float-delay, .ready-waves > use { animation: none !important; will-change: auto !important; }
        }
    </style>
</head>

<body class="font-sans text-[var(--color-ink)] antialiased selection:bg-[var(--color-cobalt)]/40">

    {{-- Top Liquid Scroll Progress Hairline --}}
    <div id="scrollProgressBar" aria-hidden="true"></div>

    {{-- Ambient Liquid Glow (Zero-cost radial gradients instead of GPU-heavy blur-[140px]) --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true"
         style="background: radial-gradient(520px circle at 12% 38%, rgba(61,99,255,0.18), transparent 65%), radial-gradient(480px circle at 88% 66%, rgba(124,106,255,0.15), transparent 65%), radial-gradient(420px circle at 22% 92%, rgba(52,211,153,0.10), transparent 65%);">
    </div>

{{-- ── FLOATING PILL NAVIGATION (Desktop 3-Pill + Unified Concentric Mobile Pill) ── --}}
    <header id="landingHeader" class="fixed top-3.5 sm:top-5 inset-x-0 z-50 px-4 sm:px-8 pointer-events-none">
        <div class="mx-auto max-w-[1200px]">

            {{-- Desktop Navigation (md and up): 3 Concentric 48px Floating Pills --}}
            <div class="hidden md:grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-4">
                {{-- Left Pill: Brand --}}
                <div class="justify-self-start pointer-events-auto">
                    <a href="/"
                       class="liquid-nav-pill inline-flex h-12 items-center gap-2.5 rounded-full pl-[5px] pr-5 group">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[var(--color-cobalt)] to-[var(--color-violet)] text-white transition-transform duration-300 group-hover:scale-105">
                            <i class="ph-bold ph-pulse text-[15px]"></i>
                        </span>
                        <span class="whitespace-nowrap text-[14px] font-medium leading-none tracking-[-0.01em] text-white">NeverMC</span>
                    </a>
                </div>

                {{-- Center Pill: Section Links with Travelling Glass Lens + Concentric Sign-In Action --}}
                <nav aria-label="Primary" data-glass-tabs id="desktopNavTabs"
                     class="pointer-events-auto liquid-nav-pill inline-flex h-12 items-center gap-1 rounded-full pl-2 pr-[5px] text-[14px] font-medium text-white/85">
                    <div class="glass-lens-pill opacity-0" aria-hidden="true"></div>
                    <a href="#features" data-glass-tab data-section="features" class="relative z-10 rounded-full px-3.5 py-2 leading-none transition hover:text-white">Features</a>
                    <a href="#accounts" data-glass-tab data-section="accounts" class="relative z-10 rounded-full px-3.5 py-2 leading-none transition hover:text-white">Accounts</a>
                    <a href="#numbers" data-glass-tab data-section="numbers" class="relative z-10 rounded-full px-3.5 py-2 leading-none transition hover:text-white">Reviews</a>
                    <a href="#ready" data-glass-tab data-section="ready" class="relative z-10 rounded-full px-3.5 py-2 leading-none transition hover:text-white">Start</a>
                    <a href="{{ route('login') }}" title="Sign in" aria-label="Sign in"
                       class="relative z-10 ml-1.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[var(--color-win)] text-[var(--color-canvas)] transition-transform duration-300 hover:scale-105">
                        <i class="ph-bold ph-sign-in text-[15px]"></i>
                    </a>
                </nav>

{{-- Right Pill: Concentric Liquid Glass Primary CTA --}}
                <div class="justify-self-end pointer-events-auto">
                    <a href="{{ route('register') }}"
                       class="liquid-nav-pill group inline-flex h-12 items-center gap-4 rounded-full pl-4 pr-[5px] text-[14px] font-medium tracking-[-0.01em] text-white">
                        <span class="whitespace-nowrap">Get started</span>
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[var(--color-cobalt)] to-[var(--color-violet)] text-white transition-transform duration-300 group-hover:scale-105">
                            <i class="ph-bold ph-arrow-right text-[13px]"></i>
                        </span>
                    </a>
                </div>
            </div>

            {{-- Mobile Navigation (< md): Clean Unified Liquid Glass Capsule --}}
            <div class="md:hidden pointer-events-auto liquid-nav-pill flex h-12 items-center justify-between gap-2 rounded-full px-[5px]">
                <a href="/" class="inline-flex min-w-0 items-center gap-2.5 pr-1">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[var(--color-cobalt)] to-[var(--color-violet)] text-white">
                        <i class="ph-bold ph-pulse text-[15px]"></i>
                    </span>
                    <span class="truncate text-[14px] font-medium tracking-[-0.01em] text-white">NeverMC</span>
                </a>

                <div class="flex shrink-0 items-center gap-1.5">
                    <a href="{{ route('register') }}"
                       class="group inline-flex h-9 items-center gap-2.5 rounded-full border border-white/20 bg-white/[0.10] pl-3.5 pr-[3px] text-[13px] font-medium text-white transition hover:bg-white/[0.16] active:scale-[0.98]">
                        <span class="whitespace-nowrap">Get started</span>
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gradient-to-br from-[var(--color-cobalt)] to-[var(--color-violet)] text-white">
                            <i class="ph-bold ph-arrow-right text-[11px]"></i>
                        </span>
                    </a>

                    <button type="button"
                            id="mobileMenuBtn"
                            onclick="toggleLandingMenu()"
                            aria-expanded="false"
                            aria-controls="landingMobileMenu"
                            aria-label="Toggle navigation menu"
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-white/15 bg-white/[0.10] text-white transition hover:bg-white/[0.16] active:scale-95">
                        <i id="mobileMenuIcon" class="ph-bold ph-list text-[16px]"></i>
                    </button>
                </div>
            </div>

            {{-- Mobile Dropdown Sheet (Liquid Glass) --}}
            <div id="landingMobileMenu"
                 class="hidden md:hidden pointer-events-auto mt-2.5 rounded-[28px] liquid-glass p-2.5 shadow-2xl">
                <div class="flex flex-col text-[15px] font-medium">
                    <a href="#features" onclick="toggleLandingMenu(false)"
                       class="flex items-center justify-between rounded-[20px] px-4 py-3 text-white/90 transition hover:bg-white/[0.10] hover:text-white">
                        <span>Features</span>
                        <i class="ph ph-caret-right text-xs text-white/45"></i>
                    </a>
                    <a href="#accounts" onclick="toggleLandingMenu(false)"
                       class="flex items-center justify-between rounded-[20px] px-4 py-3 text-white/90 transition hover:bg-white/[0.10] hover:text-white">
                        <span>Accounts</span>
                        <i class="ph ph-caret-right text-xs text-white/45"></i>
                    </a>
                    <a href="#numbers" onclick="toggleLandingMenu(false)"
                       class="flex items-center justify-between rounded-[20px] px-4 py-3 text-white/90 transition hover:bg-white/[0.10] hover:text-white">
                        <span>Reviews</span>
                        <i class="ph ph-caret-right text-xs text-white/45"></i>
                    </a>
                    <a href="#ready" onclick="toggleLandingMenu(false)"
                       class="flex items-center justify-between rounded-[20px] px-4 py-3 text-white/90 transition hover:bg-white/[0.10] hover:text-white">
                        <span>Get started</span>
                        <i class="ph ph-caret-right text-xs text-white/45"></i>
                    </a>

                    <div class="my-1.5 border-t border-white/[0.10]"></div>

                    <div class="grid grid-cols-2 gap-2 p-1">
                        <a href="{{ route('login') }}"
                           class="flex h-11 items-center justify-center gap-2 rounded-full border border-white/18 bg-white/[0.08] text-[14px] font-medium text-white transition hover:bg-white/[0.14]">
                            <i class="ph-bold ph-sign-in text-sm text-[var(--color-win)]"></i>
                            <span>Sign in</span>
                        </a>
                        <a href="{{ route('register') }}"
                           class="flex h-11 items-center justify-center gap-2 rounded-full bg-[var(--color-win)] text-[14px] font-medium text-[var(--color-canvas)] transition hover:brightness-105">
                            <span>Start free</span>
                            <i class="ph-bold ph-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ── 1. FULL-BLEED COLORED HERO BAND (Fits cleanly above 1280x800 fold) ─ --}}
    <section class="relative z-10">
        <div class="liquid-band-cobalt relative overflow-visible rounded-b-[40px] sm:rounded-b-[64px] pt-24 sm:pt-36 pb-24 sm:pb-40 px-5 sm:px-8 text-center">
            <div class="mx-auto max-w-[1200px]">
                <h1 data-reveal class="display-hero mx-auto max-w-5xl text-white">
                    Stop margin-call,<br>trade with proof.
                </h1>

                <p data-reveal style="--delay: 80ms;" class="mx-auto mt-4 sm:mt-6 max-w-xl text-[16px] sm:text-[20px] font-normal leading-[1.5] text-white/90">
                    One journal with receipts for every execution, chart, and session.
                </p>

                <div data-reveal style="--delay: 140ms;" class="mt-6 sm:mt-8 flex justify-center">
                    <a href="{{ route('register') }}"
                       class="pill-btn pill-btn-light group inline-flex h-12 items-center gap-3 pl-6 pr-[5px] text-[15px] font-medium text-[var(--color-canvas)]">
                        <span>Start free journal</span>
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[var(--color-win)] text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                            <i class="ph-bold ph-arrow-right text-xs"></i>
                        </span>
                    </a>
                </div>
            </div>

            {{-- Bleeding Paper-Cut Editorial Character Art at Bottom Center Edge --}}
            <div class="pointer-events-none absolute left-1/2 -bottom-16 sm:-bottom-28 -translate-x-1/2 w-[250px] sm:w-[440px] md:w-[500px] z-20 float-art" aria-hidden="true">
                <svg viewBox="0 0 540 310" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-[0_24px_36px_rgba(11,13,18,0.55)]">
                    <ellipse cx="270" cy="245" rx="195" ry="52" fill="#34d399"/>
                    <path d="M95 245C120 205 205 190 285 198C365 206 430 222 448 248C410 282 145 288 95 245Z" fill="#10b981"/>
                    <path d="M125 112C125 99 136 89 149 89C155 89 160 91 164 95C169 87 178 82 188 82C204 82 217 95 217 111C217 112 217 113 216.9 114H125.2C125.1 113.3 125 112.7 125 112Z" fill="#ffffff"/>
                    <path d="M352 78C352 67 361 58 372 58C377 58 381 60 385 63C389 56 396 52 405 52C419 52 430 63 430 77C430 77.7 430 78.3 429.9 79H352.1C352 78.7 352 78.3 352 78Z" fill="#aac4ff"/>
                    <path d="M148 218L178 164L216 176L194 234Z" fill="#7c6aff"/>
                    <circle cx="196" cy="144" r="18" fill="#0b0d12"/>
                    <circle cx="201" cy="142" r="3" fill="#ffffff"/>
                    <path d="M150 185L118 164L126 152L160 170Z" fill="#aac4ff"/>
                    <path d="M214 156C228 144 256 144 270 160L280 208H212L214 156Z" fill="#ffffff"/>
                    <path d="M212 208L192 252L216 260L244 218L268 258L292 248L276 208H212Z" fill="#0b0d12"/>
                    <circle cx="242" cy="128" r="17" fill="#f87171"/>
                    <path d="M227 121C232 110 252 110 257 121" stroke="#0b0d12" stroke-width="6" stroke-linecap="round"/>
                    <path d="M276 144C294 132 326 136 340 156L354 212H284L276 144Z" fill="#f87171"/>
                    <path d="M332 146L416 92L428 110L344 170Z" fill="#f87171"/>
                    <circle cx="426" cy="98" r="12" fill="#aac4ff"/>
                    <circle cx="304" cy="116" r="17" fill="#aac4ff"/>
                    <path d="M289 109C296 98 314 98 320 110" fill="#7c6aff"/>
                    <rect x="176" y="246" width="38" height="16" rx="8" transform="rotate(-14 176 246)" fill="#3D63FF"/>
                    <rect x="272" y="244" width="40" height="16" rx="8" transform="rotate(10 272 244)" fill="#aac4ff"/>
                    <rect x="382" y="132" width="10" height="28" rx="5" fill="#34d399"/>
                    <line x1="387" y1="122" x2="387" y2="170" stroke="#34d399" stroke-width="3" stroke-linecap="round"/>
                    <rect x="128" y="134" width="10" height="22" rx="5" fill="#aac4ff"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- ── 2. EDITORIAL INTRO + CONTINUOUS WINDING RIBBON FLOW ──────────────── --}}
    <div class="relative z-10">
        {{-- Continuous Winding Organic Liquid Ribbon Refracting Behind Glass Cards --}}
        <div class="pointer-events-none absolute inset-x-0 top-10 bottom-0 overflow-hidden z-0" aria-hidden="true">
            <svg viewBox="0 0 1440 2500" fill="none" preserveAspectRatio="none" class="w-full h-full opacity-60">
                <defs>
                    <linearGradient id="windingRibbon" x1="0" y1="0" x2="1440" y2="2500" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#3D63FF" stop-opacity="0.72"/>
                        <stop offset="45%" stop-color="#7c6aff" stop-opacity="0.62"/>
                        <stop offset="80%" stop-color="#34d399" stop-opacity="0.48"/>
                        <stop offset="100%" stop-color="#3D63FF" stop-opacity="0.65"/>
                    </linearGradient>
                </defs>
                <path d="M1280 40 C 1220 340, 260 320, 220 690 C 180 1060, 1240 960, 1210 1380 C 1180 1800, 190 1720, 240 2140 C 270 2360, 860 2420, 1180 2480"
                      stroke="url(#windingRibbon)"
                      stroke-width="220"
                      stroke-linecap="round"/>
            </svg>
        </div>

        {{-- Editorial Intro Statement --}}
        <section class="relative z-10 mx-auto max-w-[1200px] px-5 sm:px-8 pt-24 sm:pt-40 pb-12 sm:pb-24">
            <div data-reveal class="max-w-2xl">
                <p class="text-[18px] sm:text-[26px] font-normal leading-[1.52] tracking-[-0.02em] text-[var(--color-ink)]">
                    NeverMC delivers real trading edge through structured execution logs and visual proof.
                </p>

                <div class="mt-6 sm:mt-8">
                    <a href="#features"
                       class="pill-btn pill-btn-glass group inline-flex h-12 items-center gap-3 pl-5 pr-[5px] text-[15px] font-medium text-white">
                        <span>See how it works</span>
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[var(--color-win)] text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                            <i class="ph-bold ph-arrow-right text-xs"></i>
                        </span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ── 3. DYNAMIC ASYMMETRIC LIQUID GLASS FEATURE BENTO ─────────────── --}}
        <section id="features" class="relative z-10 mx-auto max-w-[1200px] px-5 sm:px-8 py-6 sm:py-16">

            {{-- Interactive Chapter Pill Bar with Travelling Glass Lens --}}
            <div data-reveal class="mb-8 sm:mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-5">
                <div>
                    <h2 class="heading-editorial text-white mt-3">
                        Built for real execution.
                    </h2>
                </div>

                <div data-glass-tabs id="featureChapterTabs"
                     class="liquid-nav-pill inline-flex items-center gap-1 rounded-full p-1 overflow-x-auto no-scrollbar max-w-full self-start sm:self-auto">
                    <div class="glass-lens-pill" aria-hidden="true"></div>
                    <button type="button" data-glass-tab data-active="true" data-jump="feat-chaos"
                            class="relative z-10 whitespace-nowrap rounded-full px-3.5 py-2 text-xs sm:text-[13px] font-medium text-white transition">
                        01 · Trade Log
                    </button>
                    <button type="button" data-glass-tab data-jump="feat-proof"
                            class="relative z-10 whitespace-nowrap rounded-full px-3.5 py-2 text-xs sm:text-[13px] font-medium text-white/70 hover:text-white transition">
                        02 · Proof
                    </button>
                    <button type="button" data-glass-tab data-jump="feat-mindset"
                            class="relative z-10 whitespace-nowrap rounded-full px-3.5 py-2 text-xs sm:text-[13px] font-medium text-white/70 hover:text-white transition">
                        03 · Mindset
                    </button>
                    <button type="button" data-glass-tab data-jump="accounts"
                            class="relative z-10 whitespace-nowrap rounded-full px-3.5 py-2 text-xs sm:text-[13px] font-medium text-white/70 hover:text-white transition">
                        04 · Accounts
                    </button>
                </div>
            </div>

            {{-- Asymmetric Bento Grid: Mobile 2-Col Bento (2 / 1+1 / 2) & Desktop (7+5 / 5+7) --}}
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:gap-7 lg:grid-cols-12">

                {{-- CARD 1 (Mobile: 2-Col Wide | Desktop: 7 Cols Wide): "No more chaos." --}}
                <article id="feat-chaos" data-reveal data-morph-card data-tilt
                         style="--frame-accent: var(--color-loss);"
                         class="col-span-2 lg:col-span-7 liquid-glass rounded-[26px] sm:rounded-[48px] p-5 sm:p-10 flex flex-col justify-between overflow-hidden">
                    <div class="grid items-center gap-4 sm:gap-6 grid-cols-12">
                        <div class="col-span-7">
                            <span class="liquid-badge inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3.5 py-0.5 sm:py-1 text-[10px] sm:text-[11px] font-medium text-[#fca5a5]"
                                  style="--badge-tint: rgba(248, 113, 113, 0.14); --badge-rim: rgba(248, 113, 113, 0.32);">
                                <span>01</span><span>·</span><span>Execution Log</span>
                            </span>
                            <h3 class="text-[20px] sm:text-[2.2rem] font-medium leading-[1.15] tracking-[-0.03em] text-white mt-2.5 sm:mt-3">No more chaos.</h3>
                            <p class="mt-2 sm:mt-3 text-[12.5px] sm:text-[16px] leading-[1.52] sm:leading-[1.6] text-white/75">
                                Scattered screenshots, forgotten setups, and emotional revenge trades add up fast. Every execution, chart capture, and rule check under one roof — zero spreadsheets, zero guesswork.
                            </p>
                        </div>

                        <div class="col-span-5 flex flex-col items-center justify-center relative">
                            <svg viewBox="0 0 420 340" fill="none" class="w-full max-w-[130px] sm:max-w-[250px] h-auto float-art" aria-hidden="true">
                                <rect x="215" y="135" width="52" height="36" rx="8" transform="rotate(-14 215 135)" fill="#ffffff" fill-opacity="0.9"/>
                                <rect x="268" y="175" width="48" height="34" rx="8" transform="rotate(18 268 175)" fill="#aac4ff"/>
                                <rect x="220" y="218" width="56" height="38" rx="8" transform="rotate(-8 220 218)" fill="#7c6aff"/>
                                <path d="M250 268L298 252L312 288L264 304Z" fill="#3D63FF"/>
                                <circle cx="122" cy="84" r="19" fill="#f87171"/>
                                <path d="M104 78C108 62 126 56 138 66C142 54 122 44 106 54C96 60 96 72 104 78Z" fill="#f87171"/>
                                <path d="M98 112C112 104 136 106 146 122L156 176H96L98 112Z" fill="#3D63FF"/>
                                <path d="M142 124L198 104L206 120L148 144Z" fill="#aac4ff"/>
                                <path d="M98 122L56 96L68 82L108 108Z" fill="#aac4ff"/>
                                <path d="M100 176L76 238L128 246L134 224L106 218L122 176H100Z" fill="#aac4ff"/>
                                <path d="M132 176L172 224L214 204L204 184L174 198L150 176H132Z" fill="#7c6aff"/>
                                <rect x="116" y="236" width="38" height="16" rx="8" fill="#f87171"/>
                                <rect x="200" y="182" width="18" height="38" rx="9" transform="rotate(-24 200 182)" fill="#f87171"/>
                            </svg>
                            <div class="mt-1.5 sm:mt-2 flex flex-wrap justify-center gap-1 sm:gap-1.5">
                                <span class="liquid-badge chip-float rounded-full px-2 sm:px-2.5 py-0.5 sm:py-1 text-[9.5px] sm:text-[11px] font-medium text-[var(--color-win)]"
                                      style="--badge-tint: rgba(52, 211, 153, 0.12); --badge-rim: rgba(52, 211, 153, 0.28);">NQ +2.4R</span>
                                <span class="liquid-badge chip-float-delay hidden sm:inline rounded-full px-2.5 py-1 text-[11px] font-medium text-white/90"
                                      style="--badge-tint: rgba(170, 196, 255, 0.10); --badge-rim: rgba(170, 196, 255, 0.25);">Chart Proof ✓</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 sm:mt-7 pt-4 sm:pt-5 border-t border-white/[0.09] flex items-center justify-between gap-3">
                        <a href="{{ route('register') }}"
                           class="pill-btn group inline-flex h-10 sm:h-12 items-center gap-2.5 sm:gap-3 bg-[var(--color-loss)] pl-4 sm:pl-5 pr-[4px] sm:pr-[5px] text-[13px] sm:text-[15px] font-medium text-[var(--color-canvas)] shadow-[0_10px_28px_rgba(248,113,113,0.30)]">
                            <span>Trade log</span>
                            <span class="grid h-7 w-7 sm:h-9 sm:w-9 shrink-0 place-items-center rounded-full bg-white text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                                <i class="ph-bold ph-arrow-right text-[11px] sm:text-xs"></i>
                            </span>
                        </a>
                        <span class="text-[11px] sm:text-xs text-white/45">Auto-tagged · Before &amp; After</span>
                    </div>
                </article>

                {{-- CARD 2 (Mobile: Left 1-Col Bento | Desktop: 5 Cols Tall): "One journal. Full proof." --}}
                <article id="feat-proof" data-reveal data-morph-card data-tilt
                         style="--frame-accent: var(--color-win); --delay: 90ms;"
                         class="col-span-1 lg:col-span-5 liquid-glass rounded-[22px] sm:rounded-[48px] p-3.5 sm:p-10 flex flex-col justify-between overflow-hidden">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="liquid-badge inline-flex items-center gap-1 rounded-full px-2.5 sm:px-3.5 py-0.5 sm:py-1 text-[9.5px] sm:text-[11px] font-medium text-[var(--color-win)]"
                                  style="--badge-tint: rgba(52, 211, 153, 0.14); --badge-rim: rgba(52, 211, 153, 0.32);">
                                <span>02</span><span class="hidden sm:inline">· Visual Proof</span>
                            </span>
                        </div>

                        <div class="my-2.5 sm:my-4 flex justify-center">
                            <svg viewBox="0 0 440 320" fill="none" class="w-full max-w-[105px] sm:max-w-[240px] h-auto float-art" aria-hidden="true">
                                <circle cx="92" cy="148" r="16" fill="#aac4ff"/>
                                <path d="M74 172C86 164 108 166 116 180L124 232H72L74 172Z" fill="#7c6aff"/>
                                <polygon points="108,154 156,134 156,174" fill="#34d399"/>
                                <circle cx="152" cy="116" r="16" fill="#3D63FF"/>
                                <path d="M136 140C148 132 170 134 178 148L186 202H134L136 140Z" fill="#aac4ff"/>
                                <circle cx="332" cy="96" r="17" fill="#0b0d12"/>
                                <circle cx="336" cy="94" r="2.5" fill="#ffffff"/>
                                <path d="M306 126C320 116 346 116 360 128L372 222H296L306 126Z" fill="#3D63FF"/>
                                <path d="M324 126L334 152L344 126H324Z" fill="#ffffff"/>
                                <polygon points="326,128 342,128 334,136" fill="#34d399"/>
                                <path d="M306 134L276 82L290 74L318 122Z" fill="#3D63FF"/>
                                <path d="M358 134L388 82L402 90L370 142Z" fill="#3D63FF"/>
                                <rect x="336" y="54" width="44" height="8" rx="4" transform="rotate(14 336 54)" fill="#34d399"/>
                            </svg>
                        </div>

                        <h3 class="text-[15px] sm:text-[2.1rem] font-medium leading-[1.18] tracking-[-0.03em] text-white">One journal. Full proof.</h3>
                        <p class="mt-1.5 sm:mt-3 text-[11.5px] sm:text-[16px] leading-[1.45] sm:leading-[1.6] text-white/75">
                            Before-and-after screenshots, monthly heatmaps, and equity curves in under two minutes.
                        </p>
                    </div>

                    <div class="mt-4 sm:mt-7 pt-3 sm:pt-5 border-t border-white/[0.09]">
                        <a href="#numbers"
                           class="pill-btn group inline-flex h-9 sm:h-12 items-center gap-2 sm:gap-3 bg-[var(--color-win)] pl-3 sm:pl-5 pr-[3px] sm:pr-[5px] text-[11.5px] sm:text-[15px] font-medium text-[var(--color-canvas)] shadow-[0_10px_28px_rgba(52,211,153,0.30)]">
                            <span>Proof</span>
                            <span class="grid h-7 w-7 sm:h-9 sm:w-9 shrink-0 place-items-center rounded-full bg-white text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                                <i class="ph-bold ph-arrow-right text-[10px] sm:text-xs"></i>
                            </span>
                        </a>
                    </div>
                </article>

                {{-- CARD 3 (Mobile: Right 1-Col Bento | Desktop: 5 Cols Tall): "Context over luck." --}}
                <article id="feat-mindset" data-reveal data-morph-card data-tilt
                         style="--frame-accent: var(--color-primary);"
                         class="col-span-1 lg:col-span-5 liquid-glass rounded-[22px] sm:rounded-[48px] p-3.5 sm:p-10 flex flex-col justify-between overflow-hidden">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="liquid-badge inline-flex items-center gap-1 rounded-full px-2.5 sm:px-3.5 py-0.5 sm:py-1 text-[9.5px] sm:text-[11px] font-medium text-[var(--color-primary)]"
                                  style="--badge-tint: rgba(170, 196, 255, 0.14); --badge-rim: rgba(170, 196, 255, 0.32);">
                                <span>03</span><span class="hidden sm:inline">· Psychology</span>
                            </span>
                        </div>

                        <div class="my-2.5 sm:my-4 flex justify-center">
                            <svg viewBox="0 0 380 300" fill="none" class="w-full max-w-[96px] sm:max-w-[220px] h-auto float-art" aria-hidden="true">
                                <circle cx="145" cy="92" r="17" fill="#f87171"/>
                                <path d="M126 120C142 110 170 112 182 128L192 186H122L126 120Z" fill="#34d399"/>
                                <path d="M124 186L108 242L144 252L154 204L176 246L204 234L184 186H124Z" fill="#3D63FF"/>
                                <rect x="164" y="138" width="54" height="32" rx="14" transform="rotate(-12 164 138)" fill="#7c6aff"/>
                                <circle cx="178" cy="152" r="5" fill="#ffffff"/>
                                <circle cx="204" cy="147" r="5" fill="#34d399"/>
                                <rect x="92" y="236" width="38" height="16" rx="8" fill="#7c6aff"/>
                                <rect x="184" y="234" width="38" height="16" rx="8" transform="rotate(-16 184 234)" fill="#7c6aff"/>
                            </svg>
                        </div>

                        <h3 class="text-[15px] sm:text-[2.1rem] font-medium leading-[1.18] tracking-[-0.03em] text-white">Context over luck.</h3>
                        <p class="mt-1.5 sm:mt-3 text-[11.5px] sm:text-[16px] leading-[1.45] sm:leading-[1.6] text-white/75">
                            Tag emotional state, setup confluence, and session lessons right after closing.
                        </p>
                    </div>

                    <div class="mt-4 sm:mt-7 pt-3 sm:pt-5 border-t border-white/[0.09]">
                        <a href="{{ route('register') }}"
                           class="pill-btn group inline-flex h-9 sm:h-12 items-center gap-2 sm:gap-3 bg-[var(--color-primary)] pl-3 sm:pl-5 pr-[3px] sm:pr-[5px] text-[11.5px] sm:text-[15px] font-medium text-[var(--color-canvas)] shadow-[0_10px_28px_rgba(170,196,255,0.28)]">
                            <span>Mindset</span>
                            <span class="grid h-7 w-7 sm:h-9 sm:w-9 shrink-0 place-items-center rounded-full bg-[var(--color-canvas)] text-white transition-transform duration-300 group-hover:translate-x-0.5">
                                <i class="ph-bold ph-arrow-right text-[10px] sm:text-xs"></i>
                            </span>
                        </a>
                    </div>
                </article>

                {{-- CARD 4 (Mobile: 2-Col Wide | Desktop: 7 Cols Wide): "Multi-account, one view." --}}
                <article id="accounts" data-reveal data-morph-card data-tilt
                         style="--frame-accent: var(--color-violet); --delay: 90ms;"
                         class="col-span-2 lg:col-span-7 liquid-glass rounded-[26px] sm:rounded-[48px] p-5 sm:p-10 flex flex-col justify-between overflow-hidden">
                    <div class="grid items-center gap-4 sm:gap-6 grid-cols-12">
                        <div class="col-span-7">
                            <span class="liquid-badge inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3.5 py-0.5 sm:py-1 text-[10px] sm:text-[11px] font-medium text-[#ddd6fe]"
                                  style="--badge-tint: rgba(124, 106, 255, 0.18); --badge-rim: rgba(124, 106, 255, 0.36);">
                                <span>04</span><span>·</span><span>Multi-Account &amp; CSV</span>
                            </span>
                            <h3 class="text-[20px] sm:text-[2.2rem] font-medium leading-[1.15] tracking-[-0.03em] text-white mt-2.5 sm:mt-3">Multi-account, one view.</h3>
                            <p class="mt-2 sm:mt-3 text-[12.5px] sm:text-[16px] leading-[1.52] sm:leading-[1.6] text-white/75">
                                Track personal, funded, and prop evaluations side by side with combined balance, drawdown limits, and one-click CSV import.
                            </p>
                        </div>

                        <div class="col-span-5 flex flex-col items-center justify-center">
                            <svg viewBox="0 0 380 300" fill="none" class="w-full max-w-[125px] sm:max-w-[235px] h-auto float-art" aria-hidden="true">
                                <circle cx="195" cy="84" r="17" fill="#f87171"/>
                                <path d="M180 78C184 66 204 66 210 78" fill="#0b0d12"/>
                                <path d="M174 110C190 102 216 106 226 122L218 172H166L174 110Z" fill="#3D63FF"/>
                                <path d="M168 172L122 198L102 168L84 180L114 226L178 192Z" fill="#34d399"/>
                                <path d="M212 172L242 224L224 268L244 276L268 222L228 168Z" fill="#34d399"/>
                                <rect x="74" y="152" width="16" height="40" rx="8" transform="rotate(-28 74 152)" fill="#7c6aff"/>
                                <rect x="216" y="264" width="38" height="16" rx="8" fill="#f87171"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-5 sm:mt-7 pt-4 sm:pt-5 border-t border-white/[0.09] flex items-center justify-between gap-3">
                        <a href="{{ route('register') }}"
                           class="pill-btn group inline-flex h-10 sm:h-12 items-center gap-2.5 sm:gap-3 bg-[var(--color-violet)] pl-4 sm:pl-5 pr-[4px] sm:pr-[5px] text-[13px] sm:text-[15px] font-medium text-white shadow-[0_10px_28px_rgba(124,106,255,0.34)]">
                            <span>Accounts &amp; CSV</span>
                            <span class="grid h-7 w-7 sm:h-9 sm:w-9 shrink-0 place-items-center rounded-full bg-white text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                                <i class="ph-bold ph-arrow-right text-[11px] sm:text-xs"></i>
                            </span>
                        </a>
                        <span class="text-[11px] sm:text-xs text-white/45">Funded · Eval</span>
                    </div>
                </article>

            </div>
        </section>
    </div>

    {{-- ── 4. EDITORIAL TRADER REVIEWS (3D Vertical Perspective Liquid Glass Marquee) ─ --}}
    @php
        $traderReviews = [
            ['initials' => 'JA', 'name' => 'Jafar Arif', 'handle' => '@jafar_nq', 'tag' => 'NQ & ES', 'accent' => 'from-[#3D63FF] to-[#7c6aff]', 'body' => 'The screenshot log changed how I review. I stopped trusting memory and started trusting the chart.'],
            ['initials' => 'DS', 'name' => 'David Setyo', 'handle' => '@david_prop', 'tag' => 'Prop Funded', 'accent' => 'from-[#34d399] to-[#10b981]', 'body' => 'Tracking my funded and challenge accounts in one place finally gave me a real picture of my edge.'],
            ['initials' => 'RK', 'name' => 'Raka Pratama', 'handle' => '@raka_xau', 'tag' => 'XAUUSD', 'accent' => 'from-[#7c6aff] to-[#aac4ff]', 'body' => 'Spotting my worst trading days on the calendar heatmap saved me from blowing two evaluations.'],
            ['initials' => 'AN', 'name' => 'Alya Nadia', 'handle' => '@alya_fx', 'tag' => 'FX Swing', 'accent' => 'from-[#f87171] to-[#7c6aff]', 'body' => 'Tagging my mood after every close cut my revenge trades by half in the first month.'],
            ['initials' => 'BM', 'name' => 'Bima Mahendra', 'handle' => '@bima_es', 'tag' => 'Futures', 'accent' => 'from-[#3D63FF] to-[#34d399]', 'body' => 'One-click CSV import brought my entire 6-month history in seconds. Zero spreadsheet pain.'],
            ['initials' => 'KR', 'name' => 'Kevin Rey', 'handle' => '@kev_btc', 'tag' => 'Crypto Perps', 'accent' => 'from-[#aac4ff] to-[#3D63FF]', 'body' => 'Before and after chart proof keeps me honest. Best dark liquid-glass journal I have used.'],
        ];
        $marqueeCols = [
            ['reverse' => false, 'duration' => '30s', 'items' => array_slice($traderReviews, 0, 4)],
            ['reverse' => true,  'duration' => '34s', 'items' => array_slice($traderReviews, 2, 4)],
            ['reverse' => false, 'duration' => '28s', 'items' => [$traderReviews[4], $traderReviews[5], $traderReviews[0], $traderReviews[1]]],
            ['reverse' => true,  'duration' => '36s', 'items' => [$traderReviews[1], $traderReviews[3], $traderReviews[5], $traderReviews[2]]],
        ];
    @endphp
    <section id="numbers" class="relative z-10 mx-auto max-w-[1200px] px-5 sm:px-8 pt-10 sm:pt-20 pb-16 sm:pb-28">
        {{-- Subtle Refractive Glow Behind Review Glass Stage --}}
        <div class="pointer-events-none absolute right-6 top-1/2 -translate-y-1/2 w-[18rem] sm:w-[30rem] h-[14rem] sm:h-[22rem] rounded-full bg-gradient-to-tr from-[var(--color-cobalt)]/25 via-[var(--color-violet)]/22 to-[var(--color-win)]/20 blur-[95px] z-0" aria-hidden="true"></div>

        <div class="relative z-10 grid w-full grid-cols-1 items-center gap-8 sm:gap-10 lg:gap-12 lg:grid-cols-12">
            {{-- Left Editorial Statement --}}
            <div data-reveal class="min-w-0 lg:col-span-5">
                <span class="liquid-badge inline-flex items-center gap-2 rounded-full px-3.5 py-1 text-xs font-medium text-[var(--color-win)] mb-3"
                      style="--badge-tint: rgba(52, 211, 153, 0.14); --badge-rim: rgba(52, 211, 153, 0.32);">
                    <i class="ph-fill ph-star text-[11px]"></i>
                    <span>Trader Reviews</span>
                </span>
                <h2 class="heading-editorial text-white">
                    Built for traders<br>
                    who keep receipts.
                </h2>
                <p class="mt-3 sm:mt-5 text-[14.5px] sm:text-[17px] leading-[1.6] text-white/65">
                    Real notes from futures, gold, and prop traders who turned chart screenshots into repeatable discipline.
                </p>
            </div>

            {{-- Right: 3D Perspective Vertical Liquid Glass Marquee Stage (Responsive Mobile & Desktop) --}}
            <div data-reveal style="--delay: 80ms;" class="min-w-0 w-full lg:col-span-7">
                <div class="liquid-glass relative h-[310px] sm:h-[430px] w-full overflow-hidden rounded-[26px] sm:rounded-[44px]"
                     style="perspective: 300px;">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="marquee-3d-plane flex flex-row items-center gap-2.5 sm:gap-3.5">
                        @foreach($marqueeCols as $idx => $col)
                            <div class="marquee-col {{ $idx >= 2 ? 'hidden sm:flex' : 'flex' }} flex-col overflow-hidden [--gap:0.7rem] sm:[--gap:0.85rem]"
                                 style="--duration: {{ $col['duration'] }}; gap: var(--gap);">
                                @for($r = 0; $r < 2; $r++)
                                    <div class="marquee-track-v {{ $col['reverse'] ? 'is-reverse' : '' }}" aria-hidden="{{ $r > 0 ? 'true' : 'false' }}">
                                        @foreach($col['items'] as $review)
                                            <figure class="w-[154px] sm:w-[214px] rounded-[18px] sm:rounded-[20px] border border-white/[0.14] bg-[#0e1424]/95 p-3 sm:p-3.5 shadow-[0_10px_24px_rgba(0,0,0,0.4),inset_0_1px_0_rgba(255,255,255,0.20)]">
                                                <div class="flex items-center gap-2 sm:gap-2.5">
                                                    <span class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-full bg-gradient-to-br {{ $review['accent'] }} text-[10px] sm:text-[11px] font-semibold text-white shadow-sm">
                                                        {{ $review['initials'] }}
                                                    </span>
                                                    <div class="min-w-0 flex-1">
                                                        <figcaption class="flex items-center gap-1 text-[11.5px] sm:text-[12.5px] font-medium text-white truncate">
                                                            <span class="truncate">{{ $review['name'] }}</span>
                                                        </figcaption>
                                                        <p class="text-[9.5px] sm:text-[10.5px] text-white/50 truncate">{{ $review['handle'] }} · <span class="text-[var(--color-primary)]">{{ $review['tag'] }}</span></p>
                                                    </div>
                                                </div>
                                                <blockquote class="mt-2 sm:mt-2.5 text-[11px] sm:text-[12px] leading-[1.45] sm:leading-[1.48] text-white/80">
                                                    “{{ $review['body'] }}”
                                                </blockquote>
                                            </figure>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        @endforeach
                        </div>
                    </div>

                    {{-- 4-Edge Refractive Fade Masks --}}
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1/4 bg-gradient-to-b from-[#0b0d12]/95 via-[#0b0d12]/40 to-transparent z-10"></div>
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-[#0b0d12]/95 via-[#0b0d12]/40 to-transparent z-10"></div>
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-1/6 sm:w-1/5 bg-gradient-to-r from-[#0b0d12]/90 to-transparent z-10"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-1/6 sm:w-1/5 bg-gradient-to-l from-[#0b0d12]/90 to-transparent z-10"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── 5. FULL-BLEED CLOSING CTA BAND ("Ready when you are!" AT VERY BOTTOM) ─ --}}
    <section id="ready" class="relative z-10 mt-4 sm:mt-12">
        {{-- Animated Multi-Layer Liquid Ocean Wave Transition Border --}}
        <div class="pointer-events-none -mb-1 overflow-hidden leading-none" aria-hidden="true">
            <svg viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto" class="w-full h-14 sm:h-24">
                <defs>
                    <path id="readyWavePath" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"/>
                </defs>
                <g class="ready-waves">
                    <use href="#readyWavePath" x="48" y="0" fill="#34d399" fill-opacity="0.28"/>
                    <use href="#readyWavePath" x="48" y="3" fill="#7c6aff" fill-opacity="0.36"/>
                    <use href="#readyWavePath" x="48" y="5" fill="#aac4ff" fill-opacity="0.24"/>
                    <use href="#readyWavePath" x="48" y="7" fill="#3D63FF"/>
                </g>
            </svg>
        </div>

        <div class="liquid-band-cobalt px-5 sm:px-8 pt-12 sm:pt-24 pb-9 sm:pb-14 text-center">
            <div class="mx-auto max-w-[1200px]">
                <h2 data-reveal class="display-cta mx-auto max-w-4xl text-white">
                    Ready when<br>you are!
                </h2>

                <div data-reveal style="--delay: 140ms;" class="mt-7 sm:mt-9">
                    <a href="{{ route('register') }}"
                       class="pill-btn pill-btn-light group inline-flex h-12 items-center gap-3 pl-6 pr-[5px] text-[15px] font-medium text-[var(--color-canvas)]">
                        <span>Get started free</span>
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[var(--color-win)] text-[var(--color-canvas)] transition-transform duration-300 group-hover:translate-x-0.5">
                            <i class="ph-bold ph-arrow-right text-xs"></i>
                        </span>
                    </a>
                </div>

                {{-- Integrated Footer Bar --}}
                <footer class="mt-12 sm:mt-16 flex flex-col items-center justify-between gap-4 border-t border-white/15 pt-7 sm:flex-row text-white/85">
                    <a href="/" class="flex items-center gap-2.5 text-[15px] font-medium text-white">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-white/15 text-white">
                            <i class="ph-bold ph-pulse text-xs"></i>
                        </span>
                        <span>NeverMC</span>
                    </a>
                    <div class="flex flex-wrap items-center justify-center gap-5 sm:gap-7 text-[14px]">
                        <a href="#features" class="transition hover:text-white">Features</a>
                        <a href="#accounts" class="transition hover:text-white">Accounts</a>
                        <a href="#numbers" class="transition hover:text-white">Reviews</a>
                        <a href="{{ route('login') }}" class="transition hover:text-white">Sign in</a>
                    </div>
                    <p class="text-xs text-white/70">Built for traders who keep receipts.</p>
                </footer>
            </div>
        </div>
    </section>

    <script>
        function toggleLandingMenu(force) {
            const menu = document.getElementById('landingMobileMenu');
            const btn = document.getElementById('mobileMenuBtn');
            const icon = document.getElementById('mobileMenuIcon');
            if (!menu) return;

            const shouldOpen = typeof force === 'boolean' ? force : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !shouldOpen);
            if (btn) btn.setAttribute('aria-expanded', String(shouldOpen));
            if (icon) {
                icon.classList.toggle('ph-list', !shouldOpen);
                icon.classList.toggle('ph-x', shouldOpen);
            }
        }

        // Close mobile menu when clicking outside or pressing Escape
        document.addEventListener('click', (e) => {
            const header = document.getElementById('landingHeader');
            const menu = document.getElementById('landingMobileMenu');
            if (header && menu && !menu.classList.contains('hidden') && !header.contains(e.target)) {
                toggleLandingMenu(false);
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleLandingMenu(false);
        });

        // Scroll Reveal + Frame-to-Glass Morph Observer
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
            }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });
            items.forEach(el => io.observe(el));
        })();

        // Cursor-Tracking Specular Reflection + 3D Perspective Tilt (Desktop Mouse Only — Zero Overhead on iOS Touch)
        (function () {
            const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!isFinePointer) return;

            document.addEventListener('pointermove', (e) => {
                if (e.pointerType !== 'mouse') return;
                const card = e.target.closest('.liquid-glass');
                if (!card) return;
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
                card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
                if (!prefersReduced && card.hasAttribute('data-tilt')) {
                    const rx = ((0.5 - py) * 5).toFixed(2);
                    const ry = ((px - 0.5) * 5).toFixed(2);
                    card.style.setProperty('--rx', rx + 'deg');
                    card.style.setProperty('--ry', ry + 'deg');
                }
            }, { passive: true });

            document.addEventListener('pointerout', (e) => {
                const card = e.target.closest('.liquid-glass[data-tilt]');
                if (card && !card.contains(e.relatedTarget)) {
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                }
            });
        })();

        // Travelling Glass Lens (Desktop Nav Scroll-Spy + Feature Chapter Bar)
        (function () {
            function moveLens(container, target) {
                const lens = container?.querySelector('.glass-lens-pill');
                if (!lens || !target) return;
                const cRect = container.getBoundingClientRect();
                const tRect = target.getBoundingClientRect();
                lens.style.opacity = '1';
                lens.style.width = tRect.width + 'px';
                lens.style.transform = `translate3d(${tRect.left - cRect.left}px, 0, 0)`;
            }

            // Feature Chapter Bar
            const chapterBar = document.getElementById('featureChapterTabs');
            if (chapterBar) {
                const tabs = chapterBar.querySelectorAll('[data-glass-tab]');
                const setChapter = (tab) => {
                    tabs.forEach(t => {
                        t.removeAttribute('data-active');
                        t.classList.remove('text-white');
                        t.classList.add('text-white/70');
                    });
                    tab.setAttribute('data-active', 'true');
                    tab.classList.remove('text-white/70');
                    tab.classList.add('text-white');
                    moveLens(chapterBar, tab);
                };

                const initial = chapterBar.querySelector('[data-active="true"]');
                if (initial) requestAnimationFrame(() => moveLens(chapterBar, initial));

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => {
                        setChapter(tab);
                        const targetEl = document.getElementById(tab.dataset.jump);
                        if (targetEl) {
                            targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            targetEl.classList.remove('feature-spotlight');
                            void targetEl.offsetWidth;
                            targetEl.classList.add('feature-spotlight');
                        }
                    });
                });

                window.addEventListener('resize', () => {
                    const active = chapterBar.querySelector('[data-active="true"]');
                    if (active) moveLens(chapterBar, active);
                });
            }

            // Desktop Nav Travelling Lens + Scroll Spy
            const navTabs = document.getElementById('desktopNavTabs');
            if (navTabs) {
                const links = navTabs.querySelectorAll('[data-glass-tab]');
                links.forEach((link) => {
                    link.addEventListener('pointerenter', () => moveLens(navTabs, link));
                });

                const sections = ['features', 'accounts', 'numbers', 'ready']
                    .map(id => document.getElementById(id))
                    .filter(Boolean);

                const spy = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const match = navTabs.querySelector(`[data-section="${entry.target.id}"]`);
                        if (match) moveLens(navTabs, match);
                    });
                }, { rootMargin: '-35% 0px -55% 0px' });
                sections.forEach(s => spy.observe(s));
            }
        })();

        // Top Liquid Scroll Progress Bar
        (function () {
            const bar = document.getElementById('scrollProgressBar');
            if (!bar) return;
            let ticking = false;
            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => {
                    const max = document.documentElement.scrollHeight - window.innerHeight;
                    const pct = max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0;
                    bar.style.width = pct.toFixed(2) + '%';
                    ticking = false;
                });
            }, { passive: true });
        })();

        // Magnetic Hover & Gel-Pull Spring Physics (Desktop Mouse Only — Never Blocks Mobile Taps)
        (function () {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            let activeEl = null, startX = 0, startY = 0;

            document.addEventListener('pointermove', (e) => {
                const hoverBtn = e.target.closest('.pill-btn');
                if (hoverBtn && !activeEl) {
                    const r = hoverBtn.getBoundingClientRect();
                    const dx = Math.max(-3.5, Math.min(3.5, (e.clientX - (r.left + r.width / 2)) * 0.08));
                    const dy = Math.max(-2.5, Math.min(2.5, (e.clientY - (r.top + r.height / 2)) * 0.10));
                    hoverBtn.style.setProperty('--pull-x', dx.toFixed(2) + 'px');
                    hoverBtn.style.setProperty('--pull-y', dy.toFixed(2) + 'px');
                }
                if (activeEl) {
                    const dx = Math.max(-5, Math.min(5, (e.clientX - startX) * 0.18));
                    const dy = Math.max(-4, Math.min(4, (e.clientY - startY) * 0.18));
                    activeEl.style.setProperty('--pull-x', dx.toFixed(2) + 'px');
                    activeEl.style.setProperty('--pull-y', dy.toFixed(2) + 'px');
                }
            }, { passive: true });

            document.addEventListener('pointerout', (e) => {
                const btn = e.target.closest('.pill-btn');
                if (btn && !btn.contains(e.relatedTarget) && btn !== activeEl) {
                    btn.style.setProperty('--pull-x', '0px');
                    btn.style.setProperty('--pull-y', '0px');
                }
            });

            document.addEventListener('pointerdown', (e) => {
                const el = e.target.closest('.pill-btn');
                if (!el) return;
                activeEl = el;
                startX = e.clientX;
                startY = e.clientY;
            });

            const release = () => {
                if (!activeEl) return;
                activeEl.style.setProperty('--pull-x', '0px');
                activeEl.style.setProperty('--pull-y', '0px');
                activeEl = null;
            };
            document.addEventListener('pointerup', release);
            document.addEventListener('pointercancel', release);
        })();
    </script>
</body>
</html>
