<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin (no tenant)
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'status' => 'active',
                'locale' => 'vi',
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Demo Tenant Users
        $demoAdmin = User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'tenant_id' => 'demo',
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'phone' => '0901234567',
                'status' => 'active',
                'locale' => 'vi',
            ]
        );
        $demoAdmin->assignRole('admin');

        $demoManager = User::updateOrCreate(
            ['email' => 'manager@demo.com'],
            [
                'tenant_id' => 'demo',
                'name' => 'Nguyễn Văn Quản Lý',
                'password' => Hash::make('password'),
                'phone' => '0901234568',
                'status' => 'active',
                'locale' => 'vi',
            ]
        );
        $demoManager->assignRole('manager');

        $demoStaff = User::updateOrCreate(
            ['email' => 'staff@demo.com'],
            [
                'tenant_id' => 'demo',
                'name' => 'Trần Thị Nhân Viên',
                'password' => Hash::make('password'),
                'phone' => '0901234569',
                'status' => 'active',
                'locale' => 'vi',
            ]
        );
        $demoStaff->assignRole('staff');

        // ACME Tenant Users
        $acmeAdmin = User::updateOrCreate(
            ['email' => 'admin@acme.com'],
            [
                'tenant_id' => 'acme',
                'name' => 'ACME Admin',
                'password' => Hash::make('password'),
                'phone' => '0909876543',
                'status' => 'active',
                'locale' => 'vi',
            ]
        );
        $acmeAdmin->assignRole('admin');
    }
}

