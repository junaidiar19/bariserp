@props([
    'variant' => 'info',
])

@php
    $variants = [
        'info' => 'border-[#ded9ff] bg-[#f1efff] text-[#3d2fc6] dark:border-[#513FF8]/40 dark:bg-[#513FF8]/15 dark:text-[#d8d4ff]',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-200',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg border px-3 py-2.5 text-sm '.$variants[$variant]]) }}>
    {{ $slot }}
</div>
