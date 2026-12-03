@extends('layouts.auth')
@section('title', 'Sign In')

@section('showcase-glow')
<div class="showcase-glow-anim pointer-events-none absolute -top-24 left-1/2 h-[340px] w-[520px] rounded-full bg-[#34d399]/[0.12] blur-[120px]" aria-hidden="true"></div>
@endsection

@section('showcase-tagline', 'Welcome back — pick up right where your last session closed.')

@section('showcase-title')
Review<br>your trades
@endsection

@section('showcase-phone')
<div data-auth-phone class="phone-float-right -mb-14 w-[280px] xl:w-[300px] rounded-[42px] border-[5px] border-[#252c3f] bg-[#0b0d12] p-3 shadow-[0_30px_80px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.18)]">
    {{-- Dynamic Island --}}
    <div class="mx-auto mb-3 h-5 w-24 rounded-full bg-black"></div>

    {{-- Phone Inner Screen: Session Summary + Recent Executions --}}
    <div class="rounded-[28px] bg-[#101420] border border-white/[0.07] p-4">
        <div class="flex items-center justify-between text-[10px] text-white/45">
            <span>Today's Session</span>
            <span class="inline-flex items-center gap-1 rounded-full bg-[#34d399]/15 px-2 py-0.5 text-[9px] font-medium text-[#34d399]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#34d399] animate-pulse"></span>
                <span>4 Win Streak</span>
            </span>
        </div>
        <p class="mt-1.5 text-[26px] font-semibold font-mono tnum tracking-tight text-[#34d399]">
            +$640<span class="text-sm text-[#34d399]/55">.00</span>
        </p>

        {{-- Animated Equity Sparkline --}}
        <svg viewBox="0 0 220 46" class="mt-3 h-10 w-full overflow-visible">
            <defs>
                <linearGradient id="loginSpark" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#34d399" stop-opacity="0.28"/>
                    <stop offset="100%" stop-color="#34d399" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path d="M0,40 C40,36 70,22 105,26 C145,30 175,10 220,4 L220,46 L0,46 Z" fill="url(#loginSpark)"/>
            <path class="spark-draw" d="M0,40 C40,36 70,22 105,26 C145,30 175,10 220,4" fill="none" stroke="#34d399" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
    </div>

    {{-- Staggered Recent Trade Log Rows --}}
    <div class="mt-2.5 space-y-1.5 pb-4">
        <div class="trade-row-anim flex items-center justify-between rounded-2xl border border-white/[0.07] bg-white/[0.03] px-3 py-2.5" style="--d:0.45s;">
            <div class="flex items-center gap-2">
                <span class="rounded-md bg-[#34d399]/15 px-1.5 py-0.5 text-[8px] font-semibold text-[#34d399]">LONG</span>
                <span class="text-[11px] font-medium text-white">NQ</span>
            </div>
            <span class="text-[11px] font-mono font-medium text-[#34d399]">+$420.00</span>
        </div>
        <div class="trade-row-anim flex items-center justify-between rounded-2xl border border-white/[0.07] bg-white/[0.03] px-3 py-2.5" style="--d:0.58s;">
            <div class="flex items-center gap-2">
                <span class="rounded-md bg-[#34d399]/15 px-1.5 py-0.5 text-[8px] font-semibold text-[#34d399]">LONG</span>
                <span class="text-[11px] font-medium text-white">XAUUSD</span>
            </div>
            <span class="text-[11px] font-mono font-medium text-[#34d399]">+$290.00</span>
        </div>
        <div class="trade-row-anim flex items-center justify-between rounded-2xl border border-white/[0.07] bg-white/[0.03] px-3 py-2.5" style="--d:0.71s;">
            <div class="flex items-center gap-2">
                <span class="rounded-md bg-[#f87171]/15 px-1.5 py-0.5 text-[8px] font-semibold text-[#f87171]">SHORT</span>
                <span class="text-[11px] font-medium text-white">EURUSD</span>
            </div>
            <span class="text-[11px] font-mono font-medium text-[#f87171]">-$70.00</span>
        </div>
    </div>
</div>
@endsection

@section('top-action')
<a href="{{ route('register') }}"
   class="inline-flex items-center gap-1.5 text-[13px] font-medium text-white/65 transition hover:text-white">
    <i class="ph ph-user-plus text-base"></i>
    <span>Sign Up</span>
</a>
@endsection

@section('content')
<div>
    <h1 class="text-[32px] sm:text-[36px] font-medium tracking-[-0.035em] text-white mb-7">Sign In</h1>

    @if($errors->any())
    <div class="mb-5 flex items-center gap-2 rounded-full border border-[#f87171]/35 bg-[#f87171]/10 px-4 py-2.5 text-xs text-[#f87171]">
        <i class="ph-bold ph-warning-circle text-sm shrink-0"></i>
        <span>{{ $errors->first() }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="sr-only">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="auth-pill-input w-full rounded-full px-5 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Email">
        </div>

        <div class="relative">
            <label for="password" class="sr-only">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="auth-pill-input w-full rounded-full pl-5 pr-12 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Password">
            <button type="button" onclick="togglePassword('password', 'loginPwdIcon')" aria-label="Toggle password visibility"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 transition hover:text-white/80">
                <i id="loginPwdIcon" class="ph ph-eye-slash text-lg"></i>
            </button>
        </div>

        <div class="flex items-center justify-between px-2 pt-0.5">
            <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                <input type="checkbox" name="remember" id="remember"
                       class="h-3.5 w-3.5 rounded border-white/20 bg-white/10 accent-[#3D63FF]">
                <span class="text-xs text-white/50">Remember me</span>
            </label>
            <a href="{{ route('register') }}" class="text-xs font-medium text-[#aac4ff] transition hover:text-white">
                Create account
            </a>
        </div>

        <button type="submit"
                class="auth-pill-cta mt-3 flex h-12 w-full items-center justify-center gap-2 rounded-full text-sm font-medium text-white">
            <i class="ph-bold ph-sign-in text-base"></i>
            <span>Sign In</span>
        </button>
    </form>
</div>
@endsection
