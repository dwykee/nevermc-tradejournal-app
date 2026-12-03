@extends('layouts.app')
@section('title', 'Trade Calendar')
@section('page-title', 'Trades')

@section('content')
<div class="max-w-6xl mx-auto px-0 sm:px-2 lg:px-6 py-2 sm:py-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold text-white">Trades</h1>
            <p class="text-xs sm:text-sm text-white/50 mt-1">Manage and review all your trades.</p>
        </div>
        <a href="{{ route('trades.create') }}"
           class="inline-flex items-center justify-center liquid-btn-primary text-white text-xs font-medium px-4 py-2.5 sm:py-2 rounded-xl transition w-full sm:w-auto">
            + Add Trade
        </a>
    </div>

    {{-- Tabs --}}
    <div data-glass-tabs class="inline-flex items-center gap-1 mb-5 sm:mb-6 p-1 rounded-xl liquid-glass-subtle overflow-x-auto max-w-full">
        <div class="glass-lens-indicator" aria-hidden="true"></div>
        <a href="{{ route('trades.index') }}" data-glass-tab
           class="relative z-10 px-3.5 py-1.5 text-sm rounded-lg text-white/55 hover:text-white/90 transition-colors whitespace-nowrap">List</a>
        <a href="{{ route('trades.calendar') }}" data-glass-tab data-active="true"
           class="relative z-10 px-3.5 py-1.5 text-sm rounded-lg text-white font-medium whitespace-nowrap">Calendar</a>
        <a href="{{ route('trades.gallery') }}" data-glass-tab
           class="relative z-10 px-3.5 py-1.5 text-sm rounded-lg text-white/55 hover:text-white/90 transition-colors whitespace-nowrap">Gallery</a>
    </div>

    <div class="liquid-glass rounded-2xl p-3.5 sm:p-6">
        @php
            $startOfGrid = $current->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::SUNDAY);
            $endOfGrid   = $current->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SATURDAY);
            $day         = $startOfGrid->copy();
            $prevMonth   = $current->copy()->subMonthNoOverflow()->format('Y-m');
            $nextMonth   = $current->copy()->addMonthNoOverflow()->format('Y-m');
            $monthTotal  = 0;
            foreach ($byDate as $dayTrades) { $monthTotal += $dayTrades->sum('net_pnl'); }
        @endphp

        {{-- Month nav --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div class="flex items-center justify-between sm:justify-start gap-3">
                <h3 class="text-base sm:text-lg font-semibold text-white">{{ $current->format('F Y') }}</h3>
                <span class="text-xs sm:text-sm font-mono font-semibold px-2.5 py-0.5 rounded-lg bg-white/[0.04] border border-white/[0.06] {{ $monthTotal >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                    {{ ($monthTotal >= 0 ? '+' : '') . '$' . number_format($monthTotal, 2) }}
                </span>
            </div>
            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('trades.calendar', ['month' => $prevMonth]) }}"
                   class="liquid-pill px-3 py-1.5 text-xs sm:text-sm text-white/70 hover:text-white rounded-xl">&lsaquo;</a>
                <a href="{{ route('trades.calendar') }}"
                   class="liquid-pill px-3.5 py-1.5 text-xs sm:text-sm text-white/75 hover:text-white rounded-xl font-medium">Today</a>
                <a href="{{ route('trades.calendar', ['month' => $nextMonth]) }}"
                   class="liquid-pill px-3 py-1.5 text-xs sm:text-sm text-white/70 hover:text-white rounded-xl">&rsaquo;</a>
            </div>
        </div>

        {{-- Day-of-week header --}}
        <div class="grid grid-cols-7 gap-1 sm:gap-1.5 mb-1.5">
            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dow)
            <div class="text-center text-[10px] sm:text-xs font-medium text-white/35 py-1">{{ $dow }}</div>
            @endforeach
        </div>

        {{-- Day cells --}}
        <div class="grid grid-cols-7 gap-1 sm:gap-1.5">
            @while($day <= $endOfGrid)
                @php
                    $key       = $day->format('Y-m-d');
                    $dayTrades = $byDate->get($key, collect());
                    $netSum    = $dayTrades->sum('net_pnl');
                    $count     = $dayTrades->count();
                    $inMonth   = $day->isSameMonth($current);
                    $isToday   = $day->isToday();
                    $cellStyle = $inMonth
                        ? ($count > 0
                            ? ($netSum >= 0
                                ? 'bg-emerald-400/[0.06] border-emerald-400/20'
                                : 'bg-red-400/[0.06] border-red-400/20')
                            : 'bg-white/[0.025] border-white/[0.06]')
                        : 'bg-transparent border-white/[0.02] opacity-30';
                @endphp
                <div class="min-h-[54px] sm:min-h-[92px] rounded-xl border p-1 sm:p-2 flex flex-col justify-between transition-colors {{ $cellStyle }}">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] sm:text-xs font-medium {{ $isToday ? 'bg-[#3D63FF] text-white rounded-full w-5 h-5 flex items-center justify-center shadow-xs' : 'text-white/50' }}">{{ $day->day }}</span>
                    </div>
                    @if($count > 0)
                    <div class="mt-1 sm:mt-2 min-w-0">
                        <div class="text-[9px] sm:text-sm font-mono font-semibold truncate {{ $netSum >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ ($netSum >= 0 ? '+' : '') . '$' . number_format($netSum, $netSum == floor($netSum) ? 0 : 2) }}
                        </div>
                        <div class="text-[8px] sm:text-[10px] text-white/35 truncate">
                            <span class="sm:hidden">{{ $count }}t</span>
                            <span class="hidden sm:inline">{{ $count }} {{ \Illuminate\Support\Str::plural('trade', $count) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                @php $day->addDay(); @endphp
            @endwhile
        </div>
    </div>
</div>
@endsection
