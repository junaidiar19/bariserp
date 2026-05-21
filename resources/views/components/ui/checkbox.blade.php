@props([
    'name',
    'label' => null,
    'value' => '1',
    'checked' => false,
])

<label class="group inline-flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
    <span class="relative">
        <input
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($checked || old($name))
            {{ $attributes->except(['class'])->merge(['class' => 'peer sr-only']) }}
        >
        <span class="inline-flex h-5 w-9 items-center rounded-full border border-slate-200 bg-white transition peer-checked:border-[#513FF8]/30 peer-checked:bg-[#f1efff] dark:border-slate-700 dark:bg-slate-950 dark:peer-checked:border-[#513FF8]/50 dark:peer-checked:bg-[#513FF8]/20"></span>
        <span class="absolute left-[2px] top-[2px] h-4 w-4 rounded-full bg-slate-300 transition peer-checked:translate-x-4 peer-checked:bg-[#513FF8] dark:bg-slate-600 dark:peer-checked:bg-[#bdb6ff]"></span>
    </span>
    <span class="transition group-hover:text-slate-800 dark:group-hover:text-slate-100">{{ $label ?? $slot }}</span>
</label>
