@props([
    'variant' => 'indigo',
])

@php
    $variants = [
        'indigo' => 'border-[#ded9ff] bg-[#f1efff] text-[#513FF8] dark:border-[#513FF8]/40 dark:bg-[#513FF8]/15 dark:text-[#bdb6ff]',
        'slate' => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300',
        'green' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
        'red' => 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 text-xs font-semibold '.$variants[$variant]]) }}>
    {{ $slot }}
</span>
