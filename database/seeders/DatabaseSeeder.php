<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Electrónica',
            'Ropa',
            'Alimentos',
            'Hogar',
            'Deportes',
        ];

        $categories = collect($categoryNames)->map(function ($name) {
            return Category::updateOrCreate([
                'name' => $name,
            ], [
                'slug' => Str::slug($name),
                'description' => 'Categoría de productos de ' . strtolower($name),
            ]);
        });

        Product::factory()
            ->count(20)
            ->state(fn () => [
                'category_id' => $categories->random()->id,
            ])
            ->create();

        Product::factory()
            ->count(3)
            ->inactive()
            ->state(fn () => [
                'category_id' => $categories->random()->id,
            ])
            ->create();

        $customers = Customer::factory()
            ->count(10)
            ->create();

        for ($i = 1; $i <= 15; $i++) {
            $order = Order::factory()->create([
                'customer_id' => $customers->random()->id,
            ]);

            $selectedProducts = Product::where('active', true)
                ->inRandomOrder()
                ->limit(rand(1, 4))
                ->get();

            $total = 0;

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $unitPrice = $product->price;
                $subtotal = $quantity * $unitPrice;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ]);

                $total += $subtotal;
            }

            $order->update([
                'total' => $total,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => fake()->randomElement([
                    'cash',
                    'card',
                    'transfer',
                ]),
                'amount' => $total,
                'status' => $order->status === 'completed' ? 'completed' : fake()->randomElement([
                    'pending',
                    'failed',
                ]),
                'paid_at' => $order->status === 'completed' ? now() : null,
            ]);
        }
    }
}
