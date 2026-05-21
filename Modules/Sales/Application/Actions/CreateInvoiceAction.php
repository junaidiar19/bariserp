<?php

namespace Modules\Sales\Application\Actions;

use Illuminate\Support\Facades\DB;
use Modules\Sales\Application\DTOs\CreateInvoiceData;
use Modules\Sales\Domain\Enums\InvoiceStatus;
use Modules\Sales\Domain\Events\InvoiceCreated;
use Modules\Sales\Infrastructure\Models\SalesInvoice;

class CreateInvoiceAction
{
    public function execute(CreateInvoiceData $data): SalesInvoice
    {
        return DB::connection('tenant')->transaction(function () use ($data): SalesInvoice {
            $subtotal = collect($data->items)->sum(
                fn (array $item): float => (float) $item['quantity'] * (float) $item['unit_price'],
            );

            $invoice = SalesInvoice::create([
                'customer_id' => $data->customerId,
                'number' => $data->number,
                'invoice_date' => $data->invoiceDate,
                'due_date' => $data->dueDate,
                'status' => InvoiceStatus::Posted,
                'subtotal' => (string) $subtotal,
                'tax_total' => '0',
                'grand_total' => (string) $subtotal,
                'metadata' => $data->metadata,
                'created_by' => $data->actorId,
                'updated_by' => $data->actorId,
            ]);

            foreach ($data->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => (string) ((float) $item['quantity'] * (float) $item['unit_price']),
                    'created_by' => $data->actorId,
                    'updated_by' => $data->actorId,
                ]);
            }

            InvoiceCreated::dispatch($invoice->id);

            return $invoice->load('items');
        });
    }
}
