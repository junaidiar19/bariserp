@props([
    'name',
    'label',
])

<div class="grid gap-2">
    <label for="{{ $name }}" class="text-sm font-medium text-slate-700 dark:text-slate-200">
        {{ $label }}
    </label>

    {{ $slot }}

    @error($name)
        <p class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
    @enderror
</div>
