<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display categorized tabbed platform settings.
     */
    public function index(Request $request): View
    {
        $currentTab = $request->query('tab', 'general');

        $groups = [
            'general' => 'General & Platform Info',
            'returns' => 'Returns & Refunds Policy',
            'seo' => 'SEO & Meta Tags',
            'payment' => 'Payment Gateways & COD',
            'notification' => 'Notifications & Alerts',
            'fulfilment' => 'Fulfilment Priorities & SLAs',
            'commission' => 'Commissions & Tax Defaults',
            'delivery' => 'Delivery Radius & Thresholds',
            'referral' => 'Referral Program (Refer & Earn)',
            'rider_payout' => 'Rider Payout & Fleet Rates',
        ];

        // Ensure essential defaults exist in DB
        $this->ensureEssentialSettings();

        $settings = Setting::all()->groupBy('group');

        return view('admin.settings.index', compact('settings', 'groups', 'currentTab'));
    }

    /**
     * Update platform configuration settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable',
            'tab' => 'nullable|string',
        ]);

        foreach ($payload['settings'] as $key => $value) {
            Setting::set($key, $value);
        }

        if (function_exists('activity')) {
            activity('settings')
                ->causedBy(auth()->user())
                ->withProperties(['keys' => array_keys($payload['settings'])])
                ->log("System settings updated: " . implode(', ', array_keys($payload['settings'])));
        }

        $tab = $request->input('tab', 'general');

        return redirect()->route('admin.settings.index', ['tab' => $tab])->with('success', 'System platform settings updated successfully.');
    }

    /**
     * Trigger artisan storage:link to connect public/storage with storage/app/public.
     */
    public function linkStorage(): RedirectResponse
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $output = trim(\Illuminate\Support\Facades\Artisan::output());
            return back()->with('success', 'Storage link executed: ' . ($output ?: 'The [public/storage] link has been connected to [storage/app/public].'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Symlink execution note: ' . $e->getMessage() . '. Automatic route fallback is active and serving files.');
        }
    }

    /**
     * Test Payment Gateway (Cashfree or Razorpay) API connectivity & credentials.
     */
    public function testGateway(Request $request): \Illuminate\Http\JsonResponse
    {
        $gateway = strtolower((string) $request->input('gateway', 'cashfree'));

        if ($gateway === 'razorpay') {
            $keyId = trim((string) ($request->input('razorpay_key_id') ?: Setting::get('razorpay_key_id', config('services.razorpay.key_id', ''))));
            $keySecret = trim((string) ($request->input('razorpay_key_secret') ?: Setting::get('razorpay_key_secret', config('services.razorpay.key_secret', ''))));

            if ($keyId === '' || $keySecret === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay Key ID and Key Secret are required before testing connection.',
                ], 422);
            }

            if (str_contains($keyId, 'sample') || str_contains($keyId, 'onestall_key')) {
                return response()->json([
                    'success' => true,
                    'sandbox' => true,
                    'message' => 'Razorpay sandbox placeholder keys validated locally. Enter live/test API keys from Razorpay Dashboard to verify remote handshake.',
                ]);
            }

            try {
                $response = \Illuminate\Support\Facades\Http::withBasicAuth($keyId, $keySecret)
                    ->timeout(8)
                    ->get('https://api.razorpay.com/v1/orders', ['count' => 1]);

                if ($response->successful()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Connected to Razorpay API successfully (' . (str_starts_with($keyId, 'rzp_live_') ? 'Live Mode' : 'Test Mode') . ').',
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay rejected credentials: ' . ($response->json('error.description') ?? 'HTTP ' . $response->status()),
                ], 422);
            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay API unreachable: ' . $e->getMessage(),
                ], 502);
            }
        }

        // Default: Cashfree
        $appId = trim((string) ($request->input('cashfree_app_id') ?: Setting::get('cashfree_app_id', config('services.cashfree.app_id', ''))));
        $secret = trim((string) ($request->input('cashfree_secret_key') ?: Setting::get('cashfree_secret_key', config('services.cashfree.secret_key', ''))));
        $env = strtolower((string) ($request->input('cashfree_environment') ?: Setting::get('cashfree_environment', config('services.cashfree.environment', 'sandbox'))));
        $apiVer = (string) ($request->input('cashfree_api_version') ?: Setting::get('cashfree_api_version', '2023-08-01'));

        if ($appId === '' || $secret === '') {
            return response()->json([
                'success' => false,
                'message' => 'Cashfree App ID and Secret Key are required before testing connection.',
            ], 422);
        }

        if (str_contains($appId, 'cf_test')) {
            return response()->json([
                'success' => true,
                'sandbox' => true,
                'message' => 'Cashfree sandbox credentials formatted properly. Enter real Cashfree App ID & Secret to run remote handshake.',
            ]);
        }

        $baseUrl = $env === 'production' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'x-client-id' => $appId,
                'x-client-secret' => $secret,
                'x-api-version' => $apiVer,
            ])->timeout(8)->get("{$baseUrl}/orders/nonexistent-ping");

            // 404 from Cashfree PG orders endpoint means auth headers succeeded and order simply doesn't exist
            if ($response->status() === 404 || $response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => "Connected to Cashfree PG ({$env}) successfully!",
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Cashfree authentication error: ' . ($response->json('message') ?? 'HTTP ' . $response->status()),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cashfree API unreachable: ' . $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Ensure core platform default keys exist in DB.
     */
    protected function ensureEssentialSettings(): void
    {
        $defaults = [
            // General
            ['key' => 'name', 'value' => 'OneStall', 'group' => 'general', 'label' => 'Platform Store Name', 'type' => 'string'],
            ['key' => 'company_name', 'value' => 'ANYURVA AYURVEDA PRIVATE LIMITED', 'group' => 'general', 'label' => 'Operating Company / Entity Name', 'type' => 'string'],
            ['key' => 'company_address', 'value' => '569/153 KHA, Barigawan, KP Road, 32 BN PAC, Lucknow - 226023, Uttar Pradesh, India', 'group' => 'general', 'label' => 'Official Registered Address', 'type' => 'textarea'],
            ['key' => 'office_address', 'value' => '569/153 KHA, Barigawan, KP Road, 32 BN PAC, Lucknow - 226023, Uttar Pradesh, India', 'group' => 'general', 'label' => 'Business Office Address', 'type' => 'textarea'],
            ['key' => 'company_gstin', 'value' => '', 'group' => 'general', 'label' => 'Company GSTIN Number', 'type' => 'string'],
            ['key' => 'platform_gstin', 'value' => '', 'group' => 'general', 'label' => 'Platform GSTIN for Invoices', 'type' => 'string'],
            ['key' => 'currency', 'value' => 'INR', 'group' => 'general', 'label' => 'Primary Currency Code', 'type' => 'string'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general', 'label' => 'Currency Symbol', 'type' => 'string'],
            ['key' => 'timezone', 'value' => 'Asia/Kolkata', 'group' => 'general', 'label' => 'System Timezone', 'type' => 'string'],
            ['key' => 'support_email', 'value' => 'support@onestallcargo.com', 'group' => 'general', 'label' => 'Customer Support Email', 'type' => 'string'],
            ['key' => 'support_phone', 'value' => '+91 73764 90981', 'group' => 'general', 'label' => 'Customer Support Phone / Helpline', 'type' => 'string'],
            ['key' => 'support_whatsapp', 'value' => '+91 73764 90981', 'group' => 'general', 'label' => 'Official WhatsApp Contact', 'type' => 'string'],
            ['key' => 'brand_tagline', 'value' => 'Electronics, Appliances & Express Delivery', 'group' => 'general', 'label' => 'Brand Tagline / Slogan', 'type' => 'string'],
            ['key' => 'default_city', 'value' => 'Lucknow', 'group' => 'general', 'label' => 'Default Operational City', 'type' => 'string'],
            ['key' => 'default_state', 'value' => 'Uttar Pradesh', 'group' => 'general', 'label' => 'Default Operational State', 'type' => 'string'],
            ['key' => 'default_pincode', 'value' => '226023', 'group' => 'general', 'label' => 'Default Pincode', 'type' => 'string'],

            // SEO
            ['key' => 'meta_title', 'value' => 'OneStall - Multi-Vendor Marketplace', 'group' => 'seo', 'label' => 'Default SEO Meta Title', 'type' => 'string'],
            ['key' => 'meta_description', 'value' => 'Shop groceries, electronics, and daily essentials with instant 10-30 min quick delivery or nationwide cargo shipping.', 'group' => 'seo', 'label' => 'Default Meta Description', 'type' => 'textarea'],
            ['key' => 'meta_keywords', 'value' => 'onestall, online shopping india, electronics, appliances, perfumes, quick commerce delivery', 'group' => 'seo', 'label' => 'Default E-Commerce Product SEO Keywords', 'type' => 'textarea'],
            ['key' => 'google_site_verification', 'value' => '', 'group' => 'seo', 'label' => 'Google Search Console Verification Code', 'type' => 'string'],
            ['key' => 'bing_site_verification', 'value' => '', 'group' => 'seo', 'label' => 'Bing Webmaster Verification Code', 'type' => 'string'],
            ['key' => 'default_og_image', 'value' => '', 'group' => 'seo', 'label' => 'Default Social Share Image (OG Image URL)', 'type' => 'string'],
            ['key' => 'robots_txt', 'value' => '', 'group' => 'seo', 'label' => 'Custom robots.txt Rules (Blank for Auto-Generated)', 'type' => 'textarea'],
            ['key' => 'social_facebook', 'value' => '', 'group' => 'seo', 'label' => 'Facebook Page URL', 'type' => 'string'],
            ['key' => 'social_instagram', 'value' => '', 'group' => 'seo', 'label' => 'Instagram Profile URL', 'type' => 'string'],
            ['key' => 'social_twitter', 'value' => '', 'group' => 'seo', 'label' => 'Twitter / X Profile URL', 'type' => 'string'],
            ['key' => 'social_linkedin', 'value' => '', 'group' => 'seo', 'label' => 'LinkedIn Company URL', 'type' => 'string'],

            // Payment
            ['key' => 'payment_gateway_default', 'value' => 'cashfree', 'group' => 'payment', 'label' => 'Default Payment Gateway', 'type' => 'string'],
            ['key' => 'cashfree_enabled', 'value' => '1', 'group' => 'payment', 'label' => 'Enable Cashfree Payment Gateway', 'type' => 'boolean'],
            ['key' => 'cashfree_app_id', 'value' => '', 'group' => 'payment', 'label' => 'Cashfree App ID (Client ID)', 'type' => 'string'],
            ['key' => 'cashfree_secret_key', 'value' => '', 'group' => 'payment', 'label' => 'Cashfree Secret Key', 'type' => 'string'],
            ['key' => 'cashfree_environment', 'value' => 'sandbox', 'group' => 'payment', 'label' => 'Cashfree Environment (sandbox/production)', 'type' => 'string'],
            ['key' => 'cashfree_api_version', 'value' => '2023-08-01', 'group' => 'payment', 'label' => 'Cashfree API Version', 'type' => 'string'],
            ['key' => 'razorpay_enabled', 'value' => '1', 'group' => 'payment', 'label' => 'Enable Razorpay Payment Gateway', 'type' => 'boolean'],
            ['key' => 'razorpay_key_id', 'value' => 'rzp_test_sample', 'group' => 'payment', 'label' => 'Razorpay Key ID (Backup)', 'type' => 'string'],
            ['key' => 'razorpay_key_secret', 'value' => 'rzp_secret_sample', 'group' => 'payment', 'label' => 'Razorpay Secret Key (Backup)', 'type' => 'string'],
            ['key' => 'razorpay_webhook_secret', 'value' => '', 'group' => 'payment', 'label' => 'Razorpay Webhook Secret', 'type' => 'string'],
            ['key' => 'cod_allowed', 'value' => '1', 'group' => 'payment', 'label' => 'Enable Cash On Delivery (COD)', 'type' => 'boolean'],
            ['key' => 'cod_max_limit_amount', 'value' => '5000', 'group' => 'payment', 'label' => 'Maximum COD Order Limit (INR)', 'type' => 'number'],

            // Notification
            ['key' => 'order_sms_notifications', 'value' => '1', 'group' => 'notification', 'label' => 'Enable SMS Alerts', 'type' => 'boolean'],
            ['key' => 'low_stock_threshold_default', 'value' => '5', 'group' => 'notification', 'label' => 'Default Low Stock Alert Threshold', 'type' => 'number'],

            // Returns & Refunds Policy (Managed Strictly by Admin)
            ['key' => 'default_return_policy_type', 'value' => 'return_refund', 'group' => 'returns', 'label' => 'Standard Platform Return Policy Type', 'type' => 'string'],
            ['key' => 'return_window_days', 'value' => '2', 'group' => 'returns', 'label' => 'Standard Customer Return Window (Days)', 'type' => 'number'],
            ['key' => 'allowed_return_windows', 'value' => '2,7,10,14', 'group' => 'returns', 'label' => 'Quick Return Window Duration Options (Days, CSV)', 'type' => 'string'],
            ['key' => 'default_return_shipping_paid_by', 'value' => 'seller', 'group' => 'returns', 'label' => 'Default Reverse Cargo Shipping Borne By (seller/buyer)', 'type' => 'string'],
            ['key' => 'return_auto_approve_sla_hours', 'value' => '48', 'group' => 'returns', 'label' => 'Auto-Approve Return Request SLA (Hours)', 'type' => 'number'],

            // Fulfilment
            ['key' => 'fulfilment_priority_order', 'value' => 'nearby_store,nearby_seller,onestall_store,regional_warehouse,national_seller', 'group' => 'fulfilment', 'label' => 'Fulfilment Source Priority (CSV)', 'type' => 'string'],
            ['key' => 'quick_delivery_sla_mins', 'value' => '20', 'group' => 'fulfilment', 'label' => 'Quick Commerce Delivery Target SLA (Mins)', 'type' => 'number'],
            ['key' => 'quick_order_timeout_seconds', 'value' => '120', 'group' => 'fulfilment', 'label' => 'Store Acceptance Timeout (Seconds)', 'type' => 'number'],
            ['key' => 'quick_default_max_concurrent_orders', 'value' => '15', 'group' => 'fulfilment', 'label' => 'Max Concurrent Quick Orders Per Store', 'type' => 'number'],

            // Commission
            ['key' => 'default_commission_pct', 'value' => '10.00', 'group' => 'commission', 'label' => 'Default Platform Commission %', 'type' => 'number'],
            ['key' => 'commission_gst_pct', 'value' => '18.00', 'group' => 'commission', 'label' => 'GST on Platform Commission %', 'type' => 'number'],
            ['key' => 'payment_gateway_fee_pct', 'value' => '2.00', 'group' => 'commission', 'label' => 'Payment Gateway Fee %', 'type' => 'number'],

            // Delivery & Shipping Governance
            ['key' => 'default_shipping_method', 'value' => 'Standard Shipping', 'group' => 'delivery', 'label' => 'Standard Platform Shipping Method', 'type' => 'string'],
            ['key' => 'default_shipping_coverage', 'value' => 'All India', 'group' => 'delivery', 'label' => 'Serviceable Shipping Coverage', 'type' => 'string'],
            ['key' => 'default_dispatch_time', 'value' => '1-2 Days', 'group' => 'delivery', 'label' => 'Standard Order Dispatch Time', 'type' => 'string'],
            ['key' => 'default_delivery_radius_km', 'value' => '8.00', 'group' => 'delivery', 'label' => 'Standard Delivery Radius (km)', 'type' => 'number'],
            ['key' => 'quick_max_radius_km', 'value' => '5.00', 'group' => 'delivery', 'label' => '10-Minute Dark Store Max Radius (km)', 'type' => 'number'],
            ['key' => 'free_shipping_threshold', 'value' => '499.00', 'group' => 'delivery', 'label' => 'Free Shipping Order Minimum (INR)', 'type' => 'number'],
            ['key' => 'standard_delivery_fee', 'value' => '40.00', 'group' => 'delivery', 'label' => 'Base Delivery Fee (INR)', 'type' => 'number'],
            ['key' => 'min_order_value', 'value' => '99.00', 'group' => 'delivery', 'label' => 'Minimum Order Checkout Amount (INR)', 'type' => 'number'],

            // Referral Program
            ['key' => 'referral_enabled', 'value' => '1', 'group' => 'referral', 'label' => 'Enable Customer Referral Program (Refer & Earn)', 'type' => 'boolean'],
            ['key' => 'referral_referrer_bonus', 'value' => '50', 'group' => 'referral', 'label' => 'Referrer Wallet Reward per Signup (₹)', 'type' => 'number'],
            ['key' => 'referral_referee_bonus', 'value' => '50', 'group' => 'referral', 'label' => 'New Customer Welcome Bonus via Referral (₹)', 'type' => 'number'],

            // Rider Payout & Fleet Rates
            ['key' => 'rider_base_payout', 'value' => '35.00', 'group' => 'rider_payout', 'label' => 'Rider Base Payout per Order (₹)', 'type' => 'number'],
            ['key' => 'rider_base_threshold_km', 'value' => '3.00', 'group' => 'rider_payout', 'label' => 'Base Distance Included in Payout (km)', 'type' => 'number'],
            ['key' => 'rider_per_km_payout', 'value' => '10.00', 'group' => 'rider_payout', 'label' => 'Extra Distance Rate (₹ per km)', 'type' => 'number'],
            ['key' => 'rider_surge_bonus', 'value' => '0.00', 'group' => 'rider_payout', 'label' => 'Live Surge / Bad Weather Bonus (₹)', 'type' => 'number'],
            ['key' => 'rider_default_cash_limit', 'value' => '5000.00', 'group' => 'rider_payout', 'label' => 'Default COD Cash-In-Hand Limit per Rider (₹)', 'type' => 'number'],
        ];

        foreach ($defaults as $d) {
            $existing = Setting::where('key', $d['key'])->first();
            if (!$existing) {
                Setting::create($d);
            } else {
                $needsSave = false;
                if (empty($existing->group) || ($existing->group === 'general' && $d['group'] !== 'general')) {
                    $existing->group = $d['group'];
                    $needsSave = true;
                }
                if (empty($existing->label)) {
                    $existing->label = $d['label'];
                    $needsSave = true;
                }
                if (empty($existing->type) || ($existing->type === 'text' && $d['type'] === 'textarea')) {
                    $existing->type = $d['type'];
                    $needsSave = true;
                }
                if ($needsSave) {
                    $existing->save();
                }
            }
        }
    }
}
