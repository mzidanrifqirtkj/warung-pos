<?php

declare(strict_types=1);

namespace App\RBAC;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class RolesAndPermissions
{
    public static function seed(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all permissions
        foreach (PermissionEnum::cases() as $perm) {
            Permission::firstOrCreate(['name' => $perm->value, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        foreach (RoleEnum::cases() as $role) {
            $roleModel = Role::firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);
            $roleModel->syncPermissions(PermissionEnum::forRole($role));
        }
    }
}
