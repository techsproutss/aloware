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
        $poojaThali = ProductCategory::where('name', 'Pooja Thali Sets')->first()->id;
        $incenseBurners = ProductCategory::where('name', 'Incense Burners')->first()->id;
        $copperItems = ProductCategory::where('name', 'Copper Items')->first()->id;
        $steelItems = ProductCategory::where('name', 'Steel Items')->first()->id;
        $brassDecoratives = ProductCategory::where('name', 'Brass Decoratives')->first()->id;
        $germanSilver = ProductCategory::where('name', 'German Silver')->first()->id;
        $ironItems = ProductCategory::where('name', 'Iron & Cast Iron')->first()->id;
        $giftSets = ProductCategory::where('name', 'Gift Sets')->first()->id;
        $storageSolutions = ProductCategory::where('name', 'Storage Solutions')->first()->id;
        $traditionalUtensils = ProductCategory::where('name', 'Traditional Utensils')->first()->id;

        $subcategories = [
            // Pooja Thali Sets
            [
                'product_category_id' => $poojaThali,
                'name' => 'Brass Pooja Thali',
                'description' => 'Traditional brass pooja thalis with complete accessories',
                'status' => 'active',
            ],
            [
                'product_category_id' => $poojaThali,
                'name' => 'Silver Plated Thali',
                'description' => 'Premium silver plated pooja thali sets',
                'status' => 'active',
            ],
            [
                'product_category_id' => $poojaThali,
                'name' => 'Copper Pooja Set',
                'description' => 'Pure copper pooja thali with health benefits',
                'status' => 'active',
            ],
            [
                'product_category_id' => $poojaThali,
                'name' => 'Designer Thali Sets',
                'description' => 'Modern designer pooja thali sets with contemporary designs',
                'status' => 'active',
            ],

            // Incense Burners
            [
                'product_category_id' => $incenseBurners,
                'name' => 'Dhoop Stands',
                'description' => 'Traditional dhoop stands for cone incense',
                'status' => 'active',
            ],
            [
                'product_category_id' => $incenseBurners,
                'name' => 'Agarbatti Holders',
                'description' => 'Decorative holders for stick incense',
                'status' => 'active',
            ],
            [
                'product_category_id' => $incenseBurners,
                'name' => 'Resin Burners',
                'description' => 'Special burners for resin and powder incense',
                'status' => 'active',
            ],

            // Copper Items
            [
                'product_category_id' => $copperItems,
                'name' => 'Copper Water Bottles',
                'description' => 'Pure copper water bottles for health benefits',
                'status' => 'active',
            ],
            [
                'product_category_id' => $copperItems,
                'name' => 'Copper Cookware',
                'description' => 'Traditional copper cooking pots and pans',
                'status' => 'active',
            ],
            [
                'product_category_id' => $copperItems,
                'name' => 'Copper Jugs & Glasses',
                'description' => 'Copper drinking vessels and serving jugs',
                'status' => 'active',
            ],
            [
                'product_category_id' => $copperItems,
                'name' => 'Copper Decoratives',
                'description' => 'Decorative copper items for home and office',
                'status' => 'active',
            ],

            // Steel Items
            [
                'product_category_id' => $steelItems,
                'name' => 'Stainless Steel Cookware',
                'description' => 'High-quality stainless steel pots and pans',
                'status' => 'active',
            ],
            [
                'product_category_id' => $steelItems,
                'name' => 'Steel Dinner Sets',
                'description' => 'Complete stainless steel dinner and serving sets',
                'status' => 'active',
            ],
            [
                'product_category_id' => $steelItems,
                'name' => 'Steel Storage',
                'description' => 'Stainless steel storage containers and boxes',
                'status' => 'active',
            ],

            // Brass Decoratives
            [
                'product_category_id' => $brassDecoratives,
                'name' => 'Brass Sculptures',
                'description' => 'Handcrafted brass sculptures and figurines',
                'status' => 'active',
            ],
            [
                'product_category_id' => $brassDecoratives,
                'name' => 'Brass Lamps',
                'description' => 'Traditional and modern brass lighting solutions',
                'status' => 'active',
            ],
            [
                'product_category_id' => $brassDecoratives,
                'name' => 'Brass Vases',
                'description' => 'Decorative brass vases in various sizes and designs',
                'status' => 'active',
            ],

            // German Silver
            [
                'product_category_id' => $germanSilver,
                'name' => 'German Silver Jewelry',
                'description' => 'Premium German silver jewelry and accessories',
                'status' => 'active',
            ],
            [
                'product_category_id' => $germanSilver,
                'name' => 'German Silver Utensils',
                'description' => 'High-quality German silver dining utensils',
                'status' => 'active',
            ],

            // Iron & Cast Iron
            [
                'product_category_id' => $ironItems,
                'name' => 'Cast Iron Cookware',
                'description' => 'Heavy-duty cast iron pots and pans',
                'status' => 'active',
            ],
            [
                'product_category_id' => $ironItems,
                'name' => 'Iron Kadai',
                'description' => 'Traditional iron kadais for authentic cooking',
                'status' => 'active',
            ],

            // Gift Sets
            [
                'product_category_id' => $giftSets,
                'name' => 'Wedding Gift Sets',
                'description' => 'Special gift sets curated for weddings',
                'status' => 'active',
            ],
            [
                'product_category_id' => $giftSets,
                'name' => 'Corporate Gifts',
                'description' => 'Professional gift sets for corporate occasions',
                'status' => 'active',
            ],
            [
                'product_category_id' => $giftSets,
                'name' => 'Festival Gift Sets',
                'description' => 'Festive gift collections for special occasions',
                'status' => 'active',
            ],

            // Storage Solutions
            [
                'product_category_id' => $storageSolutions,
                'name' => 'Spice Boxes',
                'description' => 'Traditional and modern spice storage solutions',
                'status' => 'active',
            ],
            [
                'product_category_id' => $storageSolutions,
                'name' => 'Food Containers',
                'description' => 'Airtight food storage containers in various metals',
                'status' => 'active',
            ],

            // Traditional Utensils
            [
                'product_category_id' => $traditionalUtensils,
                'name' => 'Traditional Tawa',
                'description' => 'Authentic metal tawas for traditional cooking',
                'status' => 'active',
            ],
            [
                'product_category_id' => $traditionalUtensils,
                'name' => 'Traditional Serving',
                'description' => 'Traditional serving bowls and platters',
                'status' => 'active',
            ],
        ];

        foreach ($subcategories as $subcategory) {
            ProductSubCategory::create($subcategory);
        }
    }
}