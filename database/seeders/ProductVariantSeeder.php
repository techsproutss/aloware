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
        $brassPoojaThali = Product::where('product_id', 'PT-BR-001')->first();
        $copperPoojaSet = Product::where('product_id', 'PT-CP-003')->first();
        $copperWaterBottle = Product::where('product_id', 'CW-BOT-004')->first();
        $steelCookwareSet = Product::where('product_id', 'SS-CW-007')->first();
        $agarbattiHolderSet = Product::where('product_id', 'IB-AH-010')->first();
        $castIronSkillet = Product::where('product_id', 'CI-SK-013')->first();

        $variants = [
            // Brass Pooja Thali Variants
            [
                'product_id' => $brassPoojaThali->id,
                'name' => 'Premium Brass Pooja Thali Set - Small (5 Pieces)',
                'product_id_variant' => 'PT-BR-001-S',
                'model' => 'EE-PT-5PC-S',
                'short_description' => 'Compact 5-piece brass pooja thali set for small spaces',
                'long_description' => 'Small variant of our premium brass pooja thali set with 5 essential items: brass thali (6 inch), diya, incense holder, kumkum box, and small spoon. Perfect for apartments and personal use.',
                'thumbnail' => 'uploads/variants/thumbnails/brass-pooja-thali-5pc-small.jpg',
                'product_images' => [
                    'uploads/variants/images/brass-pooja-thali-5pc-small-1.jpg',
                    'uploads/variants/images/brass-pooja-thali-5pc-small-2.jpg'
                ],
                'price' => 899.00,
                'discount' => 8.00,
                'quantity' => 75,
                'unit' => 'Set',
                'tags' => ['brass', 'pooja', 'small', '5 pieces', 'compact'],
            ],
            [
                'product_id' => $brassPoojaThali->id,
                'name' => 'Premium Brass Pooja Thali Set - Large (9 Pieces)',
                'product_id_variant' => 'PT-BR-001-L',
                'model' => 'EE-PT-9PC-L',
                'short_description' => 'Grand 9-piece brass pooja thali set for elaborate worship',
                'long_description' => 'Large variant with 9 pieces including brass thali (10 inch), 2 diyas, incense holder, kumkum box, 2 small bowls, spoon, bell, and decorative stand. Ideal for temples and grand celebrations.',
                'thumbnail' => 'uploads/variants/thumbnails/brass-pooja-thali-9pc-large.jpg',
                'product_images' => [
                    'uploads/variants/images/brass-pooja-thali-9pc-large-1.jpg',
                    'uploads/variants/images/brass-pooja-thali-9pc-large-2.jpg',
                    'uploads/variants/images/brass-pooja-thali-9pc-large-3.jpg'
                ],
                'price' => 1899.00,
                'discount' => 12.00,
                'quantity' => 30,
                'unit' => 'Set',
                'tags' => ['brass', 'pooja', 'large', '9 pieces', 'grand'],
            ],

            // Copper Pooja Set Variants
            [
                'product_id' => $copperPoojaSet->id,
                'name' => 'Pure Copper Pooja Thali Set - Basic (4 Pieces)',
                'product_id_variant' => 'PT-CP-003-B',
                'model' => 'EE-CPT-4PC-B',
                'short_description' => 'Basic 4-piece pure copper pooja set for daily worship',
                'long_description' => 'Basic variant with 4 essential copper items: thali, diya, small bowl, and spoon. Made from 99.9% pure copper with health benefits and antimicrobial properties.',
                'thumbnail' => 'uploads/variants/thumbnails/copper-pooja-set-4pc-basic.jpg',
                'product_images' => [
                    'uploads/variants/images/copper-pooja-set-4pc-basic-1.jpg',
                    'uploads/variants/images/copper-pooja-set-4pc-basic-2.jpg'
                ],
                'price' => 1299.00,
                'discount' => 10.00,
                'quantity' => 50,
                'unit' => 'Set',
                'tags' => ['copper', 'pure', 'basic', '4 pieces', 'daily worship'],
            ],
            [
                'product_id' => $copperPoojaSet->id,
                'name' => 'Pure Copper Pooja Thali Set - Deluxe (8 Pieces)',
                'product_id_variant' => 'PT-CP-003-D',
                'model' => 'EE-CPT-8PC-D',
                'short_description' => 'Deluxe 8-piece pure copper pooja set with additional accessories',
                'long_description' => 'Deluxe variant with 8 pieces including thali, 2 diyas, incense holder, kumkum box, 2 bowls, and decorative spoon. Enhanced with traditional engravings and premium finish.',
                'thumbnail' => 'uploads/variants/thumbnails/copper-pooja-set-8pc-deluxe.jpg',
                'product_images' => [
                    'uploads/variants/images/copper-pooja-set-8pc-deluxe-1.jpg',
                    'uploads/variants/images/copper-pooja-set-8pc-deluxe-2.jpg',
                    'uploads/variants/images/copper-pooja-set-8pc-deluxe-3.jpg'
                ],
                'price' => 2299.00,
                'discount' => 15.00,
                'quantity' => 25,
                'unit' => 'Set',
                'tags' => ['copper', 'pure', 'deluxe', '8 pieces', 'engraved'],
            ],

            // Copper Water Bottle Variants
            [
                'product_id' => $copperWaterBottle->id,
                'name' => 'Copper Water Bottle - 500ml Capacity',
                'product_id_variant' => 'CW-BOT-004-500',
                'model' => 'EE-CWB-500ML',
                'short_description' => 'Compact 500ml copper water bottle for personal use',
                'long_description' => 'Compact 500ml copper water bottle perfect for personal use, gym, and travel. Made from pure copper with leak-proof cap and comfortable grip design.',
                'thumbnail' => 'uploads/variants/thumbnails/copper-water-bottle-500ml.jpg',
                'product_images' => [
                    'uploads/variants/images/copper-water-bottle-500ml-1.jpg',
                    'uploads/variants/images/copper-water-bottle-500ml-2.jpg'
                ],
                'price' => 599.00,
                'discount' => 5.00,
                'quantity' => 150,
                'unit' => 'Piece',
                'tags' => ['copper', 'water bottle', '500ml', 'compact', 'travel'],
            ],
            [
                'product_id' => $copperWaterBottle->id,
                'name' => 'Copper Water Bottle - 1.5 Liter Capacity',
                'product_id_variant' => 'CW-BOT-004-1500',
                'model' => 'EE-CWB-1500ML',
                'short_description' => 'Large 1.5 liter copper water bottle for family use',
                'long_description' => 'Large 1.5 liter copper water bottle ideal for family use and office. Features wide mouth for easy cleaning and filling. Includes carrying handle for convenience.',
                'thumbnail' => 'uploads/variants/thumbnails/copper-water-bottle-1500ml.jpg',
                'product_images' => [
                    'uploads/variants/images/copper-water-bottle-1500ml-1.jpg',
                    'uploads/variants/images/copper-water-bottle-1500ml-2.jpg'
                ],
                'price' => 999.00,
                'discount' => 10.00,
                'quantity' => 80,
                'unit' => 'Piece',
                'tags' => ['copper', 'water bottle', '1.5 liter', 'family', 'wide mouth'],
            ],

            // Steel Cookware Set Variants
            [
                'product_id' => $steelCookwareSet->id,
                'name' => 'Stainless Steel Cookware Set - 3 Pieces (Starter)',
                'product_id_variant' => 'SS-CW-007-3PC',
                'model' => 'EE-SSCW-3PC-ST',
                'short_description' => 'Starter 3-piece stainless steel cookware set for small families',
                'long_description' => 'Starter set with 3 essential pieces: medium sauce pan, large frying pan, and small stock pot. Perfect for small families and new kitchens. All pieces feature tri-ply bottom.',
                'thumbnail' => 'uploads/variants/thumbnails/ss-cookware-3pc-starter.jpg',
                'product_images' => [
                    'uploads/variants/images/ss-cookware-3pc-starter-1.jpg',
                    'uploads/variants/images/ss-cookware-3pc-starter-2.jpg'
                ],
                'price' => 2299.00,
                'discount' => 15.00,
                'quantity' => 70,
                'unit' => 'Set',
                'tags' => ['stainless steel', 'cookware', '3 pieces', 'starter', 'tri-ply'],
            ],
            [
                'product_id' => $steelCookwareSet->id,
                'name' => 'Stainless Steel Cookware Set - 7 Pieces (Professional)',
                'product_id_variant' => 'SS-CW-007-7PC',
                'model' => 'EE-SSCW-7PC-PRO',
                'short_description' => 'Professional 7-piece stainless steel cookware set for serious cooking',
                'long_description' => 'Professional set with 7 pieces including multiple sauce pans, frying pans, stock pot, and steamer insert. Designed for serious cooking enthusiasts and professional kitchens.',
                'thumbnail' => 'uploads/variants/thumbnails/ss-cookware-7pc-professional.jpg',
                'product_images' => [
                    'uploads/variants/images/ss-cookware-7pc-professional-1.jpg',
                    'uploads/variants/images/ss-cookware-7pc-professional-2.jpg',
                    'uploads/variants/images/ss-cookware-7pc-professional-3.jpg'
                ],
                'price' => 4999.00,
                'discount' => 25.00,
                'quantity' => 40,
                'unit' => 'Set',
                'tags' => ['stainless steel', 'cookware', '7 pieces', 'professional', 'steamer'],
            ],

            // Agarbatti Holder Set Variants
            [
                'product_id' => $agarbattiHolderSet->id,
                'name' => 'Decorative Agarbatti Holder Set - Lotus Design (Single)',
                'product_id_variant' => 'IB-AH-010-LOTUS',
                'model' => 'EE-DAH-LOTUS-1PC',
                'short_description' => 'Single lotus design agarbatti holder in premium brass',
                'long_description' => 'Beautiful single agarbatti holder featuring intricate lotus design. Made from premium brass with antique finish. Can hold up to 5 incense sticks simultaneously.',
                'thumbnail' => 'uploads/variants/thumbnails/agarbatti-holder-lotus-single.jpg',
                'product_images' => [
                    'uploads/variants/images/agarbatti-holder-lotus-single-1.jpg',
                    'uploads/variants/images/agarbatti-holder-lotus-single-2.jpg'
                ],
                'price' => 249.00,
                'discount' => 5.00,
                'quantity' => 100,
                'unit' => 'Piece',
                'tags' => ['agarbatti', 'holder', 'lotus', 'single', 'brass'],
            ],
            [
                'product_id' => $agarbattiHolderSet->id,
                'name' => 'Decorative Agarbatti Holder Set - Mixed Designs (5 Pieces)',
                'product_id_variant' => 'IB-AH-010-MIXED5',
                'model' => 'EE-DAH-MIX-5PC',
                'short_description' => 'Set of 5 agarbatti holders with different decorative designs',
                'long_description' => 'Premium set of 5 agarbatti holders featuring different designs: lotus, peacock, geometric, floral, and traditional patterns. Perfect for gift giving and multiple room usage.',
                'thumbnail' => 'uploads/variants/thumbnails/agarbatti-holder-mixed-5pc.jpg',
                'product_images' => [
                    'uploads/variants/images/agarbatti-holder-mixed-5pc-1.jpg',
                    'uploads/variants/images/agarbatti-holder-mixed-5pc-2.jpg'
                ],
                'price' => 899.00,
                'discount' => 15.00,
                'quantity' => 50,
                'unit' => 'Set',
                'tags' => ['agarbatti', 'holder', 'mixed designs', '5 pieces', 'gift set'],
            ],

            // Cast Iron Skillet Variants
            [
                'product_id' => $castIronSkillet->id,
                'name' => 'Cast Iron Skillet - 8 Inch (Personal Size)',
                'product_id_variant' => 'CI-SK-013-8IN',
                'model' => 'EE-CIS-8IN-PERS',
                'short_description' => 'Personal size 8-inch cast iron skillet for individual cooking',
                'long_description' => 'Perfect 8-inch cast iron skillet for individual portions and small batches. Pre-seasoned and ready to use. Ideal for single servings, eggs, and personal-sized dishes.',
                'thumbnail' => 'uploads/variants/thumbnails/cast-iron-skillet-8in.jpg',
                'product_images' => [
                    'uploads/variants/images/cast-iron-skillet-8in-1.jpg',
                    'uploads/variants/images/cast-iron-skillet-8in-2.jpg'
                ],
                'price' => 1599.00,
                'discount' => 5.00,
                'quantity' => 45,
                'unit' => 'Piece',
                'tags' => ['cast iron', 'skillet', '8 inch', 'personal', 'individual'],
            ],
            [
                'product_id' => $castIronSkillet->id,
                'name' => 'Cast Iron Skillet - 12 Inch (Family Size)',
                'product_id_variant' => 'CI-SK-013-12IN',
                'model' => 'EE-CIS-12IN-FAM',
                'short_description' => 'Large 12-inch cast iron skillet for family cooking',
                'long_description' => 'Large 12-inch cast iron skillet perfect for family meals and entertaining. Heavy-duty construction with excellent heat retention. Suitable for stovetop, oven, and outdoor cooking.',
                'thumbnail' => 'uploads/variants/thumbnails/cast-iron-skillet-12in.jpg',
                'product_images' => [
                    'uploads/variants/images/cast-iron-skillet-12in-1.jpg',
                    'uploads/variants/images/cast-iron-skillet-12in-2.jpg'
                ],
                'price' => 2499.00,
                'discount' => 12.00,
                'quantity' => 25,
                'unit' => 'Piece',
                'tags' => ['cast iron', 'skillet', '12 inch', 'family', 'large'],
            ],
        ];

        foreach ($variants as $variant) {
            ProductVariant::create($variant);
        }
    }
}