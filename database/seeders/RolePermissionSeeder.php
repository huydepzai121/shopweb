<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions by module
        $permissions = [
            // User management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Shipper management
            'shippers.view',
            'shippers.create',
            'shippers.edit',
            'shippers.delete',

            // Customer management
            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',

            // Product management
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',

            // Order management
            'orders.view',
            'orders.create',
            'orders.edit',
            'orders.delete',
            'orders.assign_shipper',

            // Reports
            'reports.view',
            'reports.export',

            // Settings
            'settings.view',
            'settings.edit',

            // Audit logs
            'audit_logs.view',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions([
            'users.view',
            'shippers.view', 'shippers.create', 'shippers.edit',
            'customers.view', 'customers.create', 'customers.edit',
            'products.view', 'products.create', 'products.edit',
            'orders.view', 'orders.create', 'orders.edit', 'orders.assign_shipper',
            'reports.view', 'reports.export',
        ]);

        $staff = Role::firstOrCreate(['name' => 'staff']);
        $staff->syncPermissions([
            'shippers.view',
            'customers.view', 'customers.create',
            'products.view',
            'orders.view', 'orders.create', 'orders.edit',
        ]);

        $shipper = Role::firstOrCreate(['name' => 'shipper']);
        $shipper->syncPermissions([
            'orders.view',
        ]);
    }
}

