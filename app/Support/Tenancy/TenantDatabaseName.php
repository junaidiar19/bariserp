<?php

namespace App\Support\Tenancy;

use Illuminate\Support\Str;

class TenantDatabaseName
{
    public static function fromTenantKey(string $tenantKey): string
    {
        return 'tenant_'.Str::of($tenantKey)
            ->lower()
            ->replaceMatches('/[^a-z0-9_]+/', '_')
            ->trim('_')
            ->toString();
    }
}
