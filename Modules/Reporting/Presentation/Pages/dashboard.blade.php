<div class="flex min-h-screen bg-zinc-50 text-zinc-950">
    <aside class="hidden w-64 shrink-0 border-r border-zinc-200 bg-white lg:block">
        <div class="border-b border-zinc-200 px-6 py-5">
            <div class="text-sm font-semibold uppercase tracking-wide text-zinc-500">Baris ERP</div>
            <div class="mt-1 text-lg font-semibold">{{ $metrics['tenant'] }}</div>
        </div>

        <nav class="flex flex-col gap-1 p-3 text-sm">
            @foreach (['Dashboard', 'Master', 'Inventory', 'Sales', 'Purchasing', 'Finance', 'Reporting'] as $item)
                <a class="rounded-md px-3 py-2 font-medium text-zinc-700 hover:bg-zinc-100 hover:text-zinc-950" href="#">
                    {{ $item }}
                </a>
            @endforeach
        </nav>
    </aside>

    <main class="min-w-0 flex-1">
        <header class="flex flex-col gap-3 border-b border-zinc-200 bg-white px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h1 class="text-xl font-semibold text-zinc-950">ERP Dashboard</h1>
                <p class="text-sm text-zinc-500">Tenant workspace, transactional modules, queue-ready foundation.</p>
            </div>
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700">
                Tenant Active
            </div>
        </header>

        <section class="grid gap-4 p-4 sm:grid-cols-2 sm:p-6 xl:grid-cols-4">
            <x-erp.metric label="Open invoices" :value="$metrics['openInvoices']" />
            <x-erp.metric label="Stock alerts" :value="$metrics['stockAlerts']" />
            <x-erp.metric label="Pending payables" :value="$metrics['pendingPayables']" />
            <x-erp.metric label="Queued jobs" :value="$metrics['queuedJobs']" />
        </section>

        <section class="grid gap-4 px-4 pb-6 sm:px-6 xl:grid-cols-[1.5fr_1fr]">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold">Transaction Health</h2>
                <div class="mt-4 overflow-hidden rounded-md border border-zinc-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500">
                            <tr>
                                <th class="px-4 py-3">Module</th>
                                <th class="px-4 py-3">Architecture</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200">
                            @foreach (['Inventory ledger', 'Sales invoice event', 'Finance journal', 'Tenant queue context'] as $row)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-zinc-900">{{ $row }}</td>
                                    <td class="px-4 py-3 text-zinc-600">Modular service/action layer</td>
                                    <td class="px-4 py-3 text-emerald-700">Ready</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold">Operational Queues</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (config('erp.queues') as $queue)
                        <span class="rounded-md bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700">{{ $queue }}</span>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</div>
