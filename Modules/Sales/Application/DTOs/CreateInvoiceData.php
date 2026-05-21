<?php

namespace Modules\Sales\Application\DTOs;

use Carbon\CarbonImmutable;

readonly class CreateInvoiceData
{
    /**
     * @param  array<int, array{product_id: string, warehouse_id?: string|null, quantity: numeric-string, unit_price: numeric-string}>  $items
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $number,
        public CarbonImmutable $invoiceDate,
        public array $items,
        public ?string $customerId = null,
        public ?CarbonImmutable $dueDate = null,
        public array $metadata = [],
        public ?int $actorId = null,
    ) {}
}
