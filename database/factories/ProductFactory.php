<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(nb: 2, asText: true).' Rice';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::random(5),
            'image_path' => 'rice.png',
            'status' => $this->faker->randomElement(['available', 'to_arrive']),
            'price_per_kilo' => $this->faker->randomFloat(2, 20, 120),
            'stock_in_kilos' => $this->faker->numberBetween(50, 500),
            'seller_name' => $this->faker->company(),
            'seller_contact' => $this->faker->phoneNumber(),
            'seller_address' => $this->faker->city().', '.$this->faker->state(),
            'harvested_at' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'description' => $this->faker->sentence(12),
        ];
    }
}

