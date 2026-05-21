<?php

namespace Modules\Master\Infrastructure\Models;

use Modules\Core\Infrastructure\Models\BaseTenantModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends BaseTenantModel implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'unit_id',
        'sku',
        'name',
        'purchase_price',
        'selling_price',
        'is_active',
        'metadata',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')->useDisk('tenant_public');
        $this->addMediaCollection('documents')->useDisk('tenant_public');
    }
}
