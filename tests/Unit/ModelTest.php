<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shipper;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class ModelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = $this->createTenant();
        $this->setTenant($this->tenant);
    }

    public function test_user_belongs_to_tenant(): void
    {
        $user = User::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->assertInstanceOf(Tenant::class, $user->tenant);
        $this->assertEquals($this->tenant->id, $user->tenant->id);
    }

    public function test_shipper_belongs_to_tenant(): void
    {
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->assertInstanceOf(Tenant::class, $shipper->tenant);
        $this->assertEquals($this->tenant->id, $shipper->tenant->id);
    }

    public function test_customer_belongs_to_tenant(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->assertInstanceOf(Tenant::class, $customer->tenant);
        $this->assertEquals($this->tenant->id, $customer->tenant->id);
    }

    public function test_product_belongs_to_tenant(): void
    {
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->assertInstanceOf(Tenant::class, $product->tenant);
        $this->assertEquals($this->tenant->id, $product->tenant->id);
    }

    public function test_order_belongs_to_customer(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
        ]);

        $this->assertInstanceOf(Customer::class, $order->customer);
        $this->assertEquals($customer->id, $order->customer->id);
    }

    public function test_order_belongs_to_shipper(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
            'shipper_id' => $shipper->id,
        ]);

        $this->assertInstanceOf(Shipper::class, $order->shipper);
        $this->assertEquals($shipper->id, $order->shipper->id);
    }

    public function test_order_has_many_items(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 2,
            'price' => 100000,
            'total' => 200000,
        ]);

        $this->assertCount(1, $order->items);
        $this->assertEquals(200000, $order->items->first()->total);
    }

    public function test_customer_has_many_orders(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        Order::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
        ]);

        $this->assertCount(3, $customer->orders);
    }

    public function test_shipper_has_many_orders(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);
        Order::factory()->count(2)->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
            'shipper_id' => $shipper->id,
        ]);

        $this->assertCount(2, $shipper->orders);
    }

    public function test_tenant_has_many_users(): void
    {
        User::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

        $this->assertGreaterThanOrEqual(3, $this->tenant->users->count());
    }

    public function test_soft_delete_shipper(): void
    {
        $shipper = Shipper::factory()->create(['tenant_id' => $this->tenant->id]);
        $shipperId = $shipper->id;

        $shipper->delete();

        $this->assertSoftDeleted('shippers', ['id' => $shipperId]);
        $this->assertNull(Shipper::find($shipperId));
        $this->assertNotNull(Shipper::withTrashed()->find($shipperId));
    }

    public function test_soft_delete_customer(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $customerId = $customer->id;

        $customer->delete();

        $this->assertSoftDeleted('customers', ['id' => $customerId]);
    }

    public function test_soft_delete_product(): void
    {
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);
        $productId = $product->id;

        $product->delete();

        $this->assertSoftDeleted('products', ['id' => $productId]);
    }

    public function test_soft_delete_order(): void
    {
        $customer = Customer::factory()->create(['tenant_id' => $this->tenant->id]);
        $order = Order::factory()->create([
            'tenant_id' => $this->tenant->id,
            'customer_id' => $customer->id,
        ]);
        $orderId = $order->id;

        $order->delete();

        $this->assertSoftDeleted('orders', ['id' => $orderId]);
    }
}

