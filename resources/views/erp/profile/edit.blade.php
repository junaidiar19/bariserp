<x-layouts.erp>
    <x-ui.app-shell :title="__('ui.profile')" :subtitle="__('ui.profile_subtitle')">
        <div class="grid gap-5 xl:grid-cols-[0.8fr_1.2fr]">
            <section class="rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center gap-4">
                    <div class="flex size-16 items-center justify-center rounded-lg bg-[#f1efff] text-xl font-bold text-[#513FF8] dark:bg-[#513FF8]/20 dark:text-[#c9c3ff]">
                        {{ auth()->user()->initials() }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-semibold">{{ auth()->user()->name }}</h2>
                        <p class="truncate text-sm text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-3">
                    <x-ui.badge variant="indigo">
                        <x-tabler-shield-lock class="size-3.5" />
                        {{ __('ui.super_admin') }}
                    </x-ui.badge>
                    <x-ui.notification variant="info">
                        {{ __('ui.profile_security_notice') }}
                    </x-ui.notification>
                </div>
            </section>

            <div class="grid gap-5">
                <section class="rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-base font-semibold">{{ __('ui.profile_information') }}</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('ui.profile_information_caption') }}</p>
                        </div>
                        @if (session('status') === 'profile-updated')
                            <x-ui.badge variant="green">{{ __('ui.saved') }}</x-ui.badge>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('central.profile.update') }}" class="mt-6 grid gap-5" data-loading-form>
                        @csrf
                        @method('PUT')

                        <x-ui.form-field name="name" label="{{ __('ui.name') }}">
                            <x-ui.input name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" />
                        </x-ui.form-field>

                        <x-ui.form-field name="email" label="{{ __('ui.email') }}">
                            <x-ui.input name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" />
                        </x-ui.form-field>

                        <div class="flex justify-end">
                            <x-ui.button type="submit">
                                <span data-loading-hide class="inline-flex items-center gap-2">
                                    <x-tabler-device-floppy class="size-4" />
                                    {{ __('ui.save_changes') }}
                                </span>
                                <span data-loading-show class="hidden items-center gap-2">
                                    <x-tabler-loader-2 class="size-4 animate-spin" />
                                    {{ __('ui.saving') }}
                                </span>
                            </x-ui.button>
                        </div>
                    </form>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-base font-semibold">{{ __('ui.update_password') }}</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('ui.update_password_caption') }}</p>
                        </div>
                        @if (session('status') === 'password-updated')
                            <x-ui.badge variant="green">{{ __('ui.saved') }}</x-ui.badge>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('central.profile.password.update') }}" class="mt-6 grid gap-5" data-loading-form>
                        @csrf
                        @method('PUT')

                        <x-ui.form-field name="current_password" label="{{ __('ui.current_password') }}">
                            <x-ui.input name="current_password" type="password" autocomplete="current-password" />
                        </x-ui.form-field>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-ui.form-field name="password" label="{{ __('ui.new_password') }}">
                                <x-ui.input name="password" type="password" autocomplete="new-password" />
                            </x-ui.form-field>

                            <x-ui.form-field name="password_confirmation" label="{{ __('ui.confirm_password') }}">
                                <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" />
                            </x-ui.form-field>
                        </div>

                        <div class="flex justify-end">
                            <x-ui.button type="submit">
                                <span data-loading-hide class="inline-flex items-center gap-2">
                                    <x-tabler-lock-check class="size-4" />
                                    {{ __('ui.update_password') }}
                                </span>
                                <span data-loading-show class="hidden items-center gap-2">
                                    <x-tabler-loader-2 class="size-4 animate-spin" />
                                    {{ __('ui.saving') }}
                                </span>
                            </x-ui.button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </x-ui.app-shell>
</x-layouts.erp>
