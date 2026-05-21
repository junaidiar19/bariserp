<?php

namespace Modules\Auth\Database\seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacSeeder extends Seeder
{
    /**
     * @var array<int, string>
     */
    private array $roles = [
        'Super Admin',
        'Owner',
        'Finance',
        'Warehouse',
        'Sales',
        'Purchasing',
    ];

    /**
     * @var array<int, string>
     */
    private array $modules = [
        'master',
        'inventory',
        'sales',
        'purchasing',
        'finance',
        'reporting',
        'users',
        'tenants',
    ];

    public function run(): void
    {
        foreach ($this->modules as $module) {
            foreach (['view', 'create', 'update', 'delete', 'approve'] as $action) {
                Permission::findOrCreate("{$module}.{$action}");
            }
        }

        foreach ($this->roles as $roleName) {
            Role::findOrCreate($roleName);
        }

        Role::findByName('Super Admin')->givePermissionTo(Permission::all());
    }
}
