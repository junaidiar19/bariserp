<?php

namespace Modules\Inventory\Infrastructure\Models;

use Modules\Core\Infrastructure\Models\BaseTenantModel;

class StockMovement extends BaseTenantModel
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'type',
        'quantity',
        'unit_cost',
        'source_type',
        'source_id',
        'occurred_at',
        'notes',
        'metadata',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'occurred_at' => 'immutable_datetime',
            'quantity' => 'decimal:4',
            'unit_cost' => 'decimal:2',
        ];
    }
}
