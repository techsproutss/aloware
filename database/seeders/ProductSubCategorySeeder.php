<?php

namespace Database\Seeders;

use App\Models\ProductSubCategory;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductSubCategorySeeder extends Seeder
{
    public function run()
    {
        // Get category IDs
        $pressureCookers = ProductCategory::where('name', 'Pressure Cookers')->first()->id;
        $kadhai = ProductCategory::where('name', 'Kadhai')->first()->id;
        $fryPans = ProductCategory::where('name', 'Fry Pans')->first()->id;
        $saucePans = ProductCategory::where('name', 'Sauce Pans')->first()->id;
        $tope = ProductCategory::where('name', 'Tope')->first()->id;
        $cookwareSets = ProductCategory::where('name', 'Cookware Sets')->first()->id;
        $triPlyCookware = ProductCategory::where('name', 'Tri-Ply Cookware')->first()->id;
        $inductionCompatible = ProductCategory::where('name', 'Induction Compatible')->first()->id;

        $subcategories = [
            // Pressure Cookers
            [
                'product_category_id' => $pressureCookers,
                'name' => 'Classic Cooker',
                'description' => 'Traditional pressure cookers with whistle system',
                'status' => 'active',
            ],
            [
                'product_category_id' => $pressureCookers,
                'name' => 'Contura Cooker',
                'description' => 'Modern pressure cookers with advanced safety features',
                'status' => 'active',
            ],
            [
                'product_category_id' => $pressureCookers,
                'name' => '3 Liter Cookers',
                'description' => 'Compact 3-liter pressure cookers for small families',
                'status' => 'active',
            ],
            [
                'product_category_id' => $pressureCookers,
                'name' => '5 Liter Cookers',
                'description' => 'Standard 5-liter pressure cookers for medium families',
                'status' => 'active',
            ],

            // Kadhai
            [
                'product_category_id' => $kadhai,
                'name' => 'Tester Size',
                'description' => 'Small kadhai for single portions - 22cm diameter',
                'status' => 'active',
            ],
            [
                'product_category_id' => $kadhai,
                'name' => 'Snack Size',
                'description' => 'Medium kadhai for snacks and small meals - 24cm diameter',
                'status' => 'active',
            ],
            [
                'product_category_id' => $kadhai,
                'name' => 'Meal Size',
                'description' => 'Large kadhai for family meals - 26cm diameter',
                'status' => 'active',
            ],
            [
                'product_category_id' => $kadhai,
                'name' => 'Feast Size',
                'description' => 'Extra large kadhai for feasts - 28cm diameter',
                'status' => 'active',
            ],
            [
                'product_category_id' => $kadhai,
                'name' => 'Banquet Size',
                'description' => 'Professional size kadhai for banquets - 30cm diameter',
                'status' => 'active',
            ],

            // Fry Pans
            [
                'product_category_id' => $fryPans,
                'name' => 'Solo Fry Pan',
                'description' => '20cm fry pan for individual cooking',
                'status' => 'active',
            ],
            [
                'product_category_id' => $fryPans,
                'name' => 'Prime Fry Pan',
                'description' => '22cm fry pan for small family cooking',
                'status' => 'active',
            ],
            [
                'product_category_id' => $fryPans,
                'name' => 'Grand Fry Pan',
                'description' => '24cm fry pan for family cooking',
                'status' => 'active',
            ],

            // Sauce Pans
            [
                'product_category_id' => $saucePans,
                'name' => 'Solo Sauce Pan',
                'description' => '16cm sauce pan for small quantities',
                'status' => 'active',
            ],
            [
                'product_category_id' => $saucePans,
                'name' => 'Prime Sauce Pan',
                'description' => '18cm sauce pan for medium quantities',
                'status' => 'active',
            ],
            [
                'product_category_id' => $saucePans,
                'name' => 'Grand Sauce Pan',
                'description' => '20cm sauce pan for large quantities',
                'status' => 'active',
            ],

            // Tope
            [
                'product_category_id' => $tope,
                'name' => 'Tester Tope',
                'description' => '18cm tope for small portions',
                'status' => 'active',
            ],
            [
                'product_category_id' => $tope,
                'name' => 'Snack Tope',
                'description' => '20cm tope for snacks and light meals',
                'status' => 'active',
            ],
            [
                'product_category_id' => $tope,
                'name' => 'Meal Tope',
                'description' => '22cm tope for family meals',
                'status' => 'active',
            ],
            [
                'product_category_id' => $tope,
                'name' => 'Feast Tope',
                'description' => '24cm tope for large gatherings',
                'status' => 'active',
            ],
            [
                'product_category_id' => $tope,
                'name' => 'Banquet Tope',
                'description' => '26cm tope for banquet-style cooking',
                'status' => 'active',
            ],

            // Cookware Sets
            [
                'product_category_id' => $cookwareSets,
                'name' => 'Starter Set',
                'description' => 'Basic cookware set for new kitchens',
                'status' => 'active',
            ],
            [
                'product_category_id' => $cookwareSets,
                'name' => 'Family Set',
                'description' => 'Complete cookware set for family kitchens',
                'status' => 'active',
            ],
            [
                'product_category_id' => $cookwareSets,
                'name' => 'Professional Set',
                'description' => 'Premium cookware set for professional use',
                'status' => 'active',
            ],

            // Tri-Ply Cookware
            [
                'product_category_id' => $triPlyCookware,
                'name' => 'Tri-Ply Sauce Pans',
                'description' => 'Tri-ply sauce pans with aluminum core',
                'status' => 'active',
            ],
            [
                'product_category_id' => $triPlyCookware,
                'name' => 'Tri-Ply Fry Pans',
                'description' => 'Tri-ply fry pans for even heat distribution',
                'status' => 'active',
            ],
            [
                'product_category_id' => $triPlyCookware,
                'name' => 'Tri-Ply Kadhai',
                'description' => 'Tri-ply kadhai with superior heat retention',
                'status' => 'active',
            ],

            // Induction Compatible
            [
                'product_category_id' => $inductionCompatible,
                'name' => 'Induction Pressure Cookers',
                'description' => 'Pressure cookers with magnetic base for induction',
                'status' => 'active',
            ],
            [
                'product_category_id' => $inductionCompatible,
                'name' => 'Induction Cookware Sets',
                'description' => 'Complete cookware sets for induction cooktops',
                'status' => 'active',
            ],
        ];

        foreach ($subcategories as $subcategory) {
            ProductSubCategory::create($subcategory);
        }
    }
}