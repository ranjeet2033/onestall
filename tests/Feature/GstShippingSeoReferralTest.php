<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StoreStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Referral;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\User;
use App\Services\Order\OrderPdfService;
use App\Services\Seo\SeoService;
use App\Services\Storefront\CartService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GstShippingSeoReferralTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_cart_and_invoice_use_actual_product_tax_percent_including_zero_percent_optional_gst(): void
    {
        Setting::set('default_gst_rate', 18.00);
        Setting::set('tax_inclusive', true);

        $customerUser = User::factory()->create();
        $customerUser->assignRole('customer');
        $customer = Customer::factory()->create(['user_id' => $customerUser->id]);

        $sellerUser = User::factory()->create();
        $sellerUser->assignRole('seller_owner');
        $seller = Seller::factory()->create(['user_id' => $sellerUser->id, 'status' => SellerStatus::APPROVED]);
        $store = Store::factory()->create(['seller_id' => $seller->id, 'status' => StoreStatus::ACTIVE]);

        // Product with 0% GST (optional GST) at Rs 399
        $zeroGstProduct = Product::factory()->create([
            'seller_id' => $seller->id,
            'status' => ProductStatus::ACTIVE,
            'tax_percent' => 0.00,
        ]);
        $zeroVariant = ProductVariant::factory()->create([
            'product_id' => $zeroGstProduct->id,
            'mrp' => 399,
            'selling_price' => 399,
        ]);

        $cart = Cart::create(['user_id' => $customerUser->id, 'customer_id' => $customer->id, 'is_active' => true]);
        CartItem::create([
            'cart_id' => $cart->id,
            'variant_id' => $zeroVariant->id,
            'quantity' => 1,
            'price_snapshot' => 399,
        ]);

        $summary = app(CartService::class)->getSummary($cart, $customerUser);
        $this->assertEquals(0.00, $summary['estimated_tax']);

        // Invoice for the 0% GST product should show 0.0% GST and 0.00 orderTax (not 18%!)
        $order = Order::create([
            'order_number' => 'OS-GST0-001',
            'customer_id' => $customer->id,
            'address_snapshot' => [
                'name' => 'Vishal',
                'phone' => '9876543210',
                'line1' => 'Sector 62',
                'city' => 'Noida',
                'state' => 'Uttar Pradesh',
                'pincode' => '201301',
            ],
            'subtotal' => 399,
            'discount' => 0,
            'delivery_fee' => 40,
            'tax' => 0,
            'total' => 439,
            'payment_method' => PaymentMethod::COD,
            'payment_status' => PaymentStatus::COD_PENDING,
            'status' => OrderStatus::PLACED,
        ]);

        $fo = FulfilmentOrder::create([
            'fulfilment_order_number' => 'OS-GST0-001-FO1',
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => 'placed',
            'subtotal' => 399,
            'delivery_fee' => 40,
            'total' => 439,
        ]);

        OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $zeroGstProduct->id,
            'variant_id' => $zeroVariant->id,
            'title' => $zeroGstProduct->title,
            'sku' => $zeroVariant->sku,
            'qty' => 1,
            'price' => 399,
            'total' => 399,
        ]);

        $data = app(OrderPdfService::class)->prepareInvoiceData($order);
        $this->assertEquals(0.0, $data['packages'][0]['items'][0]['tax_rate']);
        $this->assertEquals(0.00, $data['financials']['orderTax']);
        $this->assertEquals(399.00, $data['financials']['taxableAmount']);

        $html = view('pdf.invoice', $data)->render();
        $this->assertStringContainsString('0.0%', $html);
        $this->assertStringNotContainsString('font-weight: 600', $html);
    }

    public function test_shipping_label_pdf_renders_cleanly_with_dejavu_sans_and_protected_phone(): void
    {
        $customerUser = User::factory()->create();
        $customerUser->assignRole('customer');
        $customer = Customer::factory()->create(['user_id' => $customerUser->id]);

        $sellerUser = User::factory()->create();
        $sellerUser->assignRole('seller_owner');
        $seller = Seller::factory()->create(['user_id' => $sellerUser->id, 'status' => SellerStatus::APPROVED]);
        $store = Store::factory()->create(['seller_id' => $seller->id, 'status' => StoreStatus::ACTIVE]);
        StoreLocation::create([
            'store_id' => $store->id,
            'address' => '12 Main Road',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226023',
            'lat' => 26.8467,
            'lng' => 80.9462,
        ]);

        $order = Order::create([
            'order_number' => 'OS-LBL-001',
            'customer_id' => $customer->id,
            'address_snapshot' => [
                'name' => 'Buyer One',
                'phone' => '9876500999',
                'line1' => 'Street 5',
                'city' => 'Noida',
                'state' => 'Uttar Pradesh',
                'pincode' => '201310',
            ],
            'subtotal' => 499,
            'discount' => 0,
            'delivery_fee' => 0,
            'tax' => 0,
            'total' => 499,
            'payment_method' => PaymentMethod::COD,
            'payment_status' => PaymentStatus::COD_PENDING,
            'status' => OrderStatus::PLACED,
        ]);

        $fo = FulfilmentOrder::create([
            'fulfilment_order_number' => 'OS-LBL-001-FO1',
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'fulfilment_type' => FulfilmentType::QUICK,
            'status' => 'placed',
            'subtotal' => 499,
            'total' => 499,
        ]);

        Shipment::create([
            'fulfilment_order_id' => $fo->id,
            'shipment_number' => 'SHP-LBL-001',
            'courier' => 'OneStall Cargo',
            'awb' => 'AWB999888',
            'status' => ShipmentStatus::MANIFEST_CREATED,
            'weight' => 0.75,
            'cod_amount' => 499,
        ]);

        $html = view('pdf.shipping-label', ['fo' => $fo->load(['order.customerAddress', 'store.location', 'seller', 'shipment', 'items.variant'])])->render();
        $this->assertStringContainsString('DejaVu Sans', $html);
        $this->assertStringContainsString('QUICK EXPRESS', $html);
        $this->assertStringContainsString('AWB999888', $html);
        $this->assertStringContainsString('Privacy Protected', $html);
        $this->assertStringNotContainsString('9876500999', $html);

        $pdfResponse = app(OrderPdfService::class)->generateShippingLabelPdf($fo);
        $this->assertEquals(200, $pdfResponse->getStatusCode());
        $this->assertStringStartsWith('%PDF', (string) $pdfResponse->getContent());
    }

    public function test_admin_seo_settings_includes_meta_keywords_and_seo_service_falls_back_to_it(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.settings.index', ['tab' => 'seo']))
            ->assertOk()
            ->assertSee('meta_keywords')
            ->assertSee('Default E-Commerce Product SEO Keywords');

        Setting::set('meta_keywords', 'onestall india, electronics deals, authentic perfumes');

        $productWithoutKeywords = Product::factory()->create(['keywords' => null]);
        $meta = app(SeoService::class)->resolveMetadata('product', $productWithoutKeywords);

        $this->assertEquals('onestall india, electronics deals, authentic perfumes', $meta['keywords']);
    }

    public function test_customer_referral_signup_credits_both_wallets_and_renders_in_profile(): void
    {
        Setting::set('referral_enabled', '1');
        Setting::set('referral_referrer_bonus', '50');
        Setting::set('referral_referee_bonus', '75');

        $referrer = User::factory()->create([
            'name' => 'Aman Verma',
            'wallet_balance' => 100.00,
        ]);
        $referrer->assignRole('customer');
        Customer::factory()->create(['user_id' => $referrer->id]);
        $code = $referrer->ensureReferralCode();

        // Prefilled link /register?ref=CODE renders code
        $this->get(route('register', ['ref' => $code]))
            ->assertOk()
            ->assertSee($code);

        // Register a friend with that referral code
        $response = $this->post(route('register'), [
            'name' => 'Priya Singh',
            'email' => 'priya.ref@example.com',
            'phone' => '9876511223',
            'referral_code' => strtolower($code),
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect();

        $referrer->refresh();
        $referee = User::where('email', 'priya.ref@example.com')->firstOrFail();

        $this->assertEquals($referrer->id, $referee->referred_by);
        $this->assertNotEmpty($referee->referral_code);
        $this->assertEquals(150.00, (float) $referrer->wallet_balance);
        $this->assertEquals(75.00, (float) $referee->wallet_balance);

        $this->assertDatabaseHas('referrals', [
            'referrer_id' => $referrer->id,
            'referee_id' => $referee->id,
            'referral_code' => $code,
            'referrer_bonus' => 50.00,
            'referee_bonus' => 75.00,
            'status' => 'rewarded',
        ]);

        // Referrer profile Refer & Earn tab shows invited friend & reward
        $this->actingAs($referrer)
            ->get(route('customer.profile', ['tab' => 'referrals']))
            ->assertOk()
            ->assertSee($code)
            ->assertSee('Priya Singh')
            ->assertSee('150.00');
    }
}
