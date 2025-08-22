<?php

namespace Database\Seeders;

use App\Models\ProductVariant;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run()
    {
        // Get products that have variants
        $classicCooker3L = Product::where('product_id', 'AL-CC-001')->first();
        $classicCooker5L = Product::where('product_id', 'AL-CC-002')->first();
        $conturaCooker3L = Product::where('product_id', 'AL-CT-001')->first();
        $conturaCooker5L = Product::where('product_id', 'AL-CT-002')->first();

        $variants = [
            // Classic Pressure Cooker 3L Variants
            [
                'product_id' => $classicCooker3L->id,
                'name' => 'Aloware Classic Pressure Cooker Prime 3L - Standard',
                'product_id_variant' => 'AL-CC-001-STD',
                'model' => 'AL-CC-PRIME-3L-STD',
                'short_description' => 'Standard variant with basic accessories',
                'long_description' => 'Standard Classic Pressure Cooker 3L with essential accessories including gasket, weight, and instruction manual. Perfect for everyday cooking needs.',
                'thumbnail' => 'uploads/variants/thumbnails/classic-cooker-3l-standard.jpg',
                'product_images' => [
                    'uploads/variants/images/classic-cooker-3l-standard-1.jpg',
                    'uploads/variants/images/classic-cooker-3l-standard-2.jpg'
                ],
                'price' => 2249.00,
                'discount' => 8.00,
                'quantity' => 60,
                'unit' => 'Piece',
                'tags' => ['classic', 'standard', '3 liter', 'basic accessories'],
            ],
            [
                'product_id' => $classicCooker3L->id,
                'name' => 'Aloware Classic Pressure Cooker Prime 3L - Deluxe',
                'product_id_variant' => 'AL-CC-001-DLX',
                'model' => 'AL-CC-PRIME-3L-DLX',
                'short_description' => 'Deluxe variant with premium accessories and extra gasket',
                'long_description' => 'Deluxe Classic Pressure Cooker 3L with premium accessories including extra gasket, steamer plate, measuring cup, and recipe book. Enhanced value package.',
                'thumbnail' => 'uploads/variants/thumbnails/classic-cooker-3l-deluxe.jpg',
                'product_images' => [
                    'uploads/variants/images/classic-cooker-3l-deluxe-1.jpg',
                    'uploads/variants/images/classic-cooker-3l-deluxe-2.jpg',
                    'uploads/variants/images/classic-cooker-3l-deluxe-3.jpg'
                ],
                'price' => 2749.00,
                'discount' => 12.00,
                'quantity' => 40,
                'unit' => 'Piece',
                'tags' => ['classic', 'deluxe', '3 liter', 'premium accessories', 'steamer plate'],
            ],

            // Classic Pressure Cooker 5L Variants
            [
                'product_id' => $classicCooker5L->id,
                'name' => 'Aloware Classic Pressure Cooker Grand 5L - Standard',
                'product_id_variant' => 'AL-CC-002-STD',
                'model' => 'AL-CC-GRAND-5L-STD',
                'short_description' => 'Standard 5L variant for medium families',
                'long_description' => 'Standard Classic Pressure Cooker 5L ideal for medium families. Includes all essential accessories and safety features for reliable pressure cooking.',
                'thumbnail' => 'uploads/variants/thumbnails/classic-cooker-5l-standard.jpg',
                'product_images' => [
                    'uploads/variants/images/classic-cooker-5l-standard-1.jpg',
                    'uploads/variants/images/classic-cooker-5l-standard-2.jpg'
                ],
                'price' => 2949.00,
                'discount' => 10.00,
                'quantity' => 45,
                'unit' => 'Piece',
                'tags' => ['classic', 'standard', '5 liter', 'medium family'],
            ],
            [
                'product_id' => $classicCooker5L->id,
                'name' => 'Aloware Classic Pressure Cooker Grand 5L - Deluxe',
                'product_id_variant' => 'AL-CC-002-DLX',
                'model' => 'AL-CC-GRAND-5L-DLX',
                'short_description' => 'Deluxe 5L variant with complete accessory set',
                'long_description' => 'Deluxe Classic Pressure Cooker 5L with complete accessory package including separators, steamer plate, extra weight, and premium recipe collection.',
                'thumbnail' => 'uploads/variants/thumbnails/classic-cooker-5l-deluxe.jpg',
                'product_images' => [
                    'uploads/variants/images/classic-cooker-5l-deluxe-1.jpg',
                    'uploads/variants/images/classic-cooker-5l-deluxe-2.jpg',
                    'uploads/variants/images/classic-cooker-5l-deluxe-3.jpg'
                ],
                'price' => 3649.00,
                'discount' => 15.00,
                'quantity' => 35,
                'unit' => 'Piece',
                'tags' => ['classic', 'deluxe', '5 liter', 'complete accessories', 'separators'],
            ],

            // Contura Pressure Cooker 3L Variants
            [
                'product_id' => $conturaCooker3L->id,
                'name' => 'Aloware Contura Pressure Cooker Prime 3L - Elegant',
                'product_id_variant' => 'AL-CT-001-ELG',
                'model' => 'AL-CT-PRIME-3L-ELG',
                'short_description' => 'Elegant variant with modern design and safety features',
                'long_description' => 'Elegant Contura Pressure Cooker 3L featuring modern aesthetics, enhanced safety valve system, and ergonomic design. Perfect for contemporary kitchens.',
                'thumbnail' => 'uploads/variants/thumbnails/contura-cooker-3l-elegant.jpg',
                'product_images' => [
                    'uploads/variants/images/contura-cooker-3l-elegant-1.jpg',
                    'uploads/variants/images/contura-cooker-3l-elegant-2.jpg'
                ],
                'price' => 2609.00,
                'discount' => 6.00,
                'quantity' => 40,
                'unit' => 'Piece',
                'tags' => ['contura', 'elegant', '3 liter', 'modern design', 'safety valve'],
            ],
            [
                'product_id' => $conturaCooker3L->id,
                'name' => 'Aloware Contura Pressure Cooker Prime 3L - Premium',
                'product_id_variant' => 'AL-CT-001-PRM',
                'model' => 'AL-CT-PRIME-3L-PRM',
                'short_description' => 'Premium variant with advanced features and accessories',
                'long_description' => 'Premium Contura Pressure Cooker 3L with advanced pressure control, premium handle finish, and comprehensive accessory package including digital timer.',
                'thumbnail' => 'uploads/variants/thumbnails/contura-cooker-3l-premium.jpg',
                'product_images' => [
                    'uploads/variants/images/contura-cooker-3l-premium-1.jpg',
                    'uploads/variants/images/contura-cooker-3l-premium-2.jpg',
                    'uploads/variants/images/contura-cooker-3l-premium-3.jpg'
                ],
                'price' => 3199.00,
                'discount' => 10.00,
                'quantity' => 35,
                'unit' => 'Piece',
                'tags' => ['contura', 'premium', '3 liter', 'advanced features', 'digital timer'],
            ],

            // Contura Pressure Cooker 5L Variants
            [
                'product_id' => $conturaCooker5L->id,
                'name' => 'Aloware Contura Pressure Cooker Grand 5L - Elegant',
                'product_id_variant' => 'AL-CT-002-ELG',
                'model' => 'AL-CT-GRAND-5L-ELG',
                'short_description' => 'Elegant 5L variant with sophisticated design',
                'long_description' => 'Elegant Contura Pressure Cooker 5L with sophisticated mirror finish, improved pressure indicator, and comfortable grip handles for family cooking.',
                'thumbnail' => 'uploads/variants/thumbnails/contura-cooker-5l-elegant.jpg',
                'product_images' => [
                    'uploads/variants/images/contura-cooker-5l-elegant-1.jpg',
                    'uploads/variants/images/contura-cooker-5l-elegant-2.jpg'
                ],
                'price' => 3329.00,
                'discount' => 12.00,
                'quantity' => 35,
                'unit' => 'Piece',
                'tags' => ['contura', 'elegant', '5 liter', 'mirror finish', 'pressure indicator'],
            ],
            [
                'product_id' => $conturaCooker5L->id,
                'name' => 'Aloware Contura Pressure Cooker Grand 5L - Premium',
                'product_id_variant' => 'AL-CT-002-PRM',
                'model' => 'AL-CT-GRAND-5L-PRM',
                'short_description' => 'Premium 5L variant with luxury features and complete accessory set',
                'long_description' => 'Premium Contura Pressure Cooker 5L featuring luxury finish, advanced safety mechanisms, triple safety system, and complete professional accessory set.',
                'thumbnail' => 'uploads/variants/thumbnails/contura-cooker-5l-premium.jpg',
                'product_images' => [
                    'uploads/variants/images/contura-cooker-5l-premium-1.jpg',
                    'uploads/variants/images/contura-cooker-5l-premium-2.jpg',
                    'uploads/variants/images/contura-cooker-5l-premium-3.jpg'
                ],
                'price' => 4099.00,
                'discount' => 18.00,
                'quantity' => 30,
                'unit' => 'Piece',
                'tags' => ['contura', 'premium', '5 liter', 'luxury finish', 'triple safety'],
            ],
        ];

        foreach ($variants as $variant) {
            ProductVariant::create($variant);
        }
    }
}