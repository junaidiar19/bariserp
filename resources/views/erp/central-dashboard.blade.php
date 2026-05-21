<x-layouts.erp>
    <x-ui.app-shell :title="__('ui.central_dashboard')" :subtitle="__('ui.central_dashboard_subtitle')">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-erp.metric icon="tabler-building-community" accent="green" label="{{ __('ui.total_tenants') }}" value="12" trend="+18%" period="{{ __('ui.vs_last_month') }}" />
            <x-erp.metric icon="tabler-users-group" accent="primary" label="{{ __('ui.central_users') }}" value="48" trend="+6%" period="{{ __('ui.vs_last_month') }}" />
            <x-erp.metric icon="tabler-stack-2" accent="orange" label="{{ __('ui.queue_health') }}" value="98%" trend="+4%" period="{{ __('ui.vs_last_month') }}" />
            <x-erp.metric icon="tabler-shield-check" accent="rose" label="{{ __('ui.audit_events') }}" value="1,284" trend="+12%" period="{{ __('ui.vs_last_month') }}" />
        </div>

        <div class="mt-5 grid gap-4 xl:grid-cols-[1.35fr_0.9fr_0.9fr]">
            <section class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold">{{ __('ui.platform_overview') }}</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('ui.platform_overview_caption') }}</p>
                    </div>
                    <button class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-200 px-3 text-sm font-medium text-slate-600 dark:border-slate-800 dark:text-slate-300">
                        Monthly
                        <x-tabler-chevron-down class="size-4" />
                    </button>
                </div>

                <div class="mt-6 flex items-center gap-5 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-[#513FF8]"></span>Tenant growth</span>
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-500"></span>System health</span>
                </div>

                <div class="mt-7 h-64">
                    <svg viewBox="0 0 760 260" class="h-full w-full overflow-visible" role="img" aria-label="{{ __('ui.platform_overview') }}">
                        <defs>
                            <linearGradient id="tenantGrowthFill" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#513FF8" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#513FF8" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        @foreach ([40, 90, 140, 190, 240] as $y)
                            <line x1="24" x2="748" y1="{{ $y }}" y2="{{ $y }}" stroke="#E7E9F0" stroke-width="1" />
                        @endforeach
                        <path d="M 30 198 C 116 180, 132 154, 210 146 S 330 128, 398 102 S 522 76, 610 60 S 700 48, 742 36 L 742 240 L 30 240 Z" fill="url(#tenantGrowthFill)" />
                        <path d="M 30 198 C 116 180, 132 154, 210 146 S 330 128, 398 102 S 522 76, 610 60 S 700 48, 742 36" fill="none" stroke="#513FF8" stroke-linecap="round" stroke-width="4" />
                        <path d="M 30 214 C 118 202, 164 194, 226 176 S 352 158, 424 136 S 542 122, 626 100 S 714 88, 742 76" fill="none" stroke="#2EB67D" stroke-linecap="round" stroke-width="3" />
                        @foreach ([[30,198], [210,146], [398,102], [610,60], [742,36]] as [$x, $y])
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="#ffffff" stroke="#513FF8" stroke-width="3" />
                        @endforeach
                        @foreach ([[30,214], [226,176], [424,136], [626,100], [742,76]] as [$x, $y])
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="#ffffff" stroke="#2EB67D" stroke-width="2.5" />
                        @endforeach
                    </svg>
                    <div class="-mt-2 grid grid-cols-5 text-center text-xs font-medium text-slate-400">
                        @foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May'] as $month)
                            <span>{{ $month }}</span>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold">{{ __('ui.operational_progress') }}</h2>
                    <x-ui.badge variant="indigo">Live</x-ui.badge>
                </div>
                <div class="mt-6 grid gap-5">
                    @foreach ([['Tenant Provisioning', '82', 'green'], ['Queue Workers', '96', 'green'], ['Log Review', '64', 'orange'], ['RBAC Audit', '74', 'indigo']] as [$name, $value, $variant])
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700 dark:text-slate-300">{{ $name }}</span>
                                <x-ui.badge :variant="$variant === 'indigo' ? 'indigo' : ($variant === 'green' ? 'green' : 'slate')">{{ $value }}%</x-ui.badge>
                            </div>
                            <div class="h-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                <div class="h-2 rounded-lg bg-[#513FF8]" style="width: {{ $value }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-base font-bold">{{ __('ui.recent_activity') }}</h2>
                    <a href="#" class="text-sm font-semibold text-[#513FF8]">{{ __('ui.view_all') }}</a>
                </div>
                <div class="mt-5 grid gap-4">
                    @foreach ([['tabler-building', 'Apotek A provisioned', '10m ago'], ['tabler-stack-2', 'Report export completed', '1h ago'], ['tabler-shield-check', 'Permission set updated', '3h ago'], ['tabler-file-analytics', 'Queue warning resolved', '5h ago']] as [$icon, $title, $time])
                        <div class="flex items-start gap-3 rounded-lg p-2 transition hover:bg-slate-50 dark:hover:bg-slate-950">
                            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#f4f2ff] text-[#513FF8]">
                                <x-dynamic-component :component="$icon" class="size-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $title }}</p>
                                <p class="text-xs text-slate-400">{{ $time }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="mt-5 grid gap-4 xl:grid-cols-[1.1fr_0.9fr]">
            <section class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-bold">{{ __('ui.tenant_leaderboard') }}</h2>
                <div class="mt-5 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-[#FBFBFE] text-xs font-semibold uppercase text-slate-400 dark:bg-slate-950">
                            <tr>
                                <th class="px-3 py-3 sm:px-4">Tenant</th>
                                <th class="px-3 py-3 sm:px-4">Database</th>
                                <th class="px-3 py-3 sm:px-4">Health</th>
                                <th class="px-3 py-3 sm:px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @foreach ([['Apotek A', 'tenant_apotek_a', '98%', 'Ready'], ['Kampus XYZ', 'tenant_kampus_xyz', '94%', 'Ready'], ['Retail North', 'tenant_retail_north', '87%', 'Review']] as [$tenant, $database, $health, $status])
                                <tr class="transition hover:bg-[#FBFBFE] dark:hover:bg-slate-950">
                                    <td class="px-3 py-3 font-semibold text-slate-800 dark:text-slate-200 sm:px-4">{{ $tenant }}</td>
                                    <td class="break-all px-3 py-3 text-slate-500 sm:px-4">{{ $database }}</td>
                                    <td class="px-3 py-3 text-slate-700 dark:text-slate-300 sm:px-4">{{ $health }}</td>
                                    <td class="px-3 py-3 sm:px-4"><x-ui.badge variant="green">{{ $status }}</x-ui.badge></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-bold">{{ __('ui.quick_actions') }}</h2>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-1">
                    <x-ui.button variant="secondary" href="{{ url('/horizon') }}">
                        <x-tabler-stack-2 class="size-4" />
                        Horizon
                    </x-ui.button>
                    <x-ui.button variant="secondary" href="{{ url('/log-viewer') }}">
                        <x-tabler-file-analytics class="size-4" />
                        Log Viewer
                    </x-ui.button>
                </div>
                <x-ui.notification class="mt-5" variant="info">
                    {{ __('ui.super_admin_only_notice') }}
                </x-ui.notification>
            </section>
        </div>
    </x-ui.app-shell>
</x-layouts.erp>
