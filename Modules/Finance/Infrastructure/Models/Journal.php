<?php

namespace Modules\Finance\Infrastructure\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Infrastructure\Models\BaseTenantModel;

class Journal extends BaseTenantModel
{
    protected $fillable = [
        'number',
        'journal_date',
        'source_type',
        'source_id',
        'status',
        'description',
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
            'journal_date' => 'immutable_date',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(JournalItem::class);
    }
}
