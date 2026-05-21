<?php

namespace Modules\Core\Application\Actions;

use App\Models\Tenancy\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Core\Application\DTOs\TenantProvisioningData;

class ProvisionTenantAction
{
    public function execute(TenantProvisioningData $data): Tenant
    {
        return DB::connection(config('tenancy.database.central_connection'))->transaction(function () use ($data): Tenant {
            $tenant = Tenant::create([
                'id' => Str::slug($data->slug),
                'name' => $data->name,
                'slug' => $data->slug,
                'status' => 'active',
                'created_by' => $data->actorId,
                'updated_by' => $data->actorId,
            ]);

            $tenant->domains()->create([
                'domain' => $data->domain,
            ]);

            return $tenant;
        });
    }
}
