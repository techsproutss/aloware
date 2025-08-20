<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Pooja Thali Sets',
                'description' => 'Traditional brass and copper pooja thali sets for religious ceremonies and daily worship',
                'image' => 'uploads/categories/pooja-thali.jpg',
                'status' => true,
            ],
            [
                'name' => 'Incense Burners',
                'description' => 'Decorative incense burners and dhoop stands in various metals and designs',
                'image' => 'uploads/categories/incense-burners.jpg',
                'status' => true,
            ],
            [
                'name' => 'Copper Items',
                'description' => 'Pure copper kitchenware, water bottles, and decorative items with health benefits',
                'image' => 'uploads/categories/copper-items.jpg',
                'status' => true,
            ],
            [
                'name' => 'Steel Items',
                'description' => 'Stainless steel kitchen accessories, storage containers, and dining sets',
                'image' => 'uploads/categories/steel-items.jpg',
                'status' => true,
            ],
            [
                'name' => 'Brass Decoratives',
                'description' => 'Handcrafted brass decorative items, sculptures, and home decor pieces',
                'image' => 'uploads/categories/brass-decoratives.jpg',
                'status' => true,
            ],
            [
                'name' => 'German Silver',
                'description' => 'Premium German silver items including jewelry, decorative pieces, and utensils',
                'image' => 'uploads/categories/german-silver.jpg',
                'status' => true,
            ],
            [
                'name' => 'Iron & Cast Iron',
                'description' => 'Heavy-duty iron cookware, cast iron kadais, and traditional iron items',
                'image' => 'uploads/categories/iron-items.jpg',
                'status' => true,
            ],
            [
                'name' => 'Gift Sets',
                'description' => 'Curated gift sets combining various metal items for special occasions',
                'image' => 'uploads/categories/gift-sets.jpg',
                'status' => true,
            ],
            [
                'name' => 'Storage Solutions',
                'description' => 'Metal storage containers, spice boxes, and organization solutions',
                'image' => 'uploads/categories/storage-solutions.jpg',
                'status' => true,
            ],
            [
                'name' => 'Traditional Utensils',
                'description' => 'Authentic traditional cooking and serving utensils in various metals',
                'image' => 'uploads/categories/traditional-utensils.jpg',
                'status' => true,
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::create($category);
        }
    }
}