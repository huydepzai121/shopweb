<?php

namespace Database\Factories;

use App\Models\Shipper;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipperFactory extends Factory
{
    protected $model = Shipper::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'code' => 'SHP' . str_pad($this->faker->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'name' => $this->faker->name(),
            'phone' => '09' . $this->faker->numerify('########'),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->address(),
            'license_plate' => $this->faker->regexify('[0-9]{2}[A-Z]{1}-[0-9]{5}'),
            'vehicle_type' => $this->faker->randomElement(['Xe máy', 'Xe tải nhỏ', 'Xe tải lớn']),
            'status' => $this->faker->randomElement(['active', 'delivering', 'on_leave', 'blocked']),
            'rating' => $this->faker->randomFloat(2, 3, 5),
            'total_orders' => $this->faker->numberBetween(0, 500),
            'working_areas' => ['Quận 1', 'Quận 3', 'Quận 7'],
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function blocked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'blocked',
        ]);
    }
}

