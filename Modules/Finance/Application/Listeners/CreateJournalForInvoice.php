<?php

namespace Modules\Finance\Application\Listeners;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Modules\Finance\Application\Actions\CreateJournalEntryAction;
use Modules\Finance\Application\DTOs\JournalEntryData;
use Modules\Sales\Domain\Events\InvoiceCreated;
use Modules\Sales\Infrastructure\Models\SalesInvoice;

class CreateJournalForInvoice implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public string $queue = 'default';

    public function __construct(private CreateJournalEntryAction $createJournalEntry) {}

    public function handle(InvoiceCreated $event): void
    {
        $invoice = SalesInvoice::findOrFail($event->invoiceId);
        $receivableAccountId = $invoice->metadata['receivable_account_id'] ?? null;
        $revenueAccountId = $invoice->metadata['sales_revenue_account_id'] ?? null;

        if (! $receivableAccountId || ! $revenueAccountId) {
            Log::warning('Invoice journal skipped because account mapping is missing.', [
                'tenant_id' => tenant('id'),
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->number,
            ]);

            return;
        }

        $this->createJournalEntry->execute(new JournalEntryData(
            number: "JRN-{$invoice->number}",
            journalDate: CarbonImmutable::parse($invoice->invoice_date),
            items: [
                [
                    'account_id' => $receivableAccountId,
                    'debit' => (string) $invoice->grand_total,
                    'memo' => "Receivable {$invoice->number}",
                ],
                [
                    'account_id' => $revenueAccountId,
                    'credit' => (string) $invoice->grand_total,
                    'memo' => "Sales revenue {$invoice->number}",
                ],
            ],
            sourceType: SalesInvoice::class,
            sourceId: $invoice->id,
            description: "Sales invoice {$invoice->number}",
            metadata: ['invoice_id' => $invoice->id],
            actorId: $invoice->created_by,
        ));
    }
}
