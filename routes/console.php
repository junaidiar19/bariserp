<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Modules\Core\Application\Actions\ProvisionTenantAction;
use Modules\Core\Application\DTOs\TenantProvisioningData;
use Spatie\Permission\Models\Role;

Artisan::command('erp:tenant-provision {slug} {name} {domain}', function (ProvisionTenantAction $provisionTenant): int {
    $tenant = $provisionTenant->execute(new TenantProvisioningData(
        name: (string) $this->argument('name'),
        slug: (string) $this->argument('slug'),
        domain: (string) $this->argument('domain'),
    ));

    $this->info("Tenant [{$tenant->id}] provisioned for {$this->argument('domain')}");

    return self::SUCCESS;
})->purpose('Provision a tenant database and domain for the ERP SaaS.');

Artisan::command('erp:super-admin {email} {--name=Super Admin} {--password=}', function (): int {
    $password = (string) ($this->option('password') ?: Laravel\Prompts\password(
        label: 'Password',
        required: true,
    ));

    $role = Role::findOrCreate('Super Admin');

    $user = User::query()->updateOrCreate(
        ['email' => (string) $this->argument('email')],
        [
            'name' => (string) $this->option('name'),
            'password' => Hash::make($password),
        ],
    );

    $user->assignRole($role);

    $this->info("Super admin [{$user->email}] is ready.");

    return self::SUCCESS;
})->purpose('Create or update a central database super admin user.');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
