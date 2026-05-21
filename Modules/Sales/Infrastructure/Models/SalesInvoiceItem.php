<?php

namespace Modules\Sales\Infrastructure\Models;

use Modules\Core\Infrastructure\Models\BaseTenantModel;

class SalesInvoiceItem extends BaseTenantModel
{
    protected $fillable = [
        'sales_invoice_id',
        'product_id',
        'warehouse_id',
        'quantity',
        'unit_price',
        'line_total',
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
            'quantity' => 'decimal:4',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }
}
