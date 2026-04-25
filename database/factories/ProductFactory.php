<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $products = [
            'Teclado mecánico',
            'Mouse inalámbrico',
            'Monitor LED',
            'Camisa casual',
            'Pantalón deportivo',
            'Arroz premium',
            'Aceite vegetal',
            'Silla de escritorio',
            'Pelota de fútbol',
            'Cuaderno universitario',
            'Auriculares Bluetooth',
            'Mochila escolar',
            'Cargador USB',
            'Lámpara LED',
            'Zapatos deportivos',
        ];

        return [
            'category_id' => Category::factory(),
            'name' => fake()->randomElement($products),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####-???')),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 1500),
            'stock' => fake()->numberBetween(0, 100),
            'active' => fake()->boolean(90),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
            'stock' => 0,
        ]);
    }
}