<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Shipper;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedShippers();
        $this->seedCustomers();
        $this->seedProducts();
    }

    private function seedShippers(): void
    {
        $shippers = [
            [
                'tenant_id' => 'demo',
                'code' => 'SHP001',
                'name' => 'Nguyễn Văn Giao',
                'phone' => '0912345001',
                'email' => 'giao1@demo.com',
                'address' => '123 Nguyễn Trãi, Quận 1',
                'license_plate' => '59A-12345',
                'vehicle_type' => 'Xe máy',
                'status' => 'active',
                'working_areas' => ['Quận 1', 'Quận 3', 'Quận 5'],
            ],
            [
                'tenant_id' => 'demo',
                'code' => 'SHP002',
                'name' => 'Trần Văn Phát',
                'phone' => '0912345002',
                'email' => 'phat@demo.com',
                'address' => '456 Lê Lợi, Quận 3',
                'license_plate' => '59B-67890',
                'vehicle_type' => 'Xe máy',
                'status' => 'active',
                'working_areas' => ['Quận 3', 'Quận 10', 'Tân Bình'],
            ],
        ];

        foreach ($shippers as $shipper) {
            Shipper::updateOrCreate(
                ['tenant_id' => $shipper['tenant_id'], 'code' => $shipper['code']],
                $shipper
            );
        }
    }

    private function seedCustomers(): void
    {
        $customers = [
            [
                'tenant_id' => 'demo',
                'code' => 'KH001',
                'name' => 'Công ty TNHH ABC',
                'phone' => '0281234567',
                'email' => 'abc@company.com',
                'address' => '789 Điện Biên Phủ',
                'district' => 'Quận Bình Thạnh',
                'city' => 'TP. Hồ Chí Minh',
                'type' => 'company',
                'tax_code' => '0123456789',
            ],
            [
                'tenant_id' => 'demo',
                'code' => 'KH002',
                'name' => 'Lê Thị Hoa',
                'phone' => '0909123456',
                'email' => 'hoa@gmail.com',
                'address' => '321 Nguyễn Văn Cừ',
                'district' => 'Quận 5',
                'city' => 'TP. Hồ Chí Minh',
                'type' => 'individual',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['tenant_id' => $customer['tenant_id'], 'code' => $customer['code']],
                $customer
            );
        }
    }

    private function seedProducts(): void
    {
        $products = [
            [
                'tenant_id' => 'demo',
                'sku' => 'SP001',
                'name' => 'Sản phẩm A',
                'description' => 'Mô tả sản phẩm A',
                'price' => 150000,
                'cost' => 100000,
                'quantity' => 100,
                'unit' => 'cái',
                'category' => 'Điện tử',
                'is_active' => true,
            ],
            [
                'tenant_id' => 'demo',
                'sku' => 'SP002',
                'name' => 'Sản phẩm B',
                'description' => 'Mô tả sản phẩm B',
                'price' => 250000,
                'cost' => 180000,
                'quantity' => 50,
                'unit' => 'hộp',
                'category' => 'Thực phẩm',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['tenant_id' => $product['tenant_id'], 'sku' => $product['sku']],
                $product
            );
        }
    }
}

