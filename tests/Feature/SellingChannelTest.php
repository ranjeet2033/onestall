<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Enums\SellingChannel;
use App\Enums\StoreStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\User;
use App\Services\Fulfilment\FulfilmentPipeline;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellingChannelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_seller_can_register_with_both_ecommerce_and_quick_commerce_channel(): void
    {
        $response = $this->post(route('seller.register'), [
            'business_name' => 'Dual Channel Electronics',
            'owner_name' => 'Rohan Gupta',
            'seller_type' => SellerType::LOCAL_STORE->value,
            'selling_channel' => SellingChannel::BOTH->value,
            'category_focus' => 'Electronics',
            'email' => 'dual@onestall.test',
            'phone' => '9876500112',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect(route('seller.onboarding'));

        $user = User::where('email', 'dual@onestall.test')->firstOrFail();
        $seller = $user->seller;
        $store = $seller->stores()->firstOrFail();

        $this->assertEquals(SellingChannel::BOTH, $seller->selling_channel);
        $this->assertEquals(SellingChannel::BOTH, $store->selling_channel);
        $this->assertTrue($store->accepts_quick_commerce);
        $this->assertTrue($store->allowsEcommerce());
        $this->assertTrue($store->allowsQuickCommerce());
    }

    public function test_seller_can_update_store_selling_channel_between_ecommerce_quick_and_both(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'phone_verified_at' => now()]);
        $user->assignRole('seller_owner');
        $seller = Seller::factory()->create([
            'user_id' => $user->id,
            'status' => SellerStatus::APPROVED,
            'selling_channel' => SellingChannel::BOTH,
        ]);
        $store = Store::factory()->create([
            'seller_id' => $seller->id,
            'slug' => 'channel-test-store',
            'status' => StoreStatus::ACTIVE,
            'selling_channel' => SellingChannel::BOTH,
            'accepts_quick_commerce' => true,
        ]);

        $payload = [
            'name' => 'Channel Test Store',
            'slug' => 'channel-test-store',
            'address' => '12 MG Road',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226023',
            'lat' => 26.8467,
            'lng' => 80.9462,
            'is_active' => '1',
        ];

        // 1. Set E-Commerce Only
        $this->actingAs($user)->put(route('seller.store.update'), array_merge($payload, [
            'selling_channel' => SellingChannel::ECOMMERCE->value,
        ]))->assertRedirect();

        $store->refresh();
        $this->assertEquals(SellingChannel::ECOMMERCE, $store->selling_channel);
        $this->assertFalse($store->accepts_quick_commerce);
        $this->assertTrue($store->allowsEcommerce());
        $this->assertFalse($store->allowsQuickCommerce());

        // 2. Set Quick Commerce Only
        $this->actingAs($user)->put(route('seller.store.update'), array_merge($payload, [
            'selling_channel' => SellingChannel::QUICK_COMMERCE->value,
        ]))->assertRedirect();

        $store->refresh();
        $this->assertEquals(SellingChannel::QUICK_COMMERCE, $store->selling_channel);
        $this->assertTrue($store->accepts_quick_commerce);
        $this->assertFalse($store->allowsEcommerce());
        $this->assertTrue($store->allowsQuickCommerce());

        // 3. Set Both
        $this->actingAs($user)->put(route('seller.store.update'), array_merge($payload, [
            'selling_channel' => SellingChannel::BOTH->value,
        ]))->assertRedirect();

        $store->refresh();
        $this->assertEquals(SellingChannel::BOTH, $store->selling_channel);
        $this->assertTrue($store->accepts_quick_commerce);
        $this->assertTrue($store->allowsEcommerce());
        $this->assertTrue($store->allowsQuickCommerce());
    }

    public function test_product_selling_channel_filters_and_enforces_fulfilment_and_pincode(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'phone_verified_at' => now()]);
        $user->assignRole('seller_owner');
        $seller = Seller::factory()->create([
            'user_id' => $user->id,
            'status' => SellerStatus::APPROVED,
            'selling_channel' => SellingChannel::BOTH,
        ]);
        $store = Store::factory()->create([
            'seller_id' => $seller->id,
            'status' => StoreStatus::ACTIVE,
            'selling_channel' => SellingChannel::BOTH,
            'accepts_quick_commerce' => true,
        ]);
        StoreLocation::create([
            'store_id' => $store->id,
            'address' => '10 Park Street',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226023',
            'lat' => 26.8467,
            'lng' => 80.9462,
        ]);
        $location = InventoryLocation::create([
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'name' => 'Main Outlet',
            'type' => 'store',
            'lat' => 26.8467,
            'lng' => 80.9462,
            'is_active' => true,
        ]);

        $category = Category::factory()->create(['is_active' => true]);
        $brand = Brand::factory()->create(['seller_id' => $seller->id]);

        // Create Quick-Only product via controller
        $this->actingAs($user)->post(route('seller.products.store'), [
            'title' => 'Express Milk Pack',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'product_type' => 'simple',
            'selling_channel' => SellingChannel::QUICK_COMMERCE->value,
            'simple_sku' => 'QUICK-ONLY-01',
            'simple_mrp' => 100,
            'simple_selling_price' => 90,
            'simple_stock' => 25,
            'submit_action' => 'save_draft',
        ])->assertRedirect(route('seller.products.index'));

        // Create Both-Channel product via controller
        $this->actingAs($user)->post(route('seller.products.store'), [
            'title' => 'Dual Channel Headphones',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'product_type' => 'simple',
            'selling_channel' => SellingChannel::BOTH->value,
            'simple_sku' => 'BOTH-CH-01',
            'simple_mrp' => 1999,
            'simple_selling_price' => 1499,
            'simple_stock' => 15,
            'submit_action' => 'save_draft',
        ])->assertRedirect(route('seller.products.index'));

        $quickProduct = Product::where('title', 'Express Milk Pack')->firstOrFail();
        $bothProduct = Product::where('title', 'Dual Channel Headphones')->firstOrFail();

        $quickProduct->update(['status' => ProductStatus::ACTIVE]);
        $bothProduct->update(['status' => ProductStatus::ACTIVE]);

        // Ensure inventory exists at store location for both products
        foreach ([$quickProduct, $bothProduct] as $p) {
            $variant = $p->variants()->firstOrFail();
            Inventory::updateOrCreate(
                ['variant_id' => $variant->id, 'location_id' => $location->id],
                ['quantity_on_hand' => 20, 'quantity_reserved' => 0, 'is_quick_available' => true]
            );
        }

        $this->assertEquals(SellingChannel::QUICK_COMMERCE, $quickProduct->selling_channel);
        $this->assertTrue($quickProduct->is_quick_capable);
        $this->assertFalse($quickProduct->allowsEcommerce());
        $this->assertTrue($quickProduct->allowsQuickCommerce());

        $this->assertEquals(SellingChannel::BOTH, $bothProduct->selling_channel);
        $this->assertTrue($bothProduct->is_quick_capable);
        $this->assertTrue($bothProduct->allowsEcommerce());
        $this->assertTrue($bothProduct->allowsQuickCommerce());

        // Scopes
        $this->assertFalse(Product::ecommerceEligible()->where('id', $quickProduct->id)->exists());
        $this->assertTrue(Product::quickCapable()->where('id', $quickProduct->id)->exists());
        $this->assertTrue(Product::ecommerceEligible()->where('id', $bothProduct->id)->exists());
        $this->assertTrue(Product::quickCapable()->where('id', $bothProduct->id)->exists());

        // Pincode check: Quick-Only product at local pincode -> deliverable express; distant pincode -> unavailable
        $this->postJson(route('storefront.pincode.check'), [
            'product_id' => $quickProduct->id,
            'pincode' => '226023',
        ])->assertOk()->assertJson([
            'is_deliverable' => true,
            'is_quick_commerce' => true,
        ]);

        $this->postJson(route('storefront.pincode.check'), [
            'product_id' => $quickProduct->id,
            'pincode' => '110059',
        ])->assertOk()->assertJson([
            'is_deliverable' => false,
        ]);

        // Pincode check: Both-Channel product at distant pincode -> deliverable via Standard E-Commerce
        $this->postJson(route('storefront.pincode.check'), [
            'product_id' => $bothProduct->id,
            'pincode' => '110059',
        ])->assertOk()->assertJson([
            'is_deliverable' => true,
            'is_quick_commerce' => false,
        ]);

        // FulfilmentPipeline: Quick-only product cannot be fulfilled remotely in Mumbai, whereas Both-Channel product can
        $pipeline = app(FulfilmentPipeline::class);
        $remotePlan = $pipeline->plan([
            ['variant_id' => $quickProduct->variants()->first()->id, 'quantity' => 1],
            ['variant_id' => $bothProduct->variants()->first()->id, 'quantity' => 1],
        ], ['lat' => 19.0760, 'lng' => 72.8777, 'pincode' => '400001']);

        $this->assertCount(1, $remotePlan->unfulfillableItems);
        $this->assertEquals($quickProduct->variants()->first()->id, $remotePlan->unfulfillableItems[0]['variant_id']);
        $this->assertCount(1, $remotePlan->groups);
    }

    public function test_seller_create_and_edit_pages_display_selling_channel_options(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'phone_verified_at' => now()]);
        $user->assignRole('seller_owner');
        $seller = Seller::factory()->create([
            'user_id' => $user->id,
            'status' => SellerStatus::APPROVED,
            'selling_channel' => SellingChannel::BOTH,
        ]);
        Store::factory()->create([
            'seller_id' => $seller->id,
            'status' => StoreStatus::ACTIVE,
            'selling_channel' => SellingChannel::BOTH,
        ]);

        $this->actingAs($user)
            ->get(route('seller.products.create'))
            ->assertOk()
            ->assertSee('Selling Channel')
            ->assertSee('E-Commerce Only')
            ->assertSee('Quick Commerce Only')
            ->assertSee('Both (E-Commerce');

        $this->actingAs($user)
            ->get(route('seller.store.edit'))
            ->assertOk()
            ->assertSee('Selling Channel')
            ->assertSee('E-Commerce Only')
            ->assertSee('Quick Commerce Only');
    }
}
