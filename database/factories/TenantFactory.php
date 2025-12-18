<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        $name = $this->faker->company();
        $slug = Str::slug($name);

        return [
            'id' => (string) Str::uuid(),
            'name' => $name,
            'slug' => $slug . '-' . $this->faker->unique()->numberBetween(1, 9999),
            'domain' => $slug . '.local',
            'settings' => json_encode([
                'currency' => 'VND',
                'timezone' => 'Asia/Ho_Chi_Minh',
            ]),
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

