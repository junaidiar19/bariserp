@props(['name', 'type' => 'text'])

<input id="{{ $attributes->get('id', $name) }}" name="{{ $name }}" type="{{ $type }}"
    {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-950 outline-none transition placeholder:text-slate-400 focus:border-[#513FF8]/60 focus:ring-4 focus:ring-[#513FF8]/15 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-[#513FF8]/70']) }}>
