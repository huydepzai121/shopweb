<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipper;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    protected Tenant $tenant1;
    protected Tenant $tenant2;
    protected User $user1;
    protected User $user2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant1 = $this->createTenant([
            'name' => 'Tenant 1',
            'slug' => 'tenant-1',
            'domain' => 't1.local',
        ]);

        $this->tenant2 = $this->createTenant([
            'name' => 'Tenant 2',
            'slug' => 'tenant-2',
            'domain' => 't2.local',
        ]);

        $this->user1 = $this->createAdminUser($this->tenant1);
        $this->user2 = $this->createAdminUser($this->tenant2);
        $this->user2->update(['email' => 'admin2@test.local']);
    }

    public function test_shippers_are_isolated_between_tenants(): void
    {
        // Create shipper in tenant 1
        $this->setTenant($this->tenant1);
        $shipper1 = Shipper::factory()->create([
            'tenant_id' => $this->tenant1->id,
            'name' => 'Shipper Tenant 1',
        ]);

        // Create shipper in tenant 2
        $this->setTenant($this->tenant2);
        $shipper2 = Shipper::factory()->create([
            'tenant_id' => $this->tenant2->id,
            'name' => 'Shipper Tenant 2',
        ]);

        // User 1 should only see tenant 1's shipper
        $response = $this->actingAs($this->user1)
            ->get(route('admin.shippers.index'));

        $response->assertStatus(200);
        $response->assertSee('Shipper Tenant 1');
        $response->assertDontSee('Shipper Tenant 2');

        // User 2 should only see tenant 2's shipper
        $response = $this->actingAs($this->user2)
            ->get(route('admin.shippers.index'));

        $response->assertStatus(200);
        $response->assertSee('Shipper Tenant 2');
        $response->assertDontSee('Shipper Tenant 1');
    }

    public function test_customers_are_isolated_between_tenants(): void
    {
        $this->setTenant($this->tenant1);
        Customer::factory()->create([
            'tenant_id' => $this->tenant1->id,
            'name' => 'Customer Tenant 1',
        ]);

        $this->setTenant($this->tenant2);
        Customer::factory()->create([
            'tenant_id' => $this->tenant2->id,
            'name' => 'Customer Tenant 2',
        ]);

        $response = $this->actingAs($this->user1)
            ->get(route('admin.customers.index'));

        $response->assertStatus(200);
        $response->assertSee('Customer Tenant 1');
        $response->assertDontSee('Customer Tenant 2');
    }

    public function test_products_are_isolated_between_tenants(): void
    {
        $this->setTenant($this->tenant1);
        Product::factory()->create([
            'tenant_id' => $this->tenant1->id,
            'name' => 'Product Tenant 1',
        ]);

        $this->setTenant($this->tenant2);
        Product::factory()->create([
            'tenant_id' => $this->tenant2->id,
            'name' => 'Product Tenant 2',
        ]);

        $response = $this->actingAs($this->user1)
            ->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertSee('Product Tenant 1');
        $response->assertDontSee('Product Tenant 2');
    }

    public function test_user_cannot_access_other_tenant_shipper(): void
    {
        $this->setTenant($this->tenant2);
        $shipper = Shipper::factory()->create([
            'tenant_id' => $this->tenant2->id,
        ]);

        // User 1 tries to access tenant 2's shipper
        $response = $this->actingAs($this->user1)
            ->get(route('admin.shippers.show', $shipper));

        $response->assertStatus(404);
    }

    public function test_user_cannot_update_other_tenant_shipper(): void
    {
        $this->setTenant($this->tenant2);
        $shipper = Shipper::factory()->create([
            'tenant_id' => $this->tenant2->id,
        ]);

        $response = $this->actingAs($this->user1)
            ->put(route('admin.shippers.update', $shipper), [
                'name' => 'Hacked Name',
                'phone' => '0912345678',
                'status' => 'active',
            ]);

        $response->assertStatus(404);

        $this->assertDatabaseMissing('shippers', [
            'id' => $shipper->id,
            'name' => 'Hacked Name',
        ]);
    }

    public function test_user_cannot_delete_other_tenant_shipper(): void
    {
        $this->setTenant($this->tenant2);
        $shipper = Shipper::factory()->create([
            'tenant_id' => $this->tenant2->id,
        ]);

        $response = $this->actingAs($this->user1)
            ->delete(route('admin.shippers.destroy', $shipper));

        $response->assertStatus(404);

        $this->assertDatabaseHas('shippers', [
            'id' => $shipper->id,
            'deleted_at' => null,
        ]);
    }

    public function test_new_records_automatically_get_user_tenant_id(): void
    {
        $response = $this->actingAs($this->user1)
            ->post(route('admin.shippers.store'), [
                'name' => 'New Shipper',
                'phone' => '0912345678',
                'status' => 'active',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('shippers', [
            'name' => 'New Shipper',
            'tenant_id' => $this->tenant1->id,
        ]);
    }
}

