<x-layouts.erp>
    <main class="relative grid min-h-screen overflow-hidden bg-slate-100 text-slate-950 dark:bg-slate-950 dark:text-slate-100 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(1100px_550px_at_10%_0%,rgba(99,102,241,0.22),transparent),radial-gradient(900px_420px_at_85%_100%,rgba(14,165,233,0.16),transparent)] dark:bg-[radial-gradient(1100px_550px_at_10%_0%,rgba(99,102,241,0.26),transparent),radial-gradient(900px_420px_at_85%_100%,rgba(14,165,233,0.18),transparent)]"></div>

        <section class="relative hidden px-10 py-8 lg:flex lg:flex-col">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/25">
                        <x-tabler-layout-grid class="size-6" />
                    </span>
                    <div>
                        <div class="text-base font-bold">{{ config('app.name', 'Baris ERP') }}</div>
                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ __('ui.central_workspace') }}</div>
                    </div>
                </div>
                <x-ui.badge variant="indigo" class="rounded-xl px-3 py-1.5">
                    <x-tabler-shield-lock class="size-3.5" />
                    {{ __('ui.super_admin') }}
                </x-ui.badge>
            </div>

            <div class="mt-10 flex-1">
                <div class="max-w-2xl">
                    <h1 class="text-balance text-4xl font-semibold tracking-tight text-slate-950 dark:text-white xl:text-5xl">
                        {{ __('ui.login_hero_title') }}
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-slate-600 dark:text-slate-300">
                        {{ __('ui.login_hero_body') }}
                    </p>
                </div>

                <div class="mt-10 grid gap-4 xl:grid-cols-3">
                    @foreach ([__('ui.central_database'), __('ui.tenant_management'), __('ui.queue_monitoring')] as $item)
                        <article class="rounded-3xl border border-white/70 bg-white/80 p-4 shadow-lg shadow-slate-200/50 backdrop-blur dark:border-white/10 dark:bg-white/5 dark:shadow-black/10">
                            <div class="mb-3 inline-flex size-10 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300">
                                <x-tabler-circle-check class="size-5" />
                            </div>
                            <p class="text-sm font-medium leading-6 text-slate-700 dark:text-slate-300">
                                {{ $item }}
                            </p>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-3xl border border-white/70 bg-white/75 p-5 shadow-lg shadow-slate-200/50 backdrop-blur dark:border-white/10 dark:bg-white/5 dark:shadow-black/10">
                        <div class="mb-3 inline-flex size-10 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 dark:bg-sky-950 dark:text-sky-300">
                            <x-tabler-building-skyscraper class="size-5" />
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Environment</p>
                        <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">Central Control Plane</p>
                    </div>
                    <div class="rounded-3xl border border-white/70 bg-white/75 p-5 shadow-lg shadow-slate-200/50 backdrop-blur dark:border-white/10 dark:bg-white/5 dark:shadow-black/10">
                        <div class="mb-3 inline-flex size-10 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                            <x-tabler-activity-heartbeat class="size-5" />
                        </div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Security</p>
                        <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-300">RBAC Protected Access</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative flex items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center justify-between lg:hidden">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                            <x-tabler-layout-grid class="size-6" />
                        </span>
                        <div class="font-bold">{{ config('app.name', 'Baris ERP') }}</div>
                    </div>
                    <x-ui.icon-button label="{{ __('ui.toggle_theme') }}" onclick="window.barisErp.toggleTheme()">
                        <x-tabler-moon class="size-4 dark:hidden" />
                        <x-tabler-sun class="hidden size-4 dark:block" />
                    </x-ui.icon-button>
                </div>

                <div class="overflow-hidden rounded-3xl border border-white/80 bg-white/92 p-6 shadow-2xl shadow-indigo-950/10 backdrop-blur dark:border-white/10 dark:bg-slate-900/85 dark:shadow-black/30 sm:p-8">
                    <div class="mb-6 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-semibold">{{ __('ui.sign_in') }}</h2>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ __('ui.sign_in_caption') }}</p>
                        </div>
                        <x-ui.badge variant="slate" class="rounded-xl px-3 py-1.5">
                            <x-tabler-fingerprint class="size-3.5" />
                            Secure
                        </x-ui.badge>
                    </div>

                    @if ($errors->any())
                        <x-ui.alert variant="danger" class="mb-6">
                            {{ __('ui.login_failed') }}
                        </x-ui.alert>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="grid gap-5" data-loading-form>
                        @csrf

                        <x-ui.form-field name="email" label="{{ __('ui.email') }}">
                            <div class="relative">
                                <x-tabler-mail class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                                <x-ui.input name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus class="pl-9" placeholder="admin@bariserp.test" />
                            </div>
                        </x-ui.form-field>

                        <x-ui.form-field name="password" label="{{ __('ui.password') }}">
                            <div class="relative">
                                <x-tabler-lock class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                                <x-ui.input name="password" type="password" autocomplete="current-password" class="pl-9" placeholder="••••••••" />
                            </div>
                        </x-ui.form-field>

                        <x-ui.checkbox
                            name="remember"
                            :checked="(bool) old('remember')"
                            label="{{ __('ui.remember_me') }}"
                        />

                        <x-ui.loading-button
                            class="w-full"
                            :label="__('ui.sign_in')"
                            :loading-label="__('ui.signing_in')"
                            icon="tabler-login-2"
                            loading-icon="tabler-loader-2"
                        />
                    </form>
                </div>
            </div>
        </section>
    </main>
</x-layouts.erp>
