<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Categories
        $categories = [
            ['name' => 'Electronics',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Clothing',      'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Books',         'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Home & Garden', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);

        // Seed Products
        $products = [
            ['category_id' => 1, 'name' => 'Smartphone X12',  'price' => 29999.99, 'stock' => 50,  'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'Laptop Pro 15',   'price' => 89999.00, 'stock' => 20,  'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'Wireless Earbuds', 'price' => 4999.00, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'Cotton T-Shirt',  'price' => 499.00,  'stock' => 200, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'Denim Jeans',     'price' => 1299.00, 'stock' => 80,  'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'Clean Code',      'price' => 850.00,  'stock' => 30,  'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'Laravel Up & Running', 'price' => 1200.00, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 4, 'name' => 'Garden Hose 20m', 'price' => 1500.00, 'stock' => 0,   'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('products')->insert($products);
    }
}
