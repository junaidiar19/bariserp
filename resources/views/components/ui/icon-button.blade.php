@props([
    'label',
    'type' => 'button',
])

@php
    $classes = trim('inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-[#d8d3ff] hover:bg-[#f4f2ff] hover:text-[#513FF8] focus:outline-none focus:ring-4 focus:ring-[#513FF8]/15 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300 dark:hover:border-[#513FF8]/50 dark:hover:bg-[#513FF8]/15 dark:hover:text-[#d8d4ff] '.$attributes->get('class'));
@endphp

<button
    type="{{ $type }}"
    aria-label="{{ $label }}"
    title="{{ $label }}"
    {{ $attributes->except('class')->merge(['class' => $classes]) }}
>
    {{ $slot }}
</button>
