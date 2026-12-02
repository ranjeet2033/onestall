<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;
use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CleanAndSeedCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Clean test order records, cart items, test reviews, test campaigns
            DB::table('cart_items')->delete();
            DB::table('carts')->delete();
            DB::table('wishlists')->delete();
            DB::table('reviews')->delete();
            DB::table('seller_campaign_products')->delete();
            DB::table('seller_campaigns')->delete();
            DB::table('shipment_tracking')->delete();
            DB::table('shipments')->delete();
            DB::table('refunds')->delete();
            DB::table('returns')->delete();
            DB::table('cod_remittances')->delete();
            DB::table('commission_entries')->delete();
            DB::table('settlement_items')->delete();
            DB::table('seller_settlements')->delete();
            DB::table('order_status_history')->delete();
            DB::table('order_fraud_assessments')->delete();
            DB::table('order_items')->delete();
            DB::table('fulfilment_orders')->delete();
            DB::table('payments')->delete();
            DB::table('orders')->delete();

            // 2. Remove test/dummy product "mobile23"
            $dummyProducts = Product::where('title', 'like', '%mobile23%')
                ->orWhere('title', 'like', '%test%')
                ->get();

            foreach ($dummyProducts as $dp) {
                ProductSpecification::where('product_id', $dp->id)->delete();
                ProductMedia::where('product_id', $dp->id)->delete();
                $vIds = ProductVariant::where('product_id', $dp->id)->pluck('id');
                Inventory::whereIn('variant_id', $vIds)->delete();
                ProductVariant::where('product_id', $dp->id)->delete();
                $dp->forceDelete();
            }

            // 3. Ensure All Key Electronics & Consumer Brands Exist
            $brandsList = [
                'Apple' => 'categories/electronics.svg',
                'Samsung' => 'categories/electronics.svg',
                'OnePlus' => 'categories/electronics.svg',
                'Sony' => 'categories/electronics.svg',
                'Boat' => 'categories/audio-headphones.svg',
                'Noise' => 'categories/computer-accessories.svg',
                'LG' => 'categories/home-kitchen.svg',
                'HP' => 'categories/laptops-computers.svg',
                'Dell' => 'categories/laptops-computers.svg',
                'Philips' => 'categories/home-appliances.svg',
                'Whirlpool' => 'categories/home-appliances.svg',
                'Haier' => 'categories/home-appliances.svg',
                'Voltas' => 'categories/air-conditioners.svg',
                'Daikin' => 'categories/air-conditioners.svg',
                'Logitech' => 'categories/computer-accessories.svg',
                'SanDisk' => 'categories/computer-accessories.svg',
                'TP-Link' => 'categories/computer-accessories.svg',
                'IFB' => 'categories/home-appliances.svg',
                'Bajaj' => 'categories/home-appliances.svg',
                'Kent' => 'categories/home-appliances.svg',
                'Havells' => 'categories/home-appliances.svg',
                'Zebronics' => 'categories/computer-accessories.svg',
                'Amul' => 'categories/grocery-fmcg.svg',
                'Tata' => 'categories/grocery-fmcg.svg',
                'Nike' => 'categories/sports-fitness.svg',
                'Levi\'s' => 'categories/fashion-garments.svg',
            ];

            foreach ($brandsList as $bName => $bLogo) {
                Brand::firstOrCreate(
                    ['slug' => Str::slug($bName)],
                    [
                        'name' => $bName,
                        'logo' => $bLogo,
                        'is_verified' => true,
                        'meta_title' => "{$bName} Official Store - OneStall Assured",
                        'meta_description' => "Shop 100% genuine {$bName} products online on OneStall with brand warranty and fast delivery.",
                    ]
                );
            }

            // 4. Map products from old categories to new subcategories
            $mobilesSub = Category::where('name', 'Mobiles')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $laptopsSub = Category::where('name', 'Laptops')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $tvSub = Category::where('name', 'Televisions')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $headphonesSub = Category::where('name', 'Headphones & Earphones')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $speakersSub = Category::where('name', 'Speakers')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $accessoriesSub = Category::where('name', 'Computer Accessories')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $chargersSub = Category::where('name', 'Chargers')->whereHas('parent', fn($q) => $q->where('name', 'Electronics & Technology'))->first();
            $homeAppSub = Category::where('name', 'Home Appliances')->whereHas('parent', fn($q) => $q->where('name', 'Home & Kitchen'))->first();
            $kitchenAppSub = Category::where('name', 'Kitchen Appliances')->whereHas('parent', fn($q) => $q->where('name', 'Home & Kitchen'))->first();
            $smartwatchSub = Category::where('name', 'Smart Watches')->whereHas('parent', fn($q) => $q->where('name', 'Jewellery & Watches'))->first();

            // Reassign existing realistic products based on title keywords
            foreach (Product::all() as $prod) {
                $titleLower = strtolower($prod->title);

                if (str_contains($titleLower, 'iphone') || str_contains($titleLower, 'galaxy s24') || str_contains($titleLower, 'galaxy m15') || str_contains($titleLower, 'nord') || str_contains($titleLower, 'oneplus 12r') || str_contains($titleLower, '5g')) {
                    if ($mobilesSub) $prod->update(['category_id' => $mobilesSub->id]);
                } elseif (str_contains($titleLower, 'laptop') || str_contains($titleLower, 'macbook') || str_contains($titleLower, 'inspiron') || str_contains($titleLower, 'hp 15s')) {
                    if ($laptopsSub) $prod->update(['category_id' => $laptopsSub->id]);
                } elseif (str_contains($titleLower, 'tv') || str_contains($titleLower, 'bravia') || str_contains($titleLower, 'smart led')) {
                    if ($tvSub) $prod->update(['category_id' => $tvSub->id]);
                } elseif (str_contains($titleLower, 'smart watch') || str_contains($titleLower, 'smartwatch') || str_contains($titleLower, 'colorfit') || str_contains($titleLower, 'wave call')) {
                    if ($smartwatchSub) $prod->update(['category_id' => $smartwatchSub->id]);
                } elseif (str_contains($titleLower, 'soundbar') || str_contains($titleLower, 'speaker') || str_contains($titleLower, 'stone 180')) {
                    if ($speakersSub) $prod->update(['category_id' => $speakersSub->id]);
                } elseif (str_contains($titleLower, 'earbuds') || str_contains($titleLower, 'headphone') || str_contains($titleLower, 'airdopes') || str_contains($titleLower, 'rockerz') || str_contains($titleLower, 'wh-1000xm4')) {
                    if ($headphonesSub) $prod->update(['category_id' => $headphonesSub->id]);
                } elseif (str_contains($titleLower, 'adapter') || str_contains($titleLower, 'charger')) {
                    if ($chargersSub) $prod->update(['category_id' => $chargersSub->id]);
                } elseif (str_contains($titleLower, 'keyboard') || str_contains($titleLower, 'mouse') || str_contains($titleLower, 'router') || str_contains($titleLower, 'flash drive') || str_contains($titleLower, 'monitor')) {
                    if ($accessoriesSub) $prod->update(['category_id' => $accessoriesSub->id]);
                } elseif (str_contains($titleLower, 'air fryer') || str_contains($titleLower, 'microwave') || str_contains($titleLower, 'water purifier')) {
                    if ($kitchenAppSub) $prod->update(['category_id' => $kitchenAppSub->id]);
                } else {
                    if ($homeAppSub) $prod->update(['category_id' => $homeAppSub->id]);
                }
            }

            // 5. Delete old legacy categories that are no longer part of official 11 root categories
            $officialMainNames = [
                'Fashion & Clothing',
                'Footwear & Accessories',
                'Jewellery & Watches',
                'Electronics & Technology',
                'Home & Kitchen',
                'Beauty, Health & Personal Care',
                'Toys, Baby & Kids',
                'Sports & Fitness',
                'Books & Stationery',
                'Automotive & Industrial',
                'Other Categories',
            ];

            // Only delete root categories not in official list and having no products or children
            $legacyRoots = Category::whereNull('parent_id')
                ->whereNotIn('name', $officialMainNames)
                ->get();

            foreach ($legacyRoots as $lr) {
                // If any products are still pointing to it, move them to appropriate official subcategory
                if ($lr->products()->count() > 0) {
                    $lr->products()->update(['category_id' => $homeAppSub ? $homeAppSub->id : 1]);
                }
                // If any subcategories exist under it, move to Other Categories
                if ($lr->children()->count() > 0) {
                    $otherRoot = Category::where('name', 'Other Categories')->first();
                    if ($otherRoot) {
                        $lr->children()->update(['parent_id' => $otherRoot->id]);
                    }
                }
                $lr->delete();
            }

            // 6. Ensure Apple Watch Series 9 & Samsung Galaxy Watch 6 exist in Smart Watches
            $seller = Seller::first();
            $location = InventoryLocation::first();
            $brandApple = Brand::where('name', 'Apple')->first();
            $brandSamsung = Brand::where('name', 'Samsung')->first();

            if ($seller && $location && $smartwatchSub) {
                // Apple Watch Series 9
                $appleWatch = Product::firstOrCreate(
                    ['slug' => 'apple-watch-series-9-gps-45mm'],
                    [
                        'seller_id' => $seller->id,
                        'brand_id' => $brandApple?->id,
                        'category_id' => $smartwatchSub->id,
                        'title' => 'Apple Watch Series 9 (GPS, 45mm) Midnight Aluminium Case with Midnight Sport Band',
                        'short_desc' => 'Apple Watch Series 9 with S9 SiP, brighter display, Double Tap gesture, and advanced health tracking.',
                        'description' => '<p><strong>Smarter. Brighter. Mightier.</strong> The Apple Watch Series 9 brings powerful health insights, safety features, and innovative Double Tap interactions powered by the revolutionary S9 SiP processor.</p>',
                        'status' => ProductStatus::ACTIVE,
                        'product_type' => ProductType::SIMPLE,
                        'hsn_code' => '85176290',
                        'tax_percent' => 18.00,
                        'return_window_days' => 7,
                        'is_returnable' => true,
                        'is_cod_allowed' => true,
                        'is_quick_capable' => false,
                        'meta_title' => 'Apple Watch Series 9 GPS 45mm Online | OneStall Assured',
                        'meta_description' => 'Buy Apple Watch Series 9 GPS 45mm online at best price with 1-year brand warranty on OneStall.',
                    ]
                );

                $v1 = ProductVariant::firstOrCreate(
                    ['sku' => 'SKU-AW-S9-45M-MID'],
                    [
                        'product_id' => $appleWatch->id,
                        'name' => $appleWatch->title,
                        'mrp' => 44900.00,
                        'selling_price' => 41999.00,
                        'cost_price' => 38000.00,
                        'weight_grams' => 320,
                        'is_default' => true,
                        'is_active' => true,
                    ]
                );

                Inventory::firstOrCreate(
                    ['variant_id' => $v1->id, 'location_id' => $location->id],
                    ['quantity_on_hand' => 25, 'low_stock_threshold' => 5, 'is_quick_available' => false]
                );

                ProductMedia::firstOrCreate(
                    ['product_id' => $appleWatch->id, 'path' => 'products/prod-watch-noise-colorfit.svg'],
                    ['type' => 'image', 'sort_order' => 1]
                );

                ProductSpecification::firstOrCreate(
                    ['product_id' => $appleWatch->id, 'key' => 'Case Size'],
                    ['group' => 'General', 'value' => '45mm']
                );
                ProductSpecification::firstOrCreate(
                    ['product_id' => $appleWatch->id, 'key' => 'Display'],
                    ['group' => 'General', 'value' => 'Always-On Retina OLED (up to 2000 nits)']
                );
                ProductSpecification::firstOrCreate(
                    ['product_id' => $appleWatch->id, 'key' => 'Water Resistance'],
                    ['group' => 'General', 'value' => '50m Water Resistant (WR50)']
                );
                ProductSpecification::firstOrCreate(
                    ['product_id' => $appleWatch->id, 'key' => 'Battery Life'],
                    ['group' => 'General', 'value' => 'Up to 18 hours (36 hours in Low Power Mode)']
                );

                // Samsung Galaxy Watch 6
                $samsungWatch = Product::firstOrCreate(
                    ['slug' => 'samsung-galaxy-watch-6-bluetooth-44mm'],
                    [
                        'seller_id' => $seller->id,
                        'brand_id' => $brandSamsung?->id,
                        'category_id' => $smartwatchSub->id,
                        'title' => 'Samsung Galaxy Watch 6 (Bluetooth, 44mm) Graphite Aluminium Case with Sapphire Crystal',
                        'short_desc' => 'Samsung Galaxy Watch 6 with Sleep Coaching, ECG, Blood Pressure monitoring, and 20% larger display.',
                        'description' => '<p>Start your everyday wellness journey with <strong>Galaxy Watch 6</strong>. Features a slimmer bezel, 20% larger screen, and personalized heart rate zones.</p>',
                        'status' => ProductStatus::ACTIVE,
                        'product_type' => ProductType::SIMPLE,
                        'hsn_code' => '85176290',
                        'tax_percent' => 18.00,
                        'return_window_days' => 7,
                        'is_returnable' => true,
                        'is_cod_allowed' => true,
                        'is_quick_capable' => false,
                        'meta_title' => 'Samsung Galaxy Watch 6 Bluetooth 44mm | OneStall',
                        'meta_description' => 'Buy Samsung Galaxy Watch 6 with Sapphire Crystal display and comprehensive health tracking on OneStall.',
                    ]
                );

                $v2 = ProductVariant::firstOrCreate(
                    ['sku' => 'SKU-GW6-44M-GRP'],
                    [
                        'product_id' => $samsungWatch->id,
                        'name' => $samsungWatch->title,
                        'mrp' => 33999.00,
                        'selling_price' => 29999.00,
                        'cost_price' => 26000.00,
                        'weight_grams' => 300,
                        'is_default' => true,
                        'is_active' => true,
                    ]
                );

                Inventory::firstOrCreate(
                    ['variant_id' => $v2->id, 'location_id' => $location->id],
                    ['quantity_on_hand' => 30, 'low_stock_threshold' => 5, 'is_quick_available' => false]
                );

                ProductMedia::firstOrCreate(
                    ['product_id' => $samsungWatch->id, 'path' => 'products/prod-watch-noise-colorfit.svg'],
                    ['type' => 'image', 'sort_order' => 1]
                );

                ProductSpecification::firstOrCreate(
                    ['product_id' => $samsungWatch->id, 'key' => 'Screen Type'],
                    ['group' => 'General', 'value' => 'Super AMOLED with Sapphire Crystal']
                );
                ProductSpecification::firstOrCreate(
                    ['product_id' => $samsungWatch->id, 'key' => 'Sensors'],
                    ['group' => 'General', 'value' => 'BioActive Sensor (Optical Heart Rate + Electrical Heart Signal + BIA)']
                );
            }
        });
    }
}
