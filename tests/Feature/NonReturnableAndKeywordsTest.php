<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Enums\SellingChannel;
use App\Enums\StoreStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FulfilmentOrder;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\User;
use App\Services\Order\ReturnService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NonReturnableAndKeywordsTest extends TestCase
{
    use RefreshDatabase;

    protected User $sellerUser;
    protected Seller $seller;
    protected Store $store;
    protected Category $category;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->sellerUser = User::factory()->create([
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);
        $this->sellerUser->assignRole('seller_owner');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'status' => SellerStatus::APPROVED,
            'selling_channel' => SellingChannel::BOTH,
        ]);

        $this->store = Store::factory()->create([
            'seller_id' => $this->seller->id,
            'status' => StoreStatus::ACTIVE,
            'accepts_quick_commerce' => true,
            'selling_channel' => SellingChannel::BOTH,
        ]);

        StoreLocation::create([
            'store_id' => $this->store->id,
            'address' => '12 Hazratganj',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226023',
            'lat' => 26.8467,
            'lng' => 80.9462,
        ]);

        $this->category = Category::factory()->create(['is_active' => true]);
        $this->brand = Brand::factory()->create(['seller_id' => $this->seller->id]);
    }

    public function test_seller_can_create_non_returnable_product_with_keywords_and_return_is_blocked(): void
    {
        $response = $this->actingAs($this->sellerUser)->post(route('seller.products.store'), [
            'title' => 'Luxury Oud Eau De Parfum 100ml',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'product_type' => 'simple',
            'selling_channel' => SellingChannel::BOTH->value,
            'return_policy_type' => 'no_returns',
            'is_returnable' => '0',
            'return_window_days' => '7',
            'keywords' => 'oud perfume, luxury attar, mens cologne, oud perfume',
            'simple_sku' => 'OUD-100-NR',
            'simple_mrp' => 999,
            'simple_selling_price' => 799,
            'simple_stock' => 20,
            'submit_action' => 'save_draft',
        ]);

        $response->assertRedirect(route('seller.products.index'));

        $product = Product::where('title', 'Luxury Oud Eau De Parfum 100ml')->firstOrFail();
        $product->update(['status' => ProductStatus::ACTIVE]);

        $this->assertFalse($product->is_returnable);
        $this->assertEquals(0, $product->return_window_days);
        $this->assertEquals('oud perfume, luxury attar, mens cologne', $product->keywords);

        // Storefront detail page shows Non-Returnable (not 0-Day Return) and renders meta keywords
        $pdp = $this->get(route('product.show', $product->slug));
        $pdp->assertOk();
        $pdp->assertSee('Non-Returnable');
        $pdp->assertDontSee('0-Day Return');
        $pdp->assertSee('<meta name="keywords" content="oud perfume, luxury attar, mens cologne">', false);

        // Seller product list displays Non-Returnable badge
        $this->actingAs($this->sellerUser)
            ->get(route('seller.products.index'))
            ->assertOk()
            ->assertSee('Non-Returnable');

        // ReturnService blocks customer returns on non-returnable products
        $customerUser = User::factory()->create();
        $customerUser->assignRole('customer');
        $customer = Customer::factory()->create(['user_id' => $customerUser->id]);
        $variant = $product->variants()->firstOrFail();

        $order = Order::create([
            'order_number' => 'OS-NR-TEST-01',
            'customer_id' => $customer->id,
            'address_snapshot' => [
                'name' => 'Test Buyer',
                'phone' => '9876543210',
                'line1' => '12 Hazratganj',
                'city' => 'Lucknow',
                'state' => 'Uttar Pradesh',
                'pincode' => '226023',
            ],
            'subtotal' => 799,
            'discount' => 0,
            'delivery_fee' => 0,
            'tax' => 0,
            'total' => 799,
            'payment_method' => PaymentMethod::UPI,
            'payment_status' => PaymentStatus::PAID,
            'status' => OrderStatus::DELIVERED,
        ]);

        $fo = FulfilmentOrder::create([
            'fulfilment_order_number' => 'OS-NR-TEST-01-FO1',
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => 'delivered',
            'delivered_at' => now(),
            'subtotal' => 799,
            'total' => 799,
        ]);

        $orderItem = OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'title' => $product->title,
            'sku' => $variant->sku,
            'qty' => 1,
            'price' => 799,
            'total' => 799,
        ]);

        $eligibility = app(ReturnService::class)->canRequestReturn($orderItem);
        $this->assertFalse($eligibility['allowed']);
        $this->assertStringContainsString('non-returnable', strtolower((string) $eligibility['reason']));
    }

    public function test_product_keywords_match_storefront_search_and_quick_commerce_search_without_tags_column_error(): void
    {
        $location = InventoryLocation::create([
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'name' => 'Hazratganj Hub',
            'type' => 'store',
            'lat' => 26.8467,
            'lng' => 80.9462,
            'is_active' => true,
        ]);

        $this->actingAs($this->sellerUser)->post(route('seller.products.store'), [
            'title' => 'Signature Aroma Mist',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'product_type' => 'simple',
            'selling_channel' => SellingChannel::BOTH->value,
            'is_returnable' => '0',
            'keywords' => 'arabian scent, wedding gift fragrance',
            'simple_sku' => 'SIG-MIST-01',
            'simple_mrp' => 599,
            'simple_selling_price' => 499,
            'simple_stock' => 10,
            'submit_action' => 'save_draft',
        ])->assertRedirect();

        $product = Product::where('title', 'Signature Aroma Mist')->firstOrFail();
        $product->update(['status' => ProductStatus::ACTIVE]);
        $variant = $product->variants()->firstOrFail();
        Inventory::updateOrCreate(
            ['variant_id' => $variant->id, 'location_id' => $location->id],
            ['quantity_on_hand' => 10, 'quantity_reserved' => 0, 'is_quick_available' => true]
        );

        // Search page finds product via keyword
        $this->get(route('search', ['q' => 'wedding gift fragrance']))
            ->assertOk()
            ->assertSee('Signature Aroma Mist');

        // Quick Commerce search works without unknown 'tags' column error and finds product via keyword
        $this->get(route('quick.index', ['q' => 'arabian scent', 'lat' => 26.8467, 'lng' => 80.9462]))
            ->assertOk()
            ->assertSee('Signature Aroma Mist');
    }

    public function test_seller_create_and_edit_pages_display_non_returnable_and_keywords_options(): void
    {
        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'is_returnable' => false,
            'return_window_days' => 0,
            'keywords' => 'organic mist, herbal spray',
        ]);

        $this->actingAs($this->sellerUser)
            ->get(route('seller.products.create'))
            ->assertOk()
            ->assertSee('Non-Returnable')
            ->assertSee('Product Keywords / Search Tags');

        $this->actingAs($this->sellerUser)
            ->get(route('seller.products.edit', $product))
            ->assertOk()
            ->assertSee('Non-Returnable')
            ->assertSee('Product Keywords / Search Tags')
            ->assertSee('organic mist, herbal spray');
    }
}
