<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'code' => 'KH' . str_pad($this->faker->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'name' => $this->faker->name(),
            'phone' => '09' . $this->faker->numerify('########'),
            'email' => $this->faker->unique()->safeEmail(),
            'address' => $this->faker->streetAddress(),
            'district' => $this->faker->randomElement(['Quận 1', 'Quận 3', 'Quận 7', 'Quận Bình Thạnh']),
            'city' => $this->faker->randomElement(['TP.HCM', 'Hà Nội', 'Đà Nẵng']),
            'type' => $this->faker->randomElement(['individual', 'company']),
            'tax_code' => $this->faker->optional()->numerify('##########'),
            'total_orders' => $this->faker->numberBetween(0, 100),
            'total_spent' => $this->faker->numberBetween(0, 50000000),
        ];
    }

    public function individual(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'individual',
            'tax_code' => null,
        ]);
    }

    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'company',
            'tax_code' => $this->faker->numerify('##########'),
        ]);
    }
}

