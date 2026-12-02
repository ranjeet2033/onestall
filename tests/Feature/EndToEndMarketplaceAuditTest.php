<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\StandardFulfilmentStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use App\Services\Cargo\ShiprocketLogisticsProvider;
use App\Services\Payment\Drivers\RazorpayGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EndToEndMarketplaceAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $sellerUser;
    protected Seller $seller;
    protected Store $store;
    protected InventoryLocation $location;
    protected User $customerUser;
    protected Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->seed(\Database\Seeders\SettingSeeder::class);
        $this->seed(\Database\Seeders\OfficialCategorySeeder::class);

        // Create Admin
        $this->adminUser = User::factory()->create([
            'email' => 'admin_test@allzone.in',
        ]);
        $this->adminUser->assignRole('admin');

        // Create Seller & Store
        $this->sellerUser = User::factory()->create([
            'email' => 'seller_test@allzone.in',
        ]);
        $this->sellerUser->assignRole('seller_owner');

        $this->seller = Seller::create([
            'user_id' => $this->sellerUser->id,
            'business_name' => 'SK Refrigeration & Electronics',
            'company_name' => 'SK Refrigeration',
            'legal_name' => 'SK Refrigeration Pvt Ltd',
            'status' => \App\Enums\SellerStatus::APPROVED,
            'pan' => 'ASJPM4611Q',
            'gstin' => '03ASJPM4611Q1ZH',
        ]);

        $this->store = Store::create([
            'seller_id' => $this->seller->id,
            'name' => 'ALLZONE Central Electronics Hub',
            'slug' => 'allzone-central-hub',
            'phone' => '9839991773',
            'email' => 'gatimaan.enterprises1986@gmail.com',
            'address' => 'Plot No 5326 Street no 1 preet nagar tajpur road',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'pincode' => '141010',
            'is_active' => true,
        ]);

        $this->location = InventoryLocation::create([
            'type' => 'warehouse',
            'store_id' => $this->store->id,
            'seller_id' => $this->seller->id,
            'name' => 'Central Hub Warehouse',
            'lat' => 30.9010,
            'lng' => 75.8573,
            'is_active' => true,
        ]);

        // Create Customer
        $this->customerUser = User::factory()->create([
            'email' => 'customer_test@example.com',
            'phone' => '9876543210',
        ]);
        $this->customerUser->assignRole('customer');

        $this->customer = Customer::create([
            'user_id' => $this->customerUser->id,
            'status' => 'active',
        ]);
    }

    /**
     * 1. Test official category tree contains all 11 main categories.
     */
    public function test_category_taxonomy_structure(): void
    {
        $this->assertEquals(11, Category::whereNull('parent_id')->count());
        $this->assertEquals(149, Category::whereNotNull('parent_id')->count());

        $electronics = Category::where('name', 'Electronics & Technology')->whereNull('parent_id')->first();
        $this->assertNotNull($electronics);

        $mobiles = Category::where('name', 'Mobiles')->where('parent_id', $electronics->id)->first();
        $this->assertNotNull($mobiles);

        $laptops = Category::where('name', 'Laptops')->where('parent_id', $electronics->id)->first();
        $this->assertNotNull($laptops);

        $tv = Category::where('name', 'Televisions')->where('parent_id', $electronics->id)->first();
        $this->assertNotNull($tv);
    }

    /**
     * 2. Test Customer Storefront browsing & category pages.
     */
    public function test_storefront_category_page_rendering(): void
    {
        $category = Category::where('name', 'Mobiles')->first();
        $response = $this->get(route('category.show', $category->slug));
        $response->assertStatus(200);
        $response->assertSee('Mobiles');
    }

    /**
     * 3. Test Product creation by Seller, stock assignment, and Storefront detail viewing.
     */
    public function test_seller_product_creation_and_storefront_view(): void
    {
        $mobilesCat = Category::where('name', 'Mobiles')->first();

        $product = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $mobilesCat->id,
            'title' => 'Apple iPhone 15 128GB Blue',
            'slug' => 'apple-iphone-15-128gb-blue',
            'short_desc' => 'Dynamic Island, 48MP Main camera and USB-C.',
            'description' => '<p>iPhone 15 brings you Dynamic Island, a 48MP Main camera, and USB-C.</p>',
            'status' => ProductStatus::ACTIVE,
            'product_type' => \App\Enums\ProductType::SIMPLE,
            'hsn_code' => '85171300',
            'tax_percent' => 18.00,
            'return_window_days' => 7,
            'is_returnable' => true,
            'is_cod_allowed' => true,
            'is_quick_capable' => false,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'IPH15-128-BLU',
            'name' => 'Apple iPhone 15 128GB Blue',
            'mrp' => 79900.00,
            'selling_price' => 69999.00,
            'cost_price' => 64000.00,
            'weight_grams' => 350,
            'is_default' => true,
            'is_active' => true,
        ]);

        Inventory::create([
            'variant_id' => $variant->id,
            'location_id' => $this->location->id,
            'quantity_on_hand' => 50,
            'low_stock_threshold' => 5,
            'is_quick_available' => false,
        ]);

        // Customer views product detail page
        $response = $this->get(route('product.show', $product->slug));
        $response->assertStatus(200);
        $response->assertSee('Apple iPhone 15 128GB Blue');
        $response->assertSee('69,999');
    }

    /**
     * 4. Test Customer Cart addition, quantity update, and calculation.
     */
    public function test_customer_cart_lifecycle(): void
    {
        $mobilesCat = Category::where('name', 'Mobiles')->first();
        $product = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $mobilesCat->id,
            'title' => 'Samsung Galaxy S24 5G 128GB',
            'slug' => 'samsung-galaxy-s24-5g-128gb',
            'status' => ProductStatus::ACTIVE,
            'product_type' => \App\Enums\ProductType::SIMPLE,
            'tax_percent' => 18.00,
            'is_returnable' => true,
            'is_cod_allowed' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'S24-128-BLK',
            'name' => 'Samsung Galaxy S24 5G',
            'mrp' => 74999.00,
            'selling_price' => 64999.00,
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->actingAs($this->customerUser);

        // Add to cart via API
        $response = $this->postJson(route('cart.add'), [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);
        $response->assertStatus(200);

        $cart = Cart::where('customer_id', $this->customer->id)->with('items')->first();
        $this->assertNotNull($cart);
        $this->assertCount(1, $cart->items);
        $this->assertEquals(2, $cart->items->first()->quantity);
        $this->assertEquals(129998.00, (float) $cart->totalAmount());
    }

    /**
     * 5. Test complete Order placement, Fulfilment order split, and status flow.
     */
    public function test_complete_order_placement_and_seller_fulfillment_workflow(): void
    {
        $cat = Category::where('name', 'Headphones & Earphones')->first();
        $product = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $cat->id,
            'title' => 'Sony WH-1000XM4 Noise Cancelling',
            'slug' => 'sony-wh-1000xm4',
            'status' => ProductStatus::ACTIVE,
            'product_type' => \App\Enums\ProductType::SIMPLE,
            'tax_percent' => 18.00,
            'is_returnable' => true,
            'is_cod_allowed' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'SONY-WH-XM4',
            'name' => 'Sony WH-1000XM4',
            'mrp' => 29990.00,
            'selling_price' => 22990.00,
            'is_default' => true,
            'is_active' => true,
        ]);

        Inventory::create([
            'variant_id' => $variant->id,
            'location_id' => $this->location->id,
            'quantity_on_hand' => 10,
            'low_stock_threshold' => 2,
            'is_quick_available' => false,
        ]);

        // Place order directly
        $order = Order::create([
            'order_number' => 'AZ-TEST-ORD-8899',
            'customer_id' => $this->customer->id,
            'status' => OrderStatus::PLACED,
            'payment_status' => PaymentStatus::PAID,
            'payment_method' => PaymentMethod::UPI,
            'subtotal' => 22990.00,
            'discount' => 0.00,
            'delivery_fee' => 0.00,
            'tax' => 3507.46,
            'total' => 22990.00,
            'address_snapshot' => [
                'name' => 'Ravi Kumar',
                'phone' => '9839991773',
                'line1' => 'Plot No 5326 Street no 1 preet nagar tajpur road',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
                'pincode' => '141010',
            ],
        ]);

        $fo = \App\Models\FulfilmentOrder::create([
            'fulfilment_order_number' => 'FO-AZ-8899-01',
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => StandardFulfilmentStatus::PLACED->value,
            'subtotal' => 22990.00,
            'commission_amount' => 1379.40,
            'seller_payable' => 21610.60,
            'delivery_fee' => 0.00,
        ]);

        OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'qty' => 1,
            'price' => 22990.00,
            'tax' => 3507.46,
            'discount' => 0.00,
            'total' => 22990.00,
            'title' => $product->title,
            'sku' => $variant->sku,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'gateway' => 'razorpay',
            'gateway_payment_id' => 'pay_test_889911',
            'gateway_order_id' => 'order_test_889911',
            'amount' => 22990.00,
            'currency' => 'INR',
            'status' => PaymentStatus::PAID,
        ]);

        // Seller transitions status: PLACED -> CONFIRMED -> PACKED -> READY_TO_SHIP -> PICKED_UP -> IN_TRANSIT -> OUT_FOR_DELIVERY -> DELIVERED
        $this->actingAs($this->sellerUser);

        $response = $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'confirmed',
        ]);
        $response->assertRedirect();
        $this->assertEquals(StandardFulfilmentStatus::CONFIRMED->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'packed',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::PACKED->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'ready_to_ship',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::READY_TO_SHIP->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'picked_up',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::PICKED_UP->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'in_transit',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::IN_TRANSIT->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'out_for_delivery',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::OUT_FOR_DELIVERY->value, $fo->fresh()->status);

        $this->post(route('seller.orders.transition', $fo->id), [
            'target_status' => 'delivered',
        ]);
        $this->assertEquals(StandardFulfilmentStatus::DELIVERED->value, $fo->fresh()->status);
    }

    /**
     * 6. Test Razorpay signature verification logic.
     */
    public function test_razorpay_gateway_signature_verification(): void
    {
        $gateway = new RazorpayGateway();
        $secret = $gateway->getKeySecret();

        $orderId = 'order_test_razorpay_123';
        $paymentId = 'pay_test_razorpay_456';
        $validSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

        $this->assertTrue($gateway->verifyPaymentSignature([
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $validSignature,
        ]));

        $this->assertFalse($gateway->verifyPaymentSignature([
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => 'invalid_tampered_signature',
        ]));
    }

    /**
     * 7. Test Shiprocket logistics weight and serviceability checks.
     */
    public function test_shiprocket_serviceability_and_rate_logic(): void
    {
        $provider = app(ShiprocketLogisticsProvider::class);
        $client = $provider->getClient();

        $this->assertNotNull($client);
        $token = $client->authenticate();
        $this->assertNotEmpty($token);

        $serviceable = $client->checkServiceability('141010', '560001', 0.5, false);
        $this->assertIsArray($serviceable);
    }
}
