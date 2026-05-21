@props([
    'label',
    'value',
    'icon' => 'tabler-chart-bar',
    'accent' => 'primary',
    'trend' => null,
    'period' => null,
])

@php
    $accents = [
        'primary' => 'bg-[#f1efff] text-[#513FF8] dark:bg-[#513FF8]/15 dark:text-[#bdb6ff]',
        'green' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300',
        'orange' => 'bg-orange-50 text-orange-600 dark:bg-orange-950 dark:text-orange-300',
        'rose' => 'bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-300',
        'sky' => 'bg-sky-50 text-sky-600 dark:bg-sky-950 dark:text-sky-300',
    ];
@endphp

<article {{ $attributes->merge(['class' => 'rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="flex items-center gap-4">
        <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-lg {{ $accents[$accent] ?? $accents['primary'] }}">
            <x-dynamic-component :component="$icon" class="size-6" />
        </span>
        <div class="min-w-0 flex-1">
            <div class="truncate text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $label }}</div>
            <div class="mt-1 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">{{ $value }}</div>
        </div>
        <button type="button" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-slate-300 transition hover:bg-slate-100 hover:text-slate-500 dark:hover:bg-slate-800">
            <x-tabler-dots-vertical class="size-5" />
        </button>
    </div>

    @if ($trend || $period)
        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
            @if ($trend)
                <span class="inline-flex items-center gap-1 font-semibold text-emerald-600 dark:text-emerald-400">
                    <x-tabler-arrow-up class="size-3.5" />
                    {{ $trend }}
                </span>
            @endif
            @if ($period)
                <span class="text-slate-400">{{ $period }}</span>
            @endif
        </div>
    @endif
</article>
