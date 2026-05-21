@props([
    'label' => __('ui.loading'),
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400']) }}>
    <x-tabler-loader-2 class="size-4 animate-spin" />
    {{ $label }}
</span>
