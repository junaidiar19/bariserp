<?php

namespace Modules\Inventory\Application\Listeners;

use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;
use Modules\Inventory\Application\Actions\RecordStockMovementAction;
use Modules\Inventory\Application\DTOs\StockMovementData;
use Modules\Inventory\Domain\Enums\StockMovementType;
use Modules\Sales\Domain\Events\InvoiceCreated;
use Modules\Sales\Infrastructure\Models\SalesInvoice;

class RecordStockForInvoice implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public string $queue = 'default';

    public function __construct(private RecordStockMovementAction $recordStockMovement) {}

    public function handle(InvoiceCreated $event): void
    {
        $invoice = SalesInvoice::with('items')->findOrFail($event->invoiceId);

        foreach ($invoice->items as $item) {
            if ($item->warehouse_id === null) {
                continue;
            }

            $this->recordStockMovement->execute(new StockMovementData(
                productId: $item->product_id,
                warehouseId: $item->warehouse_id,
                type: StockMovementType::Out,
                quantity: (string) $item->quantity,
                unitCost: '0',
                sourceType: SalesInvoice::class,
                sourceId: $invoice->id,
                occurredAt: now()->toImmutable(),
                notes: "Invoice {$invoice->number}",
                metadata: ['invoice_item_id' => $item->id],
                actorId: $invoice->created_by,
            ));
        }
    }
}
