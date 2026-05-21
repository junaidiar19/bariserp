<?php

namespace Modules\Finance\Infrastructure\Models;

use Modules\Core\Infrastructure\Models\BaseTenantModel;

class JournalItem extends BaseTenantModel
{
    protected $fillable = [
        'journal_id',
        'account_id',
        'debit',
        'credit',
        'memo',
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
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
        ];
    }
}
