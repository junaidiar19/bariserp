<?php

namespace App\Models\Tenancy;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    public static function boot(): void
    {
        parent::boot();

        static::creating(function (Tenant $tenant): void {
            $tenant->id = $tenant->id ?: Str::slug((string) $tenant->name);
        });
    }

    /**
     * @return array<int, string>
     */
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'status',
            'created_by',
            'updated_by',
            'deleted_by',
        ];
    }

    public function domains(): HasMany
    {
        return $this->hasMany(config('tenancy.domain_model'), 'tenant_id');
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => Str::slug($value ?: (string) $this->name),
        );
    }
}
