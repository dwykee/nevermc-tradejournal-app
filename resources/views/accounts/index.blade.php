@extends('layouts.app')

@section('title', 'Accounts')
@section('page-title', 'Accounts')

@section('content')

<div class="max-w-6xl mx-auto px-0 sm:px-2 lg:px-6 py-2 sm:py-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 sm:mb-6">

        <div>
            <h1 class="text-xl sm:text-2xl font-semibold text-white">
                Accounts
            </h1>

            <p class="text-xs sm:text-sm text-white/50 mt-1">
                Manage funded, challenge and personal trading accounts.
            </p>
        </div>

        <a href="{{ route('accounts.create') }}"
           class="inline-flex items-center justify-center liquid-btn-primary text-white text-xs font-medium px-4 py-2.5 sm:py-2 rounded-xl transition w-full sm:w-auto shrink-0">
            + New Account
        </a>

    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-5">

        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">
                Total Accounts
            </p>

            <h2 class="text-xl sm:text-2xl font-semibold text-white mt-1.5 sm:mt-2">
                {{ $accounts->count() }}
            </h2>
        </div>

        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">
                Funded
            </p>

            <h2 class="text-xl sm:text-2xl font-semibold text-emerald-400 mt-1.5 sm:mt-2">
                {{ $accounts->where('type', 'funded')->count() }}
            </h2>
        </div>

        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">
                Challenge
            </p>

            <h2 class="text-xl sm:text-2xl font-semibold text-blue-400 mt-1.5 sm:mt-2">
                {{ $accounts->where('type', 'challenge')->count() }}
            </h2>
        </div>

        <div class="stat-card liquid-glass rounded-2xl p-3.5 sm:p-4">
            <p class="text-[10px] uppercase tracking-[0.15em] text-white/45">
                Balance
            </p>

            <h2 class="text-xl sm:text-2xl font-semibold text-white mt-1.5 sm:mt-2 truncate">
                ${{ number_format($accounts->sum(fn($a) => $a->starting_balance + $a->trades()->sum('net_pnl')), 2) }}
            </h2>
        </div>

    </div>

    {{-- Table --}}
    <div class="liquid-glass rounded-2xl overflow-hidden">

        <div class="px-4 sm:px-5 py-3.5 border-b border-white/[0.08]">

            <h3 class="text-sm font-medium text-white">
                Trading Accounts
            </h3>

            <p class="text-xs text-white/40 mt-1">
                All connected and manually tracked accounts.
            </p>

        </div>

        @if($accounts->count() > 0)

            {{-- Mobile Card List --}}
            <div class="md:hidden divide-y divide-white/[0.04]">
                @foreach($accounts as $account)
                    @php
                        $netPnl = $account->trades()->sum('net_pnl');
                        $liveBalance = $account->starting_balance + $netPnl;
                    @endphp
                    <div class="px-4 py-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-white truncate">{{ $account->name }}</p>
                                <p class="text-xs text-white/45 mt-0.5">{{ ucfirst($account->type) }}</p>
                            </div>
                            <span class="bg-emerald-500/10 text-emerald-400 text-[10px] px-2 py-0.5 rounded-md shrink-0">
                                Active
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2 mt-2.5 pt-2.5 border-t border-white/[0.04] text-xs font-mono">
                            <span class="text-white/70">Bal: <strong class="text-white">${{ number_format($liveBalance, 2) }}</strong></span>
                            <span class="{{ $netPnl >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $netPnl >= 0 ? '+' : '-' }}${{ number_format(abs($netPnl), 2) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="border-b border-white/[0.06]">

                            <th class="px-5 py-3 text-left text-[11px] uppercase tracking-wider text-white/40">
                                Name
                            </th>

                            <th class="px-5 py-3 text-left text-[11px] uppercase tracking-wider text-white/40">
                                Type
                            </th>

                            <th class="px-5 py-3 text-left text-[11px] uppercase tracking-wider text-white/40">
                                Balance
                            </th>

                            <th class="px-5 py-3 text-left text-[11px] uppercase tracking-wider text-white/40">
                                Net P&L
                            </th>

                            <th class="px-5 py-3 text-left text-[11px] uppercase tracking-wider text-white/40">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($accounts as $account)

                            @php
                                $netPnl = $account->trades()->sum('net_pnl');
                                $liveBalance = $account->starting_balance + $netPnl;
                            @endphp

                            <tr class="border-b border-white/[0.04] hover:bg-white/[0.02] transition">

                                <td class="px-5 py-4 text-sm text-white">
                                    {{ $account->name }}
                                </td>

                                <td class="px-5 py-4 text-sm text-white/60">
                                    {{ ucfirst($account->type) }}
                                </td>

                                <td class="px-5 py-4 text-sm text-white">
                                    ${{ number_format($liveBalance, 2) }}
                                </td>

                                <td class="px-5 py-4 text-sm {{ $netPnl >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $netPnl >= 0 ? '+' : '-' }}${{ number_format(abs($netPnl), 2) }}
                                </td>

                                <td class="px-5 py-4">

                                    <span class="bg-emerald-500/10 text-emerald-400 text-[11px] px-2 py-1 rounded-md">
                                        Active
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- Empty state --}}
            <div class="py-10 px-6 text-center">

                <div
                    class="w-12 h-12 mx-auto rounded-xl bg-blue-500/10 flex items-center justify-center mb-4">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-blue-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M17 9V7a5 5 0 00-10 0v2m-2 0h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8a2 2 0 012-2z"/>

                    </svg>

                </div>

                <h2 class="text-lg font-semibold text-white">
                    No accounts yet
                </h2>

                <p class="text-sm text-white/50 mt-2 max-w-sm mx-auto">
                    Create your first funded, challenge or personal trading account
                    to start tracking performance.
                </p>

                <div class="flex justify-center mt-5">
                    <a href="{{ route('accounts.create') }}"
                       class="liquid-btn-primary text-white text-sm font-medium px-5 py-2.5 rounded-xl transition">
                        + Create First Account
                    </a>
                </div>

            </div>

        @endif

    </div>

</div>

@endsection