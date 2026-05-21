@props([
    'variant' => 'success',
    'message' => null,
])

@if ($message || $slot->isNotEmpty())
    <x-ui.alert :variant="$variant" {{ $attributes }}>
        <div class="flex items-start gap-3">
            <x-tabler-bell class="mt-0.5 size-4 shrink-0" />
            <div class="min-w-0 break-words">{{ $message ?? $slot }}</div>
        </div>
    </x-ui.alert>
@endif
