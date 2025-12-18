<?php

namespace Tests\Feature;

use App\Models\Shipper;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class ShipperTest extends TestCase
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

    public function test_admin_can_view_shippers_list(): void
    {
        Shipper::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.shippers.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.shippers.index');
        $response->assertViewHas('shippers');
    }

    public function test_admin_can_create_shipper(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.shippers.store'), [
                'name' => 'Nguyễn Văn A',
                'phone' => '0912345678',
                'email' => 'shipper@test.local',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('admin.shippers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('shippers', [
            'name' => 'Nguyễn Văn A',
            'phone' => '0912345678',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_admin_can_update_shipper(): void
    {
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.shippers.update', $shipper), [
                'name' => 'Tên Mới',
                'phone' => '0987654321',
                'status' => 'on_leave',
            ]);

        $response->assertRedirect(route('admin.shippers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('shippers', [
            'id' => $shipper->id,
            'name' => 'Tên Mới',
            'status' => 'on_leave',
        ]);
    }

    public function test_admin_can_delete_shipper(): void
    {
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.shippers.destroy', $shipper));

        $response->assertRedirect(route('admin.shippers.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('shippers', ['id' => $shipper->id]);
    }

    public function test_staff_can_view_shippers(): void
    {
        $response = $this->actingAs($this->staff)
            ->get(route('admin.shippers.index'));

        $response->assertStatus(200);
    }

    public function test_staff_cannot_create_shipper(): void
    {
        $response = $this->actingAs($this->staff)
            ->post(route('admin.shippers.store'), [
                'name' => 'Nguyễn Văn A',
                'phone' => '0912345678',
                'status' => 'active',
            ]);

        $response->assertStatus(403);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.shippers.store'), []);

        $response->assertSessionHasErrors(['name', 'phone', 'status']);
    }

    public function test_validation_fails_with_invalid_phone(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.shippers.store'), [
                'name' => 'Test',
                'phone' => '123',
                'status' => 'active',
            ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_search_shippers_by_name(): void
    {
        Shipper::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Nguyễn Văn A']);
        Shipper::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Trần Văn B']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.shippers.index', ['search' => 'Nguyễn']));

        $response->assertStatus(200);
        $response->assertSee('Nguyễn Văn A');
    }

    public function test_filter_shippers_by_status(): void
    {
        Shipper::factory()->create(['tenant_id' => $this->tenant->id, 'status' => 'active']);
        Shipper::factory()->create(['tenant_id' => $this->tenant->id, 'status' => 'blocked']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.shippers.index', ['status' => 'active']));

        $response->assertStatus(200);
    }
}

