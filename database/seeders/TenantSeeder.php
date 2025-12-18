<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'id' => 'demo',
                'name' => 'Demo Company',
                'slug' => 'demo',
                'domain' => 'demo.localhost',
                'settings' => [
                    'currency' => 'VND',
                    'timezone' => 'Asia/Ho_Chi_Minh',
                    'date_format' => 'd/m/Y',
                ],
                'is_active' => true,
            ],
            [
                'id' => 'acme',
                'name' => 'ACME Corporation',
                'slug' => 'acme',
                'domain' => 'acme.localhost',
                'settings' => [
                    'currency' => 'VND',
                    'timezone' => 'Asia/Ho_Chi_Minh',
                    'date_format' => 'd/m/Y',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($tenants as $tenant) {
            Tenant::updateOrCreate(
                ['id' => $tenant['id']],
                $tenant
            );
        }
    }
}

