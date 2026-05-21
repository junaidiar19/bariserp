<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Baris ERP') }}</title>
        <script>
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.classList.toggle('dark', theme === 'dark');
            document.documentElement.style.colorScheme = theme;
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="h-full bg-[#F7F7FB] font-sans antialiased text-slate-950 dark:bg-slate-950 dark:text-slate-100">
        {{ $slot }}

        @livewireScripts
        <script>
            window.barisErp = {
                toggleTheme() {
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
                },
                toggleSidebar() {
                    document.body.classList.toggle('sidebar-collapsed');
                },
                openMobileSidebar() {
                    document.body.classList.add('sidebar-open');
                },
                closeMobileSidebar() {
                    document.body.classList.remove('sidebar-open');
                }
            };

            document.querySelectorAll('form[data-loading-form]').forEach((form) => {
                form.addEventListener('submit', () => {
                    form.querySelectorAll('[data-loading-hide]').forEach((element) => {
                        element.classList.add('hidden');
                        element.setAttribute('hidden', '');
                    });
                    form.querySelectorAll('[data-loading-show]').forEach((element) => {
                        element.classList.remove('hidden');
                        element.classList.add('inline-flex');
                        element.removeAttribute('hidden');
                    });
                    form.querySelectorAll('button[type="submit"]').forEach((button) => {
                        button.disabled = true;
                    });
                });
            });
        </script>
    </body>
</html>
