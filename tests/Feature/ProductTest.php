<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class ProductTest extends TestCase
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

    public function test_admin_can_view_products_list(): void
    {
        Product::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.products.index');
        $response->assertViewHas('products');
    }

    public function test_admin_can_create_product(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'sku' => 'SP001',
                'name' => 'Sản phẩm Test',
                'price' => 100000,
                'quantity' => 50,
                'category' => 'Điện tử',
                'is_active' => true,
            ]);

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'sku' => 'SP001',
            'name' => 'Sản phẩm Test',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.products.update', $product), [
                'sku' => $product->sku,
                'name' => 'Tên Mới',
                'price' => 200000,
                'quantity' => 100,
                'is_active' => false,
            ]);

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Tên Mới',
            'price' => 200000,
        ]);
    }

    public function test_admin_can_delete_product(): void
    {
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_staff_can_view_products(): void
    {
        $response = $this->actingAs($this->staff)
            ->get(route('admin.products.index'));

        $response->assertStatus(200);
    }

    public function test_staff_cannot_create_product(): void
    {
        $response = $this->actingAs($this->staff)
            ->post(route('admin.products.store'), [
                'sku' => 'SP001',
                'name' => 'Sản phẩm Test',
                'price' => 100000,
                'quantity' => 50,
            ]);

        $response->assertStatus(403);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.products.store'), []);

        $response->assertSessionHasErrors(['sku', 'name', 'price']);
    }

    public function test_sku_must_be_unique(): void
    {
        Product::factory()->create(['tenant_id' => $this->tenant->id, 'sku' => 'SP001']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'sku' => 'SP001',
                'name' => 'Sản phẩm Test',
                'price' => 100000,
            ]);

        $response->assertSessionHasErrors('sku');
    }

    public function test_search_products_by_name(): void
    {
        Product::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Điện thoại iPhone']);
        Product::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Laptop Dell']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['search' => 'iPhone']));

        $response->assertStatus(200);
        $response->assertSee('Điện thoại iPhone');
    }

    public function test_filter_products_by_category(): void
    {
        Product::factory()->create(['tenant_id' => $this->tenant->id, 'category' => 'Điện tử']);
        Product::factory()->create(['tenant_id' => $this->tenant->id, 'category' => 'Thời trang']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['category' => 'Điện tử']));

        $response->assertStatus(200);
    }
}

