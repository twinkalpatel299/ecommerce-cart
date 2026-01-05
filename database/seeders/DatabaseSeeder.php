<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;  // ← ADD THIS LINE
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample products
        $products = [
            ['name' => 'iPhone 15 Pro', 'description' => 'Latest iPhone model', 'price' => 999.99, 'stock_quantity' => 5, 'low_stock_threshold' => 3],
            ['name' => 'MacBook Air M3', 'description' => 'Lightweight laptop', 'price' => 1299.99, 'stock_quantity' => 8, 'low_stock_threshold' => 2],
            ['name' => 'AirPods Pro 2', 'description' => 'Noise cancelling earbuds', 'price' => 249.99, 'stock_quantity' => 15, 'low_stock_threshold' => 5],
            ['name' => 'Apple Watch Ultra', 'description' => 'Premium smartwatch', 'price' => 799.99, 'stock_quantity' => 3, 'low_stock_threshold' => 2],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
