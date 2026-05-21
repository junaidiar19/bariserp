<?php

namespace Modules\Inventory\Application\DTOs;

use Carbon\CarbonImmutable;

readonly class StockMovementData
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $productId,
        public string $warehouseId,
        public string $type,
        public string $quantity,
        public string $unitCost = '0',
        public ?string $sourceType = null,
        public ?string $sourceId = null,
        public ?CarbonImmutable $occurredAt = null,
        public ?string $notes = null,
        public array $metadata = [],
        public ?int $actorId = null,
    ) {}
}
