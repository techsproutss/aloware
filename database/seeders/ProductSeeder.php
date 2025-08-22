<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Get categories and subcategories
        $pressureCookers = ProductCategory::where('name', 'Pressure Cookers')->first();
        $classicCooker = ProductSubCategory::where('name', 'Classic Cooker')->first();
        $conturaCooker = ProductSubCategory::where('name', 'Contura Cooker')->first();

        $kadhai = ProductCategory::where('name', 'Kadhai')->first();
        $testerKadhai = ProductSubCategory::where('name', 'Tester Size')->first();
        $snackKadhai = ProductSubCategory::where('name', 'Snack Size')->first();
        $mealKadhai = ProductSubCategory::where('name', 'Meal Size')->first();
        $feastKadhai = ProductSubCategory::where('name', 'Feast Size')->first();
        $banquetKadhai = ProductSubCategory::where('name', 'Banquet Size')->first();

        $fryPans = ProductCategory::where('name', 'Fry Pans')->first();
        $soloFryPan = ProductSubCategory::where('name', 'Solo Fry Pan')->first();
        $primeFryPan = ProductSubCategory::where('name', 'Prime Fry Pan')->first();
        $grandFryPan = ProductSubCategory::where('name', 'Grand Fry Pan')->first();

        $saucePans = ProductCategory::where('name', 'Sauce Pans')->first();
        $soloSaucePan = ProductSubCategory::where('name', 'Solo Sauce Pan')->first();
        $primeSaucePan = ProductSubCategory::where('name', 'Prime Sauce Pan')->first();
        $grandSaucePan = ProductSubCategory::where('name', 'Grand Sauce Pan')->first();

        $tope = ProductCategory::where('name', 'Tope')->first();
        $testerTope = ProductSubCategory::where('name', 'Tester Tope')->first();
        $snackTope = ProductSubCategory::where('name', 'Snack Tope')->first();
        $mealTope = ProductSubCategory::where('name', 'Meal Tope')->first();
        $feastTope = ProductSubCategory::where('name', 'Feast Tope')->first();
        $banquetTope = ProductSubCategory::where('name', 'Banquet Tope')->first();

        $cookwareSets = ProductCategory::where('name', 'Cookware Sets')->first();
        $starterSet = ProductSubCategory::where('name', 'Starter Set')->first();
        $familySet = ProductSubCategory::where('name', 'Family Set')->first();

        $triPlyCookware = ProductCategory::where('name', 'Tri-Ply Cookware')->first();
        $triPlySaucePans = ProductSubCategory::where('name', 'Tri-Ply Sauce Pans')->first();

        $products = [
            // Pressure Cookers
            [
                'product_category_id' => $pressureCookers->id,
                'product_sub_category_id' => $classicCooker->id,
                'name' => 'Aloware Classic Pressure Cooker - Prime 3L',
                'product_id' => 'AL-CC-001',
                'model' => 'AL-CC-PRIME-3L',
                'short_description' => 'Classic pressure cooker with whistle system for 2-3 servings',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/classic-cooker-3l.jpg',
                'quantity' => 100,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/classic-cooker-3l-1.jpg',
                    'uploads/products/images/classic-cooker-3l-2.jpg',
                    'uploads/products/images/classic-cooker-3l-3.jpg'
                ],
                'long_description' => 'The Aloware Classic Pressure Cooker Prime 3L is perfect for small families. Features premium stainless steel construction, tri-ply bottom for even heat distribution, and traditional whistle system for safe cooking. Suitable for all cooktops including induction.',
                'price' => 2499.00,
                'discount' => 10.00,
                'tags' => ['pressure cooker', 'classic', '3 liter', 'stainless steel', 'induction compatible'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $pressureCookers->id,
                'product_sub_category_id' => $classicCooker->id,
                'name' => 'Aloware Classic Pressure Cooker - Grand 5L',
                'product_id' => 'AL-CC-002',
                'model' => 'AL-CC-GRAND-5L',
                'short_description' => 'Classic pressure cooker with whistle system for 3-4 servings',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/classic-cooker-5l.jpg',
                'quantity' => 80,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/classic-cooker-5l-1.jpg',
                    'uploads/products/images/classic-cooker-5l-2.jpg'
                ],
                'long_description' => 'The Aloware Classic Pressure Cooker Grand 5L is ideal for medium families. Features heavy-bottom construction for better heat retention, ergonomic handles, and reliable safety valve system.',
                'price' => 3299.00,
                'discount' => 12.00,
                'tags' => ['pressure cooker', 'classic', '5 liter', 'family size', 'heavy bottom'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $pressureCookers->id,
                'product_sub_category_id' => $conturaCooker->id,
                'name' => 'Aloware Contura Pressure Cooker - Prime 3L',
                'product_id' => 'AL-CT-001',
                'model' => 'AL-CT-PRIME-3L',
                'short_description' => 'Modern pressure cooker with advanced safety features for 2-3 servings',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/contura-cooker-3l.jpg',
                'quantity' => 75,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/contura-cooker-3l-1.jpg',
                    'uploads/products/images/contura-cooker-3l-2.jpg'
                ],
                'long_description' => 'The Aloware Contura Pressure Cooker features modern design with enhanced safety mechanisms. Includes pressure indicator, ergonomic handles, and premium finish suitable for contemporary kitchens.',
                'price' => 2899.00,
                'discount' => 8.00,
                'tags' => ['pressure cooker', 'contura', 'modern', 'safety features', 'contemporary'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $pressureCookers->id,
                'product_sub_category_id' => $conturaCooker->id,
                'name' => 'Aloware Contura Pressure Cooker - Grand 5L',
                'product_id' => 'AL-CT-002',
                'model' => 'AL-CT-GRAND-5L',
                'short_description' => 'Modern pressure cooker with advanced safety features for 3-4 servings',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/contura-cooker-5l.jpg',
                'quantity' => 65,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/contura-cooker-5l-1.jpg',
                    'uploads/products/images/contura-cooker-5l-2.jpg'
                ],
                'long_description' => 'The Aloware Contura Pressure Cooker Grand 5L combines style with functionality. Features innovative pressure release system, comfortable grip handles, and mirror finish for elegant appearance.',
                'price' => 3699.00,
                'discount' => 15.00,
                'tags' => ['pressure cooker', 'contura', '5 liter', 'mirror finish', 'innovative'],
                'views' => rand(100, 1000),
            ],

            // Kadhai
            [
                'product_category_id' => $kadhai->id,
                'product_sub_category_id' => $testerKadhai->id,
                'name' => 'Aloware Kadhai Tester - 22cm',
                'product_id' => 'AL-KD-001',
                'model' => 'AL-KD-TESTER-22',
                'short_description' => 'Small kadhai perfect for individual portions and testing recipes',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/kadhai-tester-22cm.jpg',
                'quantity' => 120,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/kadhai-tester-22cm-1.jpg',
                    'uploads/products/images/kadhai-tester-22cm-2.jpg'
                ],
                'long_description' => 'The Aloware Kadhai Tester 22cm is perfect for single servings and recipe testing. Features tri-ply construction for even heat distribution and sturdy handles for safe handling.',
                'price' => 1299.00,
                'discount' => 5.00,
                'tags' => ['kadhai', 'tester', '22cm', 'individual', 'tri-ply'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $kadhai->id,
                'product_sub_category_id' => $snackKadhai->id,
                'name' => 'Aloware Kadhai Snack - 24cm',
                'product_id' => 'AL-KD-002',
                'model' => 'AL-KD-SNACK-24',
                'short_description' => 'Medium kadhai ideal for snacks and small family meals',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/kadhai-snack-24cm.jpg',
                'quantity' => 100,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/kadhai-snack-24cm-1.jpg',
                    'uploads/products/images/kadhai-snack-24cm-2.jpg'
                ],
                'long_description' => 'The Aloware Kadhai Snack 24cm is designed for preparing snacks and small family portions. Features heavy-bottom construction and ergonomic handles for comfortable cooking.',
                'price' => 1599.00,
                'discount' => 8.00,
                'tags' => ['kadhai', 'snack', '24cm', 'family', 'heavy bottom'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $kadhai->id,
                'product_sub_category_id' => $mealKadhai->id,
                'name' => 'Aloware Kadhai Meal - 26cm',
                'product_id' => 'AL-KD-003',
                'model' => 'AL-KD-MEAL-26',
                'short_description' => 'Large kadhai perfect for family meals and everyday cooking',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/kadhai-meal-26cm.jpg',
                'quantity' => 90,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/kadhai-meal-26cm-1.jpg',
                    'uploads/products/images/kadhai-meal-26cm-2.jpg'
                ],
                'long_description' => 'The Aloware Kadhai Meal 26cm is perfect for family-size cooking. Features superior heat retention, comfortable grip handles, and induction-compatible magnetic base.',
                'price' => 1899.00,
                'discount' => 10.00,
                'tags' => ['kadhai', 'meal', '26cm', 'family size', 'induction compatible'],
                'views' => rand(100, 1000),
            ],

            // Fry Pans
            [
                'product_category_id' => $fryPans->id,
                'product_sub_category_id' => $soloFryPan->id,
                'name' => 'Aloware Fry Pan Solo - 20cm',
                'product_id' => 'AL-FP-001',
                'model' => 'AL-FP-SOLO-20',
                'short_description' => 'Compact fry pan perfect for individual cooking needs',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/fry-pan-solo-20cm.jpg',
                'quantity' => 150,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/fry-pan-solo-20cm-1.jpg',
                    'uploads/products/images/fry-pan-solo-20cm-2.jpg'
                ],
                'long_description' => 'The Aloware Fry Pan Solo 20cm is designed for single-portion cooking. Features non-stick interior, riveted handles for durability, and compatible with all cooktops.',
                'price' => 999.00,
                'discount' => 5.00,
                'tags' => ['fry pan', 'solo', '20cm', 'individual', 'non-stick'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $fryPans->id,
                'product_sub_category_id' => $primeFryPan->id,
                'name' => 'Aloware Fry Pan Prime - 22cm',
                'product_id' => 'AL-FP-002',
                'model' => 'AL-FP-PRIME-22',
                'short_description' => 'Versatile fry pan ideal for small family cooking',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/fry-pan-prime-22cm.jpg',
                'quantity' => 120,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/fry-pan-prime-22cm-1.jpg',
                    'uploads/products/images/fry-pan-prime-22cm-2.jpg'
                ],
                'long_description' => 'The Aloware Fry Pan Prime 22cm offers versatility for small family cooking. Features tri-ply bottom for even heating and ergonomic handle design for comfortable use.',
                'price' => 1299.00,
                'discount' => 8.00,
                'tags' => ['fry pan', 'prime', '22cm', 'versatile', 'tri-ply'],
                'views' => rand(100, 1000),
            ],

            // Sauce Pans
            [
                'product_category_id' => $saucePans->id,
                'product_sub_category_id' => $soloSaucePan->id,
                'name' => 'Aloware Sauce Pan Solo - 16cm',
                'product_id' => 'AL-SP-001',
                'model' => 'AL-SP-SOLO-16',
                'short_description' => 'Small sauce pan perfect for sauces and small quantities',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/sauce-pan-solo-16cm.jpg',
                'quantity' => 130,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/sauce-pan-solo-16cm-1.jpg',
                    'uploads/products/images/sauce-pan-solo-16cm-2.jpg'
                ],
                'long_description' => 'The Aloware Sauce Pan Solo 16cm is perfect for preparing sauces and heating small quantities. Features pour-friendly rim and heat-resistant handles.',
                'price' => 899.00,
                'discount' => 0.00,
                'tags' => ['sauce pan', 'solo', '16cm', 'sauces', 'pour-friendly'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $saucePans->id,
                'product_sub_category_id' => $primeSaucePan->id,
                'name' => 'Aloware Sauce Pan Prime - 18cm',
                'product_id' => 'AL-SP-002',
                'model' => 'AL-SP-PRIME-18',
                'short_description' => 'Medium sauce pan for everyday cooking needs',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/sauce-pan-prime-18cm.jpg',
                'quantity' => 110,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/sauce-pan-prime-18cm-1.jpg',
                    'uploads/products/images/sauce-pan-prime-18cm-2.jpg'
                ],
                'long_description' => 'The Aloware Sauce Pan Prime 18cm is designed for everyday cooking tasks. Features tri-ply construction for superior heat conduction and comfortable stay-cool handles.',
                'price' => 1199.00,
                'discount' => 5.00,
                'tags' => ['sauce pan', 'prime', '18cm', 'everyday', 'stay-cool handles'],
                'views' => rand(100, 1000),
            ],

            // Tope
            [
                'product_category_id' => $tope->id,
                'product_sub_category_id' => $testerTope->id,
                'name' => 'Aloware Tope Tester - 18cm',
                'product_id' => 'AL-TP-001',
                'model' => 'AL-TP-TESTER-18',
                'short_description' => 'Small tope perfect for boiling and steaming small portions',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tope-tester-18cm.jpg',
                'quantity' => 140,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tope-tester-18cm-1.jpg',
                    'uploads/products/images/tope-tester-18cm-2.jpg'
                ],
                'long_description' => 'The Aloware Tope Tester 18cm is ideal for boiling small quantities and steaming. Features heavy-bottom construction for uniform heating and comfortable handles.',
                'price' => 799.00,
                'discount' => 0.00,
                'tags' => ['tope', 'tester', '18cm', 'boiling', 'steaming'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $tope->id,
                'product_sub_category_id' => $snackTope->id,
                'name' => 'Aloware Tope Snack - 20cm',
                'product_id' => 'AL-TP-002',
                'model' => 'AL-TP-SNACK-20',
                'short_description' => 'Medium tope for snacks and light meal preparation',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tope-snack-20cm.jpg',
                'quantity' => 120,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tope-snack-20cm-1.jpg',
                    'uploads/products/images/tope-snack-20cm-2.jpg'
                ],
                'long_description' => 'The Aloware Tope Snack 20cm is perfect for preparing snacks and light meals. Features mirror finish interior and ergonomic handle design.',
                'price' => 999.00,
                'discount' => 5.00,
                'tags' => ['tope', 'snack', '20cm', 'light meals', 'mirror finish'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $tope->id,
                'product_sub_category_id' => $mealTope->id,
                'name' => 'Aloware Tope Meal - 22cm',
                'product_id' => 'AL-TP-003',
                'model' => 'AL-TP-MEAL-22',
                'short_description' => 'Large tope for family meal preparation',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tope-meal-22cm.jpg',
                'quantity' => 100,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tope-meal-22cm-1.jpg',
                    'uploads/products/images/tope-meal-22cm-2.jpg'
                ],
                'long_description' => 'The Aloware Tope Meal 22cm is designed for family-size cooking. Features tri-ply bottom for superior heat retention and dishwasher-safe construction.',
                'price' => 1299.00,
                'discount' => 8.00,
                'tags' => ['tope', 'meal', '22cm', 'family size', 'dishwasher safe'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $tope->id,
                'product_sub_category_id' => $feastTope->id,
                'name' => 'Aloware Tope Feast - 24cm',
                'product_id' => 'AL-TP-004',
                'model' => 'AL-TP-FEAST-24',
                'short_description' => 'Extra large tope for feast preparation and large gatherings',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tope-feast-24cm.jpg',
                'quantity' => 80,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tope-feast-24cm-1.jpg',
                    'uploads/products/images/tope-feast-24cm-2.jpg'
                ],
                'long_description' => 'The Aloware Tope Feast 24cm is perfect for large gatherings and feast preparation. Features extra-thick bottom and reinforced handles for heavy-duty use.',
                'price' => 1599.00,
                'discount' => 10.00,
                'tags' => ['tope', 'feast', '24cm', 'large gatherings', 'heavy duty'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $tope->id,
                'product_sub_category_id' => $banquetTope->id,
                'name' => 'Aloware Tope Banquet - 26cm (with Handles)',
                'product_id' => 'AL-TP-005',
                'model' => 'AL-TP-BANQUET-26H',
                'short_description' => 'Professional size tope with handles for banquet cooking',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tope-banquet-26cm-handles.jpg',
                'quantity' => 60,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tope-banquet-26cm-handles-1.jpg',
                    'uploads/products/images/tope-banquet-26cm-handles-2.jpg'
                ],
                'long_description' => 'The Aloware Tope Banquet 26cm with handles is designed for professional and banquet-style cooking. Features dual handles for safe handling and commercial-grade construction.',
                'price' => 2099.00,
                'discount' => 12.00,
                'tags' => ['tope', 'banquet', '26cm', 'professional', 'dual handles'],
                'views' => rand(100, 1000),
            ],

            // Cookware Sets
            [
                'product_category_id' => $cookwareSets->id,
                'product_sub_category_id' => $starterSet->id,
                'name' => 'Aloware Starter Cookware Set - 5 Pieces',
                'product_id' => 'AL-CS-001',
                'model' => 'AL-CS-STARTER-5PC',
                'short_description' => 'Complete starter set with essential cookware for new kitchens',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/starter-cookware-set-5pc.jpg',
                'quantity' => 50,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/starter-cookware-set-5pc-1.jpg',
                    'uploads/products/images/starter-cookware-set-5pc-2.jpg',
                    'uploads/products/images/starter-cookware-set-5pc-3.jpg'
                ],
                'long_description' => 'The Aloware Starter Cookware Set includes 5 essential pieces: sauce pan, fry pan, tope, kadhai, and pressure cooker. Perfect for new kitchens and small families. All pieces feature tri-ply construction and are induction compatible.',
                'price' => 4999.00,
                'discount' => 20.00,
                'tags' => ['cookware set', 'starter', '5 pieces', 'essential', 'new kitchen'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $cookwareSets->id,
                'product_sub_category_id' => $familySet->id,
                'name' => 'Aloware Family Cookware Set - 8 Pieces',
                'product_id' => 'AL-CS-002',
                'model' => 'AL-CS-FAMILY-8PC',
                'short_description' => 'Comprehensive family set with complete range of cookware',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/family-cookware-set-8pc.jpg',
                'quantity' => 35,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/family-cookware-set-8pc-1.jpg',
                    'uploads/products/images/family-cookware-set-8pc-2.jpg',
                    'uploads/products/images/family-cookware-set-8pc-3.jpg'
                ],
                'long_description' => 'The Aloware Family Cookware Set includes 8 pieces covering all cooking needs: multiple sauce pans, fry pans, tope, kadhai, and pressure cooker. Ideal for families and complete kitchen setup.',
                'price' => 7999.00,
                'discount' => 25.00,
                'tags' => ['cookware set', 'family', '8 pieces', 'complete', 'comprehensive'],
                'views' => rand(100, 1000),
            ],

            // Tri-Ply Cookware
            [
                'product_category_id' => $triPlyCookware->id,
                'product_sub_category_id' => $triPlySaucePans->id,
                'name' => 'Aloware Tri-Ply Sauce Pan Premium - 18cm',
                'product_id' => 'AL-TP-001',
                'model' => 'AL-TP-PREMIUM-18',
                'short_description' => 'Premium tri-ply sauce pan with aluminum core for superior heat distribution',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/tri-ply-sauce-pan-18cm.jpg',
                'quantity' => 70,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/tri-ply-sauce-pan-18cm-1.jpg',
                    'uploads/products/images/tri-ply-sauce-pan-18cm-2.jpg'
                ],
                'long_description' => 'The Aloware Tri-Ply Sauce Pan Premium features three-layer construction with stainless steel exterior, aluminum core, and food-grade stainless steel interior. Ensures even heating and energy-efficient cooking.',
                'price' => 1799.00,
                'discount' => 8.00,
                'tags' => ['tri-ply', 'sauce pan', 'premium', 'aluminum core', 'energy efficient'],
                'views' => rand(100, 1000),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}