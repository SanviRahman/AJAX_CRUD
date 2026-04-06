<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop',
                'category' => 'Electronics',
                'price' => 55000,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Mouse',
                'category' => 'Electronics',
                'price' => 800,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Keyboard',
                'category' => 'Electronics',
                'price' => 1500,
                'status' => 'inactive',
                'image' => null,
            ],
            [
                'name' => 'T-Shirt',
                'category' => 'Fashion',
                'price' => 500,
                'status' => 'active',
                'image' => null,
            ],
            [
                'name' => 'Shoes',
                'category' => 'Fashion',
                'price' => 2200,
                'status' => 'inactive',
                'image' => null,
            ],
            [
                'name' => 'Book',
                'category' => 'Education',
                'price' => 350,
                'status' => 'active',
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}