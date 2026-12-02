<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'default_commission_pct',
                'value' => '10.00',
                'type' => 'float',
                'group' => 'commission',
                'label' => 'Default Platform Commission Rate (%)',
                'description' => 'Platform fee percentage charged on completed marketplace orders',
                'is_public' => false,
            ],
            [
                'key' => 'default_delivery_radius_km',
                'value' => '8.00',
                'type' => 'float',
                'group' => 'logistics',
                'label' => 'Quick Commerce Delivery Radius (km)',
                'description' => 'Maximum distance radius for physical store connect and 10-30 min hyper-local deliveries',
                'is_public' => true,
            ],
            [
                'key' => 'base_delivery_fee',
                'value' => '40.00',
                'type' => 'float',
                'group' => 'logistics',
                'label' => 'Base Delivery Fee',
                'description' => 'Standard starting shipping charge for local deliveries',
                'is_public' => true,
            ],
            [
                'key' => 'free_delivery_threshold',
                'value' => '499.00',
                'type' => 'float',
                'group' => 'logistics',
                'label' => 'Free Delivery Cart Minimum',
                'description' => 'Cart subtotal required to qualify for free shipping',
                'is_public' => true,
            ],
            [
                'key' => 'order_number_prefix',
                'value' => 'AZ-',
                'type' => 'string',
                'group' => 'orders',
                'label' => 'Order Code Prefix',
                'description' => 'Prefix assigned to customer order identifiers',
                'is_public' => false,
            ],
            [
                'key' => 'cargo_tracking_prefix',
                'value' => 'AZL-',
                'type' => 'string',
                'group' => 'cargo',
                'label' => 'Cargo Waybill Prefix',
                'description' => 'Tracking number prefix for ALLZONE Cargo logistics consignments',
                'is_public' => true,
            ],
            [
                'key' => 'fulfilment_priority',
                'value' => json_encode([
                    'PHYSICAL_STORE_CONNECT',
                    'SELLER_WAREHOUSE',
                    'ALLZONE_FULFILMENT_HUB',
                    'CARGO_HUB',
                ]),
                'type' => 'json',
                'group' => 'fulfilment',
                'label' => 'Fulfilment Node Priority Order',
                'description' => 'Order in which routing algorithm searches for stock allocation',
                'is_public' => false,
            ],
            [
                'key' => 'currency',
                'value' => 'INR',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Store Currency Code',
                'description' => 'ISO standard 3-character currency code',
                'is_public' => true,
            ],
            [
                'key' => 'currency_symbol',
                'value' => '₹',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Currency Symbol',
                'description' => 'Visual currency glyph',
                'is_public' => true,
            ],
            [
                'key' => 'name',
                'value' => 'ALLZONE',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Platform Name',
                'description' => 'Brand name of the platform',
                'is_public' => true,
            ],
            [
                'key' => 'company_name',
                'value' => 'SK Refrigeration',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Company Legal Name',
                'description' => 'Registered corporate entity name',
                'is_public' => true,
            ],
            [
                'key' => 'company_address',
                'value' => 'Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Registered Office Address',
                'description' => 'Official corporate registered address',
                'is_public' => true,
            ],
            [
                'key' => 'office_address',
                'value' => 'Plot No 5326 Street no 1 preet nagar tajpur road Ludhiana Punjab 141010',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Business Office Address',
                'description' => 'Official business correspondence address',
                'is_public' => true,
            ],
            [
                'key' => 'company_gstin',
                'value' => '03ASJPM4611Q1ZH',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Company GSTIN Number',
                'description' => '15-digit GST registration identification number',
                'is_public' => true,
            ],
            [
                'key' => 'platform_gstin',
                'value' => '03ASJPM4611Q1ZH',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Platform GSTIN',
                'description' => 'Marketplace platform GSTIN for invoicing',
                'is_public' => true,
            ],
            [
                'key' => 'support_phone',
                'value' => '9839991773',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Customer Care Hotline',
                'description' => 'Primary customer support telephone number',
                'is_public' => true,
            ],
            [
                'key' => 'support_whatsapp',
                'value' => '9839991773',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Support WhatsApp Number',
                'description' => 'Official customer care WhatsApp contact',
                'is_public' => true,
            ],
            [
                'key' => 'support_email',
                'value' => 'gatimaan.enterprises1986@gmail.com',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Support Email Address',
                'description' => 'Primary customer support inbox',
                'is_public' => true,
            ],
            [
                'key' => 'brand_tagline',
                'value' => 'Shop Smart • Live Better',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Marketplace Tagline',
                'description' => 'Official ALLZONE slogan / motto',
                'is_public' => true,
            ],
            [
                'key' => 'tagline',
                'value' => 'Shop Smart • Live Better',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Tagline',
                'description' => 'Official ALLZONE slogan / motto',
                'is_public' => true,
            ],
            [
                'key' => 'logo_url',
                'value' => '/images/allzone-official-logo.jpg',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Marketplace Official Logo',
                'description' => 'Official ALLZONE logo URL',
                'is_public' => true,
            ],
            [
                'key' => 'default_city',
                'value' => 'Ludhiana',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Default Operational City',
                'description' => 'Default hub city for location detection fallback',
                'is_public' => true,
            ],
            [
                'key' => 'default_state',
                'value' => 'Punjab',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Default Operational State',
                'description' => 'Default hub state',
                'is_public' => true,
            ],
            [
                'key' => 'default_pincode',
                'value' => '141010',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Default Pincode',
                'description' => 'Default postal code fallback',
                'is_public' => true,
            ],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
