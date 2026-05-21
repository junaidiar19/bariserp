@props([
    'label' => '',
    'loadingLabel' => __('ui.loading'),
    'icon' => 'tabler-check',
    'loadingIcon' => 'tabler-loader-2',
    'variant' => 'primary',
    'type' => 'submit',
])

<x-ui.button :type="$type" :variant="$variant" {{ $attributes }}>
    <span data-loading-hide class="inline-flex items-center gap-2">
        <x-dynamic-component :component="$icon" class="size-4" />
        {{ $label }}
    </span>
    <span data-loading-show hidden class="items-center gap-2">
        <x-dynamic-component :component="$loadingIcon" class="size-4 animate-spin" />
        {{ $loadingLabel }}
    </span>
</x-ui.button>
