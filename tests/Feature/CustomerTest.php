<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    protected User $admin;
    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = $this->createTenant();
        $this->setTenant($this->tenant);
        $this->admin = $this->createAdminUser($this->tenant);
        $this->staff = $this->createStaffUser($this->tenant);
    }

    public function test_admin_can_view_customers_list(): void
    {
        Customer::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.customers.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.customers.index');
        $response->assertViewHas('customers');
    }

    public function test_admin_can_create_customer(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.customers.store'), [
                'name' => 'Khách hàng Test',
                'phone' => '0912345678',
                'email' => 'customer@test.local',
                'address' => '123 Đường ABC',
                'type' => 'individual',
            ]);

        $response->assertRedirect(route('admin.customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'name' => 'Khách hàng Test',
            'phone' => '0912345678',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_admin_can_update_customer(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.customers.update', $customer), [
                'name' => 'Tên Mới',
                'phone' => '0987654321',
                'type' => 'business',
            ]);

        $response->assertRedirect(route('admin.customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Tên Mới',
            'type' => 'business',
        ]);
    }

    public function test_admin_can_delete_customer(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.customers.destroy', $customer));

        $response->assertRedirect(route('admin.customers.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('customers', ['id' => $customer->id]);
    }

    public function test_staff_can_view_customers(): void
    {
        $response = $this->actingAs($this->staff)
            ->get(route('admin.customers.index'));

        $response->assertStatus(200);
    }

    public function test_staff_cannot_create_customer(): void
    {
        $response = $this->actingAs($this->staff)
            ->post(route('admin.customers.store'), [
                'name' => 'Khách hàng Test',
                'phone' => '0912345678',
                'type' => 'individual',
            ]);

        $response->assertStatus(403);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.customers.store'), []);

        $response->assertSessionHasErrors(['name', 'phone']);
    }

    public function test_search_customers_by_name(): void
    {
        Customer::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Nguyễn Văn A']);
        Customer::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Trần Văn B']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.customers.index', ['search' => 'Nguyễn']));

        $response->assertStatus(200);
        $response->assertSee('Nguyễn Văn A');
    }

    public function test_filter_customers_by_type(): void
    {
        Customer::factory()->create(['tenant_id' => $this->tenant->id, 'type' => 'individual']);
        Customer::factory()->create(['tenant_id' => $this->tenant->id, 'type' => 'business']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.customers.index', ['type' => 'business']));

        $response->assertStatus(200);
    }
}

