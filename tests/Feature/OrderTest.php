<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipper;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class OrderTest extends TestCase
{
    protected User $admin;
    protected User $staff;
    protected Customer $customer;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = $this->createTenant();
        $this->setTenant($this->tenant);
        $this->admin = $this->createAdminUser($this->tenant);
        $this->staff = $this->createStaffUser($this->tenant);
        $this->customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->product = Product::factory()->create(['tenant_id' => $this->tenant->id, 'price' => 100000]);
    }

    public function test_admin_can_view_orders_list(): void
    {
        Order::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.orders.index');
        $response->assertViewHas('orders');
    }

    public function test_admin_can_create_order(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.orders.store'), [
                'customer_id' => $this->customer->id,
                'shipping_address' => '123 Đường ABC, Quận 1',
                'shipping_city' => 'TP.HCM',
                'items' => [
                    [
                        'product_id' => $this->product->id,
                        'quantity' => 2,
                        'price' => 100000,
                    ],
                ],
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'customer_id' => $this->customer->id,
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_admin_can_update_order_status(): void
    {
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.orders.update', $order), [
                'customer_id' => $this->customer->id,
                'shipping_address' => $order->shipping_address,
                'status' => 'confirmed',
            ]);

        $response->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_delete_order(): void
    {
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.orders.destroy', $order));

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }

    public function test_staff_can_view_orders(): void
    {
        $response = $this->actingAs($this->staff)
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
    }

    public function test_staff_cannot_create_order(): void
    {
        $response = $this->actingAs($this->staff)
            ->post(route('admin.orders.store'), [
                'customer_id' => $this->customer->id,
                'shipping_address' => '123 Đường ABC',
                'items' => [
                    ['product_id' => $this->product->id, 'quantity' => 1, 'price' => 100000],
                ],
            ]);

        $response->assertStatus(403);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.orders.store'), []);

        $response->assertSessionHasErrors(['customer_id', 'shipping_address', 'items']);
    }

    public function test_filter_orders_by_status(): void
    {
        Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
            'status' => 'pending',
        ]);
        Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $this->customer->id,
            'status' => 'delivered',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['status' => 'pending']));

        $response->assertStatus(200);
    }
}

