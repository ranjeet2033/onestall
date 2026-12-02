<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OfficialCategorySeeder extends Seeder
{
    /**
     * Run the database seeds for official OneStall category & subcategory structure.
     */
    public function run(): void
    {
        $taxonomy = [
            'Fashion & Clothing' => [
                'commission' => 12.00,
                'image' => 'categories/fashion-garments.svg',
                'subcategories' => [
                    'Men’s Clothing',
                    'Women’s Clothing',
                    'Kids’ Clothing',
                    'Sarees',
                    'Kurtis & Kurtas',
                    'Ethnic Wear',
                    'Western Wear',
                    'T-Shirts',
                    'Shirts',
                    'Jeans & Trousers',
                    'Dresses',
                    'Innerwear',
                    'Winter Wear',
                    'Clothing Accessories',
                ],
            ],
            'Footwear & Accessories' => [
                'commission' => 12.00,
                'image' => 'categories/fashion-garments.svg',
                'subcategories' => [
                    'Men’s Shoes',
                    'Women’s Shoes',
                    'Kids’ Shoes',
                    'Sandals & Slippers',
                    'Sports Shoes',
                    'Boots',
                    'Bags',
                    'Handbags',
                    'Wallets',
                    'Belts',
                    'Luggage & Travel Accessories',
                ],
            ],
            'Jewellery & Watches' => [
                'commission' => 10.00,
                'image' => 'categories/computer-accessories.svg',
                'subcategories' => [
                    'Artificial Jewellery',
                    'Gold Jewellery',
                    'Silver Jewellery',
                    'Diamond Jewellery',
                    'Necklace Sets',
                    'Earrings',
                    'Bangles',
                    'Rings',
                    'Bracelets',
                    'Anklets',
                    'Watches',
                    'Smart Watches',
                ],
            ],
            'Electronics & Technology' => [
                'commission' => 6.00,
                'image' => 'categories/electronics.svg',
                'subcategories' => [
                    'Mobiles',
                    'Mobile Accessories',
                    'Mobile Covers',
                    'Chargers',
                    'Power Banks',
                    'Laptops',
                    'Computers',
                    'Computer Accessories',
                    'Tablets',
                    'Printers',
                    'Cameras',
                    'Camera Accessories',
                    'Gaming Consoles',
                    'Gaming Accessories',
                    'Smart Devices',
                    'Wearable Devices',
                    'Drones',
                    'Audio & Video',
                    'Headphones & Earphones',
                    'Speakers',
                    'Televisions',
                ],
            ],
            'Home & Kitchen' => [
                'commission' => 10.00,
                'image' => 'categories/home-kitchen.svg',
                'subcategories' => [
                    'Kitchen Appliances',
                    'Cookware',
                    'Serveware',
                    'Kitchen Tools',
                    'Kitchen Storage',
                    'Home Appliances',
                    'Furniture',
                    'Beds',
                    'Sofas',
                    'Tables & Chairs',
                    'Mattresses',
                    'Home Furnishing',
                    'Bedsheets',
                    'Curtains',
                    'Blankets',
                    'Carpets & Rugs',
                    'Home Decor',
                    'Wall Decor',
                    'Home Lighting',
                    'Bathroom Accessories',
                    'Cleaning Supplies',
                    'Storage & Organizers',
                ],
            ],
            'Beauty, Health & Personal Care' => [
                'commission' => 8.00,
                'image' => 'categories/beauty-personal-care.svg',
                'subcategories' => [
                    'Beauty Products',
                    'Makeup',
                    'Skincare',
                    'Haircare',
                    'Perfumes & Fragrances',
                    'Men’s Grooming',
                    'Personal Care Appliances',
                    'Healthcare Products',
                    'Health Devices',
                    'Bath & Body Products',
                ],
            ],
            'Toys, Baby & Kids' => [
                'commission' => 10.00,
                'image' => 'categories/toys-baby.svg',
                'subcategories' => [
                    'Toys',
                    'Educational Toys',
                    'Musical Toys',
                    'Remote Control Toys',
                    'Electronic Toys',
                    'Baby Toys',
                    'Soft Toys',
                    'Board Games',
                    'Puzzles',
                    'Outdoor Play Equipment',
                    'Baby Care',
                    'Baby Clothing',
                    'Baby Feeding Products',
                    'Kids Accessories',
                    'Doctor Play Sets',
                    'Building Blocks',
                ],
            ],
            'Sports & Fitness' => [
                'commission' => 9.00,
                'image' => 'categories/sports-fitness.svg',
                'subcategories' => [
                    'Fitness Equipment',
                    'Gym Accessories',
                    'Yoga Products',
                    'Sports Equipment',
                    'Cricket',
                    'Football',
                    'Badminton',
                    'Cycling Accessories',
                    'Camping & Hiking',
                    'Exercise & Fitness Accessories',
                ],
            ],
            'Books & Stationery' => [
                'commission' => 8.00,
                'image' => 'categories/books-stationery.svg',
                'subcategories' => [
                    'Books',
                    'School Books',
                    'Educational Books',
                    'Novels',
                    'Competitive Exam Books',
                    'Office Supplies',
                    'Pens & Pencils',
                    'Notebooks',
                    'Art & Craft Supplies',
                    'School Bags',
                ],
            ],
            'Automotive & Industrial' => [
                'commission' => 10.00,
                'image' => 'categories/electronics.svg',
                'subcategories' => [
                    'Automotive Accessories',
                    'Car Accessories',
                    'Bike Accessories',
                    'Vehicle Parts',
                    'Tools & Hardware',
                    'Home Improvement',
                    'Building Materials',
                    'Industrial Supplies',
                    'Scientific Supplies',
                    'Electrical Supplies',
                    'Automation & Robotics',
                ],
            ],
            'Other Categories' => [
                'commission' => 10.00,
                'image' => 'categories/grocery-fmcg.svg',
                'subcategories' => [
                    'Food Products',
                    'Grocery & Daily Essentials',
                    'Pet Supplies',
                    'Musical Instruments',
                    'Music & Movies',
                    'Posters',
                    'Paintings & Art',
                    'Festive Decor',
                    'Gift Items',
                    'Digital Products',
                    'Sunglasses & Eyewear',
                    'Vehicles',
                ],
            ],
        ];

        $mainSort = 1;

        foreach ($taxonomy as $mainName => $mainData) {
            $mainSlug = Str::slug($mainName);
            $mainCat = Category::updateOrCreate(
                ['slug' => $mainSlug],
                [
                    'name' => $mainName,
                    'parent_id' => null,
                    'commission_percent' => $mainData['commission'],
                    'image' => $mainData['image'],
                    'is_active' => true,
                    'is_quick_eligible' => false,
                    'sort_order' => $mainSort++,
                    'meta_title' => "{$mainName} Online - Best Prices & Offers | OneStall",
                    'meta_description' => "Explore wide range of {$mainName} on OneStall. Verified sellers, genuine quality, and reliable doorstep delivery.",
                ]
            );

            $subSort = 1;
            foreach ($mainData['subcategories'] as $subName) {
                // Ensure unique slug across the platform
                $baseSubSlug = Str::slug($subName);
                $existing = Category::where('slug', $baseSubSlug)->where('id', '!=', $mainCat->id)->first();
                if ($existing && $existing->parent_id !== $mainCat->id) {
                    $subSlug = Str::slug("{$mainSlug}-{$baseSubSlug}");
                } else {
                    $subSlug = $baseSubSlug;
                }

                Category::updateOrCreate(
                    [
                        'parent_id' => $mainCat->id,
                        'name' => $subName,
                    ],
                    [
                        'slug' => $subSlug,
                        'commission_percent' => $mainData['commission'],
                        'image' => $mainData['image'],
                        'is_active' => true,
                        'is_quick_eligible' => false,
                        'sort_order' => $subSort++,
                        'meta_title' => "Buy {$subName} Online | OneStall {$mainName}",
                        'meta_description' => "Shop latest {$subName} online at unbeatable prices on OneStall. Assured delivery & genuine brands.",
                    ]
                );
            }
        }
    }
}
