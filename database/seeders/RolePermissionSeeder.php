<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    private array $permissions = [
        'products:create', 'products:read', 'products:update', 'products:delete',
        'orders:create',   'orders:read',   'orders:update',   'orders:delete',
        'customers:create', 'customers:read', 'customers:update', 'customers:delete',
        'reports:read',
        'inventory:read',  'inventory:adjust',
        'scan:barcode',
        'settings:manage',
    ];

    private array $roles = [
        'admin' => ['*'],
        'owner' => ['products:*', 'orders:*', 'reports:read', 'scan:barcode'],
        'cashier' => ['orders:create', 'orders:read', 'scan:barcode'],
        'staff' => ['products:read', 'orders:read'],
        'salesman' => ['orders:create', 'customers:*', 'scan:barcode'],
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($this->permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        foreach ($this->roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            if (in_array('*', $perms)) {
                $role->syncPermissions(Permission::all());

                continue;
            }

            $resolved = collect($this->permissions)->filter(function (string $p) use ($perms): bool {
                foreach ($perms as $pattern) {
                    $prefix = str_replace(':*', '', $pattern);
                    if ($pattern === $p || str_starts_with($p, $prefix.':')) {
                        return true;
                    }
                }

                return false;
            });

            $role->syncPermissions($resolved->all());
        }
    }
}
