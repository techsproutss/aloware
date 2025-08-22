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
                'name' => 'Pressure Cookers',
                'description' => 'Classic and Contura pressure cookers for efficient cooking',
                'image' => 'uploads/categories/pressure-cookers.jpg',
                'status' => true,
            ],
            [
                'name' => 'Kadhai',
                'description' => 'Traditional kadhai for deep frying and stir-frying',
                'image' => 'uploads/categories/kadhai.jpg',
                'status' => true,
            ],
            [
                'name' => 'Fry Pans',
                'description' => 'Non-stick and stainless steel fry pans for everyday cooking',
                'image' => 'uploads/categories/fry-pans.jpg',
                'status' => true,
            ],
            [
                'name' => 'Sauce Pans',
                'description' => 'Premium sauce pans with tri-ply construction',
                'image' => 'uploads/categories/sauce-pans.jpg',
                'status' => true,
            ],
            [
                'name' => 'Tope',
                'description' => 'Versatile tope for boiling, steaming and general cooking',
                'image' => 'uploads/categories/tope.jpg',
                'status' => true,
            ],
            [
                'name' => 'Cookware Sets',
                'description' => 'Complete cookware sets for modern kitchens',
                'image' => 'uploads/categories/cookware-sets.jpg',
                'status' => true,
            ],
            [
                'name' => 'Tri-Ply Cookware',
                'description' => 'Premium tri-ply stainless steel cookware with aluminum core',
                'image' => 'uploads/categories/tri-ply-cookware.jpg',
                'status' => true,
            ],
            [
                'name' => 'Induction Compatible',
                'description' => 'Cookware specially designed for induction cooktops',
                'image' => 'uploads/categories/induction-compatible.jpg',
                'status' => true,
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::create($category);
        }
    }
}