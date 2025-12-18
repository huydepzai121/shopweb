<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Shipper;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(100000, 5000000);
        $shippingFee = $this->faker->randomElement([0, 15000, 25000, 30000]);
        $discount = $this->faker->randomElement([0, 10000, 50000, 100000]);

        return [
            'tenant_id' => Tenant::factory(),
            'customer_id' => Customer::factory(),
            'shipper_id' => null,
            'order_number' => 'DH' . now()->format('Ymd') . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'processing', 'shipping', 'delivered', 'cancelled']),
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'discount' => $discount,
            'total' => $subtotal + $shippingFee - $discount,
            'shipping_address' => $this->faker->streetAddress(),
            'shipping_district' => $this->faker->randomElement(['Quận 1', 'Quận 3', 'Quận 7']),
            'shipping_city' => $this->faker->randomElement(['TP.HCM', 'Hà Nội', 'Đà Nẵng']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);
    }

    public function shipping(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'shipping',
            'shipper_id' => Shipper::factory(),
            'shipped_at' => now(),
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}

