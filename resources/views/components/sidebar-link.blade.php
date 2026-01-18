@props(['active', 'href', 'icon'])

@php
    $classes =
        $active ?? false
            ? 'flex items-center gap-3 px-3 py-2.5 transition-all duration-200 group rounded-xl bg-rose-700 text-white shadow-lg shadow-orange-600/20'
            : 'flex items-center gap-3 px-3 py-2.5 transition-all duration-200 group rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white';

    $iconClasses = $active ?? false ? 'w-5 h-5 text-white' : 'w-5 h-5 text-slate-500 group-hover:text-white';
@endphp

<a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
    <svg class="{{ $iconClasses }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        @if ($icon === 'dashboard')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
        @elseif($icon === 'transaction')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        @elseif($icon === 'users' || $icon === 'member')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        @elseif($icon === 'statistic')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        @elseif($icon === 'voucher')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
        @elseif($icon === 'attendance')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6v6l4 2M12 22a10 10 0 100-20 10 10 0 000 20z" />
        @elseif($icon === 'page-attendance')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4M16 21H8a2 2 0 01-2-2V7a2 2 0 012-2h1m6 0h1a2 2 0 012 2v12a2 2 0 01-2 2M9 3h6a1 1 0 011 1v2H8V4a1 1 0 011-1z" />
        @else
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        @endif
    </svg>
    <span class="font-medium">{{ $slot }}</span>
</a>
