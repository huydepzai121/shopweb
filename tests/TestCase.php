<?php

namespace Tests;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected ?Tenant $tenant = null;
    protected ?User $adminUser = null;
    protected ?User $staffUser = null;

    /**
     * Setup the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Create a tenant for testing
     */
    protected function createTenant(array $attributes = []): Tenant
    {
        return Tenant::create(array_merge([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'name' => 'Test Tenant',
            'slug' => 'test-tenant',
            'domain' => 'test.local',
            'is_active' => true,
        ], $attributes));
    }

    /**
     * Create an admin user for testing
     */
    protected function createAdminUser(?Tenant $tenant = null): User
    {
        $tenant = $tenant ?? $this->tenant ?? $this->createTenant();

        // Create admin role if not exists
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Create permissions
        $permissions = [
            'shippers.view', 'shippers.create', 'shippers.edit', 'shippers.delete',
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'orders.view', 'orders.create', 'orders.edit', 'orders.delete',
            'users.view', 'users.create', 'users.edit', 'users.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole->syncPermissions($permissions);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin User',
            'email' => 'admin@test.local',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $user->assignRole($adminRole);

        return $user;
    }

    /**
     * Create a staff user with limited permissions
     */
    protected function createStaffUser(?Tenant $tenant = null): User
    {
        $tenant = $tenant ?? $this->tenant ?? $this->createTenant();

        // Create staff role if not exists
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // Staff only has view permissions
        $permissions = [
            'shippers.view',
            'customers.view',
            'products.view',
            'orders.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $staffRole->syncPermissions($permissions);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff User',
            'email' => 'staff@test.local',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $user->assignRole($staffRole);

        return $user;
    }

    /**
     * Set current tenant context
     */
    protected function setTenant(Tenant $tenant): void
    {
        $this->tenant = $tenant;
        app()->instance('current_tenant', $tenant);
    }
}
