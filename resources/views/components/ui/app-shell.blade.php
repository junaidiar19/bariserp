@props([
    'title' => __('ui.dashboard'),
    'subtitle' => null,
])

@php
    $navigation = [
        ['label' => __('ui.dashboard'), 'icon' => 'tabler-layout-dashboard', 'href' => route('central.dashboard'), 'active' => request()->routeIs('central.dashboard')],
        ['label' => __('ui.tenants'), 'icon' => 'tabler-building', 'href' => '#', 'active' => false],
        ['label' => __('ui.users'), 'icon' => 'tabler-users-group', 'href' => '#', 'active' => false],
        ['label' => __('ui.queues'), 'icon' => 'tabler-stack-2', 'href' => url('/horizon'), 'active' => false],
        ['label' => __('ui.logs'), 'icon' => 'tabler-file-analytics', 'href' => url('/log-viewer'), 'active' => false],
        ['label' => __('ui.settings'), 'icon' => 'tabler-settings', 'href' => '#', 'active' => false],
    ];
@endphp

<div class="min-h-screen bg-[#F7F7FB] text-slate-950 dark:bg-slate-950 dark:text-slate-100">
    <div class="fixed inset-0 z-30 hidden bg-slate-950/30 body-sidebar-open:block lg:hidden" onclick="window.barisErp.closeMobileSidebar()"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition duration-200 body-sidebar-open:translate-x-0 dark:border-slate-800 dark:bg-slate-950 lg:translate-x-0 lg:body-sidebar-collapsed:w-20">
        <div class="flex h-20 items-center justify-between px-5">
            <a href="{{ route('central.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#513FF8] text-white">
                    <x-tabler-layout-grid class="size-5" />
                </span>
                <span class="min-w-0 body-sidebar-collapsed:lg:hidden">
                    <span class="block truncate text-xl font-bold tracking-tight text-[#513FF8]">{{ config('app.name', 'Baris ERP') }}</span>
                    <span class="block truncate text-xs font-medium text-slate-400">{{ __('ui.central_workspace') }}</span>
                </span>
            </a>

            <x-ui.icon-button label="{{ __('ui.close_sidebar') }}" class="lg:hidden" onclick="window.barisErp.closeMobileSidebar()">
                <x-tabler-x class="size-4" />
            </x-ui.icon-button>
        </div>

        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-4 py-2">
            @foreach ($navigation as $item)
                <a href="{{ $item['href'] }}" @class([
                    'group flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-semibold transition',
                    'bg-[#513FF8] text-white' => $item['active'],
                    'text-slate-500 hover:bg-[#f4f2ff] hover:text-[#513FF8] dark:text-slate-300 dark:hover:bg-[#513FF8]/15 dark:hover:text-[#c9c3ff]' => ! $item['active'],
                ])>
                    <x-dynamic-component :component="$item['icon']" class="size-5 shrink-0" />
                    <span class="body-sidebar-collapsed:lg:hidden">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-4 dark:border-slate-800">
            <a href="{{ route('central.profile.edit') }}" @class([
                'mb-2 flex items-center gap-3 rounded-lg p-2.5 transition body-sidebar-collapsed:lg:justify-center',
                'bg-[#f1efff] text-[#513FF8] dark:bg-[#513FF8]/15 dark:text-[#c9c3ff]' => request()->routeIs('central.profile.*'),
                'text-slate-600 hover:bg-slate-50 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' => ! request()->routeIs('central.profile.*'),
            ])>
                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#f1efff] text-sm font-bold text-[#513FF8] dark:bg-[#513FF8]/20 dark:text-[#c9c3ff]">
                    {{ auth()->user()?->initials() }}
                </span>
                <span class="min-w-0 body-sidebar-collapsed:lg:hidden">
                    <span class="block truncate text-sm font-semibold">{{ auth()->user()?->name }}</span>
                    <span class="block truncate text-xs opacity-70">{{ __('ui.profile') }}</span>
                </span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-950 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white body-sidebar-collapsed:lg:justify-center">
                    <x-tabler-logout class="size-5 shrink-0" />
                    <span class="body-sidebar-collapsed:lg:hidden">{{ __('ui.logout') }}</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen transition-all lg:pl-64 lg:body-sidebar-collapsed:pl-20">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur dark:border-slate-800 dark:bg-slate-950/95 sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <x-ui.icon-button label="{{ __('ui.open_sidebar') }}" class="lg:hidden" onclick="window.barisErp.openMobileSidebar()">
                    <x-tabler-menu-2 class="size-4" />
                </x-ui.icon-button>
                <button type="button" aria-label="{{ __('ui.toggle_sidebar') }}" title="{{ __('ui.toggle_sidebar') }}" class="hidden size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-[#d8d3ff] hover:bg-[#f4f2ff] hover:text-[#513FF8] focus:outline-none focus:ring-4 focus:ring-[#513FF8]/15 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300 dark:hover:border-[#513FF8]/50 dark:hover:bg-[#513FF8]/15 dark:hover:text-[#d8d4ff] lg:inline-flex" onclick="window.barisErp.toggleSidebar()">
                    <x-tabler-layout-sidebar class="size-4" />
                </button>
                <div class="min-w-0">
                    <h1 class="truncate text-xl font-bold tracking-tight sm:text-2xl">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="hidden truncate text-sm text-slate-500 dark:text-slate-400 sm:block">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>

            <div class="hidden flex-1 justify-center px-8 2xl:flex">
                <label class="flex h-11 w-full max-w-xl items-center gap-3 rounded-lg border border-slate-200 bg-[#FBFBFE] px-4 text-sm text-slate-400 dark:border-slate-800 dark:bg-slate-900">
                    <x-tabler-search class="size-5" />
                    <span>{{ __('ui.search_placeholder') }}</span>
                    <kbd class="ml-auto text-xs font-semibold text-slate-400">⌘ K</kbd>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="hidden h-11 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-600 transition hover:border-[#d8d3ff] hover:bg-[#f4f2ff] hover:text-[#513FF8] dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300 md:inline-flex">
                    <x-tabler-calendar class="size-5 text-slate-400" />
                    {{ __('ui.date_range_sample') }}
                    <x-tabler-chevron-down class="size-4 text-slate-400" />
                </button>
                <x-ui.icon-button label="{{ __('ui.toggle_theme') }}" onclick="window.barisErp.toggleTheme()">
                    <x-tabler-moon class="size-4 dark:hidden" />
                    <x-tabler-sun class="hidden size-4 dark:block" />
                </x-ui.icon-button>
                <button type="button" class="relative inline-flex size-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-[#d8d3ff] hover:bg-[#f4f2ff] hover:text-[#513FF8] dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-900">
                    <x-tabler-bell class="size-5" />
                    <span class="absolute right-2 top-2 size-2 rounded-full bg-rose-500"></span>
                </button>
                <a href="{{ route('central.profile.edit') }}" class="flex items-center gap-2">
                    <span class="hidden text-right md:block">
                        <span class="block text-sm font-semibold leading-4">{{ auth()->user()?->name }}</span>
                        <span class="block text-xs text-slate-400">{{ __('ui.super_admin') }}</span>
                    </span>
                    <span class="flex size-10 items-center justify-center rounded-lg bg-[#f1efff] text-sm font-bold text-[#513FF8] dark:bg-[#513FF8]/20 dark:text-[#c9c3ff]">
                        {{ auth()->user()?->initials() }}
                    </span>
                </a>
            </div>
        </header>

        <main class="overflow-x-hidden p-4 sm:p-8">
            <div class="mx-auto max-w-[1600px]">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
