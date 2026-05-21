@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4 focus:ring-[#513FF8]/15 disabled:pointer-events-none disabled:opacity-60';
    $variants = [
        'primary' => 'bg-[#513FF8] text-white hover:bg-[#4533ea]',
        'secondary' => 'border border-slate-200 bg-white text-slate-700 hover:border-[#d8d3ff] hover:bg-[#f4f2ff] hover:text-[#513FF8] dark:border-slate-800 dark:bg-slate-950 dark:text-slate-200 dark:hover:border-[#513FF8]/50 dark:hover:bg-[#513FF8]/15 dark:hover:text-[#d8d4ff]',
        'ghost' => 'text-slate-600 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$variants[$variant]}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$variants[$variant]}"]) }}>
        {{ $slot }}
    </button>
@endif
