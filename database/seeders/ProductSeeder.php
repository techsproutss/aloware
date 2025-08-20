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
        $poojaThali = ProductCategory::where('name', 'Pooja Thali Sets')->first();
        $brassPoojaThali = ProductSubCategory::where('name', 'Brass Pooja Thali')->first();
        $silverPlatedThali = ProductSubCategory::where('name', 'Silver Plated Thali')->first();
        $copperPoojaSet = ProductSubCategory::where('name', 'Copper Pooja Set')->first();

        $copperItems = ProductCategory::where('name', 'Copper Items')->first();
        $copperBottles = ProductSubCategory::where('name', 'Copper Water Bottles')->first();
        $copperCookware = ProductSubCategory::where('name', 'Copper Cookware')->first();
        $copperJugs = ProductSubCategory::where('name', 'Copper Jugs & Glasses')->first();

        $steelItems = ProductCategory::where('name', 'Steel Items')->first();
        $steelCookware = ProductSubCategory::where('name', 'Stainless Steel Cookware')->first();
        $steelDinnerSets = ProductSubCategory::where('name', 'Steel Dinner Sets')->first();

        $incenseBurners = ProductCategory::where('name', 'Incense Burners')->first();
        $dhoopStands = ProductSubCategory::where('name', 'Dhoop Stands')->first();
        $agarbattiHolders = ProductSubCategory::where('name', 'Agarbatti Holders')->first();

        $brassDecoratives = ProductCategory::where('name', 'Brass Decoratives')->first();
        $brassSculptures = ProductSubCategory::where('name', 'Brass Sculptures')->first();
        $brassLamps = ProductSubCategory::where('name', 'Brass Lamps')->first();

        $ironItems = ProductCategory::where('name', 'Iron & Cast Iron')->first();
        $castIronCookware = ProductSubCategory::where('name', 'Cast Iron Cookware')->first();
        $ironKadai = ProductSubCategory::where('name', 'Iron Kadai')->first();

        $products = [
            // Pooja Thali Sets
            [
                'product_category_id' => $poojaThali->id,
                'product_sub_category_id' => $brassPoojaThali->id,
                'name' => 'Premium Brass Pooja Thali Set - 7 Pieces',
                'product_id' => 'PT-BR-001',
                'model' => 'EE-PT-7PC',
                'short_description' => 'Complete brass pooja thali set with 7 essential items for daily worship',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/brass-pooja-thali-7pc.jpg',
                'quantity' => 50,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/brass-pooja-thali-7pc-1.jpg',
                    'uploads/products/images/brass-pooja-thali-7pc-2.jpg',
                    'uploads/products/images/brass-pooja-thali-7pc-3.jpg'
                ],
                'product_video' => 'https://youtube.com/watch?v=example1',
                'long_description' => 'This premium brass pooja thali set includes 7 essential items: brass thali, diya, incense holder, kumkum box, small bowl, spoon, and bell. Made from high-quality brass with traditional handcrafted designs. Perfect for daily worship and special occasions.',
                'price' => 1299.00,
                'discount' => 10.00,
                'tags' => ['brass', 'pooja', 'traditional', 'handcrafted', 'religious'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $poojaThali->id,
                'product_sub_category_id' => $silverPlatedThali->id,
                'name' => 'Silver Plated Pooja Thali - Deluxe Edition',
                'product_id' => 'PT-SP-002',
                'model' => 'EE-SPT-DLX',
                'short_description' => 'Elegant silver plated pooja thali with intricate designs and premium finish',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/silver-plated-thali.jpg',
                'quantity' => 25,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/silver-plated-thali-1.jpg',
                    'uploads/products/images/silver-plated-thali-2.jpg'
                ],
                'long_description' => 'Exquisite silver plated pooja thali featuring traditional Indian motifs and patterns. The deluxe edition comes with premium silver plating that maintains its shine for years. Ideal for special pujas and gifting.',
                'price' => 2499.00,
                'discount' => 15.00,
                'tags' => ['silver', 'plated', 'deluxe', 'traditional', 'gift'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $poojaThali->id,
                'product_sub_category_id' => $copperPoojaSet->id,
                'name' => 'Pure Copper Pooja Thali Set with Health Benefits',
                'product_id' => 'PT-CP-003',
                'model' => 'EE-CPT-HB',
                'short_description' => 'Pure copper pooja set offering both spiritual and health benefits',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/copper-pooja-set.jpg',
                'quantity' => 30,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/copper-pooja-set-1.jpg',
                    'uploads/products/images/copper-pooja-set-2.jpg',
                    'uploads/products/images/copper-pooja-set-3.jpg'
                ],
                'long_description' => 'Made from 99.9% pure copper, this pooja set not only serves spiritual purposes but also provides health benefits. Copper has antimicrobial properties and is believed to balance the three doshas in Ayurveda.',
                'price' => 1899.00,
                'discount' => 12.00,
                'tags' => ['copper', 'pure', 'health', 'ayurveda', 'antimicrobial'],
                'views' => rand(100, 1000),
            ],

            // Copper Items
            [
                'product_category_id' => $copperItems->id,
                'product_sub_category_id' => $copperBottles->id,
                'name' => 'Copper Water Bottle - 1 Liter Capacity',
                'product_id' => 'CW-BOT-004',
                'model' => 'EE-CWB-1L',
                'short_description' => 'Pure copper water bottle for health-conscious individuals',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/copper-water-bottle-1l.jpg',
                'quantity' => 100,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/copper-water-bottle-1l-1.jpg',
                    'uploads/products/images/copper-water-bottle-1l-2.jpg'
                ],
                'long_description' => 'This 1-liter copper water bottle is crafted from pure copper and helps maintain optimal health. Regular use of copper vessels can boost immunity, aid digestion, and provide essential minerals to the body.',
                'price' => 799.00,
                'discount' => 8.00,
                'tags' => ['copper', 'water bottle', 'health', '1 liter', 'immunity'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $copperItems->id,
                'product_sub_category_id' => $copperCookware->id,
                'name' => 'Traditional Copper Kadai - Medium Size',
                'product_id' => 'CC-KAD-005',
                'model' => 'EE-CK-MED',
                'short_description' => 'Authentic copper kadai for traditional cooking methods',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/copper-kadai-medium.jpg',
                'quantity' => 40,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/copper-kadai-medium-1.jpg',
                    'uploads/products/images/copper-kadai-medium-2.jpg'
                ],
                'long_description' => 'Traditional medium-sized copper kadai perfect for preparing authentic Indian dishes. Copper conducts heat evenly and enhances the flavor of food while providing health benefits.',
                'price' => 1599.00,
                'discount' => 5.00,
                'tags' => ['copper', 'kadai', 'traditional', 'cooking', 'medium'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $copperItems->id,
                'product_sub_category_id' => $copperJugs->id,
                'name' => 'Copper Jug and Glass Set - Hammered Design',
                'product_id' => 'CJ-SET-006',
                'model' => 'EE-CJG-HAM',
                'short_description' => 'Elegant hammered copper jug with matching glasses',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/copper-jug-glass-set.jpg',
                'quantity' => 35,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/copper-jug-glass-set-1.jpg',
                    'uploads/products/images/copper-jug-glass-set-2.jpg',
                    'uploads/products/images/copper-jug-glass-set-3.jpg'
                ],
                'long_description' => 'Beautiful hammered design copper jug with 4 matching glasses. The set includes a 1.5-liter jug and 4 glasses of 200ml each. Perfect for serving water with health benefits and elegant presentation.',
                'price' => 2299.00,
                'discount' => 18.00,
                'tags' => ['copper', 'jug', 'glasses', 'hammered', 'set'],
                'views' => rand(100, 1000),
            ],

            // Steel Items
            [
                'product_category_id' => $steelItems->id,
                'product_sub_category_id' => $steelCookware->id,
                'name' => 'Stainless Steel Cookware Set - 5 Pieces',
                'product_id' => 'SS-CW-007',
                'model' => 'EE-SSCW-5PC',
                'short_description' => 'Premium grade stainless steel cookware set for modern kitchens',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/ss-cookware-5pc.jpg',
                'quantity' => 60,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/ss-cookware-5pc-1.jpg',
                    'uploads/products/images/ss-cookware-5pc-2.jpg',
                    'uploads/products/images/ss-cookware-5pc-3.jpg'
                ],
                'long_description' => '5-piece stainless steel cookware set including sauce pans, frying pan, and stock pot. Made from food-grade 18/10 stainless steel with tri-ply bottom for even heat distribution. Suitable for all cooktops including induction.',
                'price' => 3499.00,
                'discount' => 20.00,
                'tags' => ['stainless steel', 'cookware', '5 pieces', 'induction', 'tri-ply'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $steelItems->id,
                'product_sub_category_id' => $steelDinnerSets->id,
                'name' => 'Steel Dinner Set for 6 Persons',
                'product_id' => 'SS-DS-008',
                'model' => 'EE-SSDS-6P',
                'short_description' => 'Complete stainless steel dinner set for family of 6',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/ss-dinner-set-6p.jpg',
                'quantity' => 45,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/ss-dinner-set-6p-1.jpg',
                    'uploads/products/images/ss-dinner-set-6p-2.jpg'
                ],
                'long_description' => 'Complete 24-piece stainless steel dinner set for 6 persons. Includes plates, bowls, glasses, spoons, and serving dishes. Mirror finish with elegant design suitable for daily use and special occasions.',
                'price' => 2799.00,
                'discount' => 15.00,
                'tags' => ['stainless steel', 'dinner set', '6 persons', '24 pieces', 'mirror finish'],
                'views' => rand(100, 1000),
            ],

            // Incense Burners
            [
                'product_category_id' => $incenseBurners->id,
                'product_sub_category_id' => $dhoopStands->id,
                'name' => 'Brass Dhoop Stand - Traditional Design',
                'product_id' => 'IB-DS-009',
                'model' => 'EE-BDS-TRD',
                'short_description' => 'Handcrafted brass dhoop stand with traditional Indian motifs',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/brass-dhoop-stand.jpg',
                'quantity' => 80,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/brass-dhoop-stand-1.jpg',
                    'uploads/products/images/brass-dhoop-stand-2.jpg'
                ],
                'long_description' => 'Beautiful brass dhoop stand with intricate traditional designs. Perfect for burning dhoop cones and creating a spiritual atmosphere. The stand catches ash and ensures safe burning.',
                'price' => 399.00,
                'discount' => 0.00,
                'tags' => ['brass', 'dhoop stand', 'traditional', 'handcrafted', 'incense'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $incenseBurners->id,
                'product_sub_category_id' => $agarbattiHolders->id,
                'name' => 'Decorative Agarbatti Holder Set - 3 Pieces',
                'product_id' => 'IB-AH-010',
                'model' => 'EE-DAH-3PC',
                'short_description' => 'Set of 3 decorative holders for agarbatti with different designs',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/agarbatti-holder-set.jpg',
                'quantity' => 70,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/agarbatti-holder-set-1.jpg',
                    'uploads/products/images/agarbatti-holder-set-2.jpg'
                ],
                'long_description' => 'Set of 3 decorative agarbatti holders in different designs - lotus, peacock, and geometric patterns. Made from brass with antique finish. Each holder accommodates multiple incense sticks.',
                'price' => 599.00,
                'discount' => 10.00,
                'tags' => ['agarbatti', 'holder', '3 pieces', 'decorative', 'brass'],
                'views' => rand(100, 1000),
            ],

            // Brass Decoratives
            [
                'product_category_id' => $brassDecoratives->id,
                'product_sub_category_id' => $brassSculptures->id,
                'name' => 'Brass Ganesha Sculpture - Medium Size',
                'product_id' => 'BD-GS-011',
                'model' => 'EE-BGS-MED',
                'short_description' => 'Handcrafted brass Ganesha sculpture for home and office decoration',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/brass-ganesha-medium.jpg',
                'quantity' => 40,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/brass-ganesha-medium-1.jpg',
                    'uploads/products/images/brass-ganesha-medium-2.jpg'
                ],
                'long_description' => 'Beautiful medium-sized brass Ganesha sculpture crafted by skilled artisans. The sculpture features intricate details and traditional design. Perfect for home temples, office desks, or as a gift.',
                'price' => 1499.00,
                'discount' => 12.00,
                'tags' => ['brass', 'ganesha', 'sculpture', 'handcrafted', 'medium'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $brassDecoratives->id,
                'product_sub_category_id' => $brassLamps->id,
                'name' => 'Traditional Brass Diya Lamp - Set of 4',
                'product_id' => 'BD-DL-012',
                'model' => 'EE-BDL-4PC',
                'short_description' => 'Set of 4 traditional brass diya lamps for festivals and daily use',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/brass-diya-set-4pc.jpg',
                'quantity' => 90,
                'unit' => 'Set',
                'product_images' => [
                    'uploads/products/images/brass-diya-set-4pc-1.jpg',
                    'uploads/products/images/brass-diya-set-4pc-2.jpg'
                ],
                'long_description' => 'Set of 4 traditional brass diya lamps in different sizes. Perfect for Diwali celebrations, daily prayers, and creating warm ambiance. Each diya is handcrafted with attention to detail.',
                'price' => 299.00,
                'discount' => 5.00,
                'tags' => ['brass', 'diya', 'lamp', '4 pieces', 'traditional'],
                'views' => rand(100, 1000),
            ],

            // Iron & Cast Iron Items
            [
                'product_category_id' => $ironItems->id,
                'product_sub_category_id' => $castIronCookware->id,
                'name' => 'Cast Iron Skillet - 10 Inch',
                'product_id' => 'CI-SK-013',
                'model' => 'EE-CIS-10IN',
                'short_description' => 'Heavy-duty cast iron skillet for professional cooking',
                'has_variants' => true,
                'thumbnail' => 'uploads/products/thumbnails/cast-iron-skillet-10in.jpg',
                'quantity' => 30,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/cast-iron-skillet-10in-1.jpg',
                    'uploads/products/images/cast-iron-skillet-10in-2.jpg'
                ],
                'long_description' => '10-inch cast iron skillet perfect for searing, frying, and baking. Pre-seasoned and ready to use. Excellent heat retention and even cooking. Suitable for all heat sources including campfire.',
                'price' => 1999.00,
                'discount' => 8.00,
                'tags' => ['cast iron', 'skillet', '10 inch', 'pre-seasoned', 'heavy duty'],
                'views' => rand(100, 1000),
            ],
            [
                'product_category_id' => $ironItems->id,
                'product_sub_category_id' => $ironKadai->id,
                'name' => 'Traditional Iron Kadai - Large Size',
                'product_id' => 'IR-KAD-014',
                'model' => 'EE-IK-LRG',
                'short_description' => 'Large traditional iron kadai for authentic Indian cooking',
                'has_variants' => false,
                'thumbnail' => 'uploads/products/thumbnails/iron-kadai-large.jpg',
                'quantity' => 25,
                'unit' => 'Piece',
                'product_images' => [
                    'uploads/products/images/iron-kadai-large-1.jpg',
                    'uploads/products/images/iron-kadai-large-2.jpg'
                ],
                'long_description' => 'Large traditional iron kadai perfect for preparing authentic Indian dishes. Made from pure iron, it adds natural iron content to food. Ideal for deep frying and preparing large quantities.',
                'price' => 1299.00,
                'discount' => 10.00,
                'tags' => ['iron', 'kadai', 'large', 'traditional', 'authentic'],
                'views' => rand(100, 1000),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}