@extends('layouts.auth')
@section('title', 'Sign Up')

@section('top-action')
<a href="{{ route('login') }}"
   class="inline-flex items-center gap-1.5 text-[13px] font-medium text-white/65 transition hover:text-white">
    <i class="ph ph-sign-in text-base"></i>
    <span>Sign In</span>
</a>
@endsection

@section('content')
<div>
    <h1 class="text-[32px] sm:text-[36px] font-medium tracking-[-0.035em] text-white mb-7">Sign Up</h1>

    @if($errors->any())
    <div class="mb-5 flex items-center gap-2 rounded-full border border-[#f87171]/35 bg-[#f87171]/10 px-4 py-2.5 text-xs text-[#f87171]">
        <i class="ph-bold ph-warning-circle text-sm shrink-0"></i>
        <span>{{ $errors->first() }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="space-y-3.5">
        @csrf

        <div>
            <label for="name" class="sr-only">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                   class="auth-pill-input w-full rounded-full px-5 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Full name">
        </div>

        <div>
            <label for="email" class="sr-only">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="auth-pill-input w-full rounded-full px-5 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Email">
        </div>

        <div class="relative">
            <label for="password" class="sr-only">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="auth-pill-input w-full rounded-full pl-5 pr-12 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Password (min. 8 characters)">
            <button type="button" onclick="togglePassword('password', 'regPwdIcon')" aria-label="Toggle password visibility"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 transition hover:text-white/80">
                <i id="regPwdIcon" class="ph ph-eye-slash text-lg"></i>
            </button>
        </div>

        <div class="relative">
            <label for="password_confirmation" class="sr-only">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="auth-pill-input w-full rounded-full pl-5 pr-12 py-3.5 text-sm text-white placeholder-white/35"
                   placeholder="Confirm password">
            <button type="button" onclick="togglePassword('password_confirmation', 'regConfirmIcon')" aria-label="Toggle confirm password visibility"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40 transition hover:text-white/80">
                <i id="regConfirmIcon" class="ph ph-eye-slash text-lg"></i>
            </button>
        </div>

        <button type="submit"
                class="auth-pill-cta mt-4 flex h-12 w-full items-center justify-center gap-2 rounded-full text-sm font-medium text-white">
            <i class="ph-bold ph-user-plus text-base"></i>
            <span>Create Account</span>
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-white/45">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-[#aac4ff] transition hover:text-white">Sign In</a>
    </p>
</div>
@endsection
