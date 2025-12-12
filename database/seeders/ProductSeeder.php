<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Make sure categories exist before running this seeder.
        if (Category::count() == 0) {
            $this->command->info('No categories found. Please seed categories first.');
            // Optionally run CategorySeeder
            // $this->call(CategorySeeder::class);
            return;
        }

        $cats = Category::active()->pluck('id');

        $products = [
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'brand' => 'Samsung',
                'is_active' => true,
                'is_featured' => true,
                'description' => 'The latest flagship from Samsung with advanced AI features.',
                'specifications' => '{"RAM": "12GB", "Storage": "256GB"}',
                'variants' => [
                    ['sku' => 'SS-S24U-256-BLK', 'price' => 29990000, 'stock' => 15],
                    ['sku' => 'SS-S24U-512-BLK', 'price' => 32990000, 'stock' => 10],
                ]
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'brand' => 'Apple',
                'is_active' => true,
                'is_featured' => true,
                'description' => 'The best iPhone yet, with a powerful A17 Pro chip.',
                'specifications' => '{"RAM": "8GB", "Storage": "256GB"}',
                'variants' => [
                    ['sku' => 'AP-15PM-256-BLU', 'price' => 31990000, 'sale_price' => 30990000, 'stock' => 20],
                    ['sku' => 'AP-15PM-512-BLU', 'price' => 34990000, 'stock' => 12],
                ]
            ],
            [
                'name' => 'Dell XPS 15 Laptop',
                'brand' => 'Dell',
                'is_active' => true,
                'is_featured' => false,
                'description' => 'A powerful and stunning laptop for creators.',
                'specifications' => '{"CPU": "Intel Core i7", "RAM": "16GB", "Storage": "1TB SSD"}',
                'variants' => [
                    ['sku' => 'DELL-XPS15-16-1T', 'price' => 45500000, 'stock' => 8],
                ]
            ],
        ];

        foreach ($products as $productData) {
            // Create the product
            $product = Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'category_id' => $cats->random(),
                'brand' => $productData['brand'],
                'is_active' => $productData['is_active'],
                'is_featured' => $productData['is_featured'],
                'description' => $productData['description'],
                'specifications' => $productData['specifications'],
            ]);

            // Create variants for the product
            foreach ($productData['variants'] as $variantData) {
                $product->variants()->create($variantData);
            }
        }
    }
}
