<?php

namespace Modules\Finance\Infrastructure\Models;

use Modules\Core\Infrastructure\Models\BaseTenantModel;

class Account extends BaseTenantModel
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'parent_id',
        'is_active',
        'metadata',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
