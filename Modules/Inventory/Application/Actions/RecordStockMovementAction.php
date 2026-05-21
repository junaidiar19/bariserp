<?php

namespace Modules\Inventory\Application\Actions;

use Illuminate\Support\Facades\DB;
use Modules\Inventory\Application\DTOs\StockMovementData;
use Modules\Inventory\Domain\Events\StockMovementRecorded;
use Modules\Inventory\Infrastructure\Models\StockMovement;

class RecordStockMovementAction
{
    public function execute(StockMovementData $data): StockMovement
    {
        return DB::connection('tenant')->transaction(function () use ($data): StockMovement {
            $movement = StockMovement::create([
                'product_id' => $data->productId,
                'warehouse_id' => $data->warehouseId,
                'type' => $data->type,
                'quantity' => $data->quantity,
                'unit_cost' => $data->unitCost,
                'source_type' => $data->sourceType,
                'source_id' => $data->sourceId,
                'occurred_at' => $data->occurredAt ?? now()->toImmutable(),
                'notes' => $data->notes,
                'metadata' => $data->metadata,
                'created_by' => $data->actorId,
                'updated_by' => $data->actorId,
            ]);

            StockMovementRecorded::dispatch($movement->id);

            return $movement;
        });
    }
}
