<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $legacyPermissions = [
            'access administration',
            'manage roles',
            'manage societes',
            'manage users',
            'view logs',
            'manage appareils',
        ];

        $permissions = [
            'administration.access',
            'roles.manage',
            'societes.manage',
            'users.manage',
            'logs.view',
            'appareils.view_all',
            'appareils.view_own_societe',
            'appareils.manage',
            'entrepots.manage',
            'categories.manage',
            'consommables.view_all',
            'consommables.view_own_societe',
            'consommables.manage',
            'consommables.movements.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $phoranRole = Role::firstOrCreate(['name' => 'phoran', 'guard_name' => 'web']);
        $delcomRole = Role::firstOrCreate(['name' => 'delcom', 'guard_name' => 'web']);
        $consommableRole = Role::firstOrCreate(['name' => 'consommable', 'guard_name' => 'web']);

        $adminRole->syncPermissions(Permission::all());

        $phoranRole->syncPermissions([
            'appareils.view_own_societe',
            'appareils.manage',
            'consommables.view_own_societe',
            'consommables.manage',
            'consommables.movements.manage',
        ]);

        $delcomRole->syncPermissions([
            'appareils.view_own_societe',
            'appareils.manage',
            'consommables.view_own_societe',
            'consommables.manage',
            'consommables.movements.manage',
        ]);

        $consommableRole->syncPermissions([
            'consommables.view_own_societe',
            'consommables.manage',
            'consommables.movements.manage',
        ]);
    }
}

