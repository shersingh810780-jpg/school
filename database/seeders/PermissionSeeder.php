<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'create permission',
            'edit permission',
            'delete permission',
            'view permission',

            'create role',
            'edit role',
            'delete role',
            'view role',

            'view user',
            'create user',
            'edit user',
            'delete user',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create admin role
        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        // Assign all permissions to admin
        $adminRole->syncPermissions($permissions);
    }
}
