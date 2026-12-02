<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SellerCampaign;
use App\Models\Store;
use App\Models\User;
use App\Services\Search\DatabaseSearchService;
use App\Services\Settlement\SettlementService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeeshoAdWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $sellerUser;
    protected Seller $seller;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->sellerUser = User::factory()->create(['email' => 'ad.seller@onestall.in']);
        $this->sellerUser->assignRole('seller_owner');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);

        $category = Category::factory()->create([
            'name' => 'Smart TVs',
            'slug' => 'smart-tvs',
            'is_active' => true,
        ]);

        $brand = Brand::factory()->create([
            'name' => 'Sony Electronics',
            'slug' => 'sony-electronics',
        ]);

        $this->product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'title' => 'Sony Bravia 55 Inch 4K Google TV',
            'slug' => 'sony-bravia-55-inch-4k-google-tv',
            'status' => ProductStatus::ACTIVE,
        ]);

        ProductVariant::factory()->create([
            'product_id' => $this->product->id,
            'sku' => 'SONY-TV-55',
            'selling_price' => 54990.00,
            'mrp' => 69990.00,
            'is_default' => true,
        ]);
    }

    public function test_seller_can_launch_campaign_without_advance_payment(): void
    {
        $response = $this->actingAs($this->sellerUser)->post(route('seller.campaigns.store'), [
            'name' => 'Festive TV Ad Blitz',
            'bidding_type' => 'auto',
            'daily_budget' => 500,
            'duration_type' => 'continuous',
            'product_ids' => [$this->product->id],
        ]);

        $response->assertRedirect(route('seller.campaigns.index'));
        $this->assertDatabaseHas('seller_campaigns', [
            'seller_id' => $this->seller->id,
            'name' => 'Festive TV Ad Blitz',
            'daily_budget' => 500,
            'status' => 'active',
            'spend' => 0.00,
        ]);
    }

    public function test_search_service_boosts_and_flags_sponsored_products(): void
    {
        // Another organic product
        $organicProduct = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'title' => 'LG 55 Inch OLED TV',
            'slug' => 'lg-55-inch-oled-tv',
            'status' => ProductStatus::ACTIVE,
        ]);

        // Launch campaign for Sony TV
        $campaign = SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Sony Ad Campaign',
            'bidding_type' => 'cpc',
            'cpc_bid' => 2.00,
            'daily_budget' => 500,
            'status' => 'active',
        ]);
        $campaign->products()->attach($this->product->id);

        $searchService = app(DatabaseSearchService::class);
        $results = $searchService->searchProducts('TV');

        $this->assertTrue($results->isNotEmpty());
        $firstItem = $results->first();
        $this->assertEquals($this->product->id, $firstItem->id);
        $this->assertEquals(1, $firstItem->is_sponsored);
    }

    public function test_product_detail_view_tracks_views_clicks_and_spend(): void
    {
        $campaign = SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Sony CPC Promo',
            'bidding_type' => 'cpc',
            'cpc_bid' => 2.50,
            'daily_budget' => 100,
            'status' => 'active',
            'views_count' => 0,
            'clicks_count' => 0,
            'spend' => 0.00,
        ]);
        $campaign->products()->attach($this->product->id);

        // Regular view (organic): increments view only
        $this->get(route('product.show', $this->product->slug));
        $campaign->refresh();
        $this->assertEquals(1, $campaign->views_count);
        $this->assertEquals(0, $campaign->clicks_count);
        $this->assertEquals(0.00, (float) $campaign->spend);

        // Click from sponsored ad: increments view + click + spend
        $this->get(route('product.show', ['slug' => $this->product->slug, 'from_ad' => '1']));
        $campaign->refresh();
        $this->assertEquals(2, $campaign->views_count);
        $this->assertEquals(1, $campaign->clicks_count);
        $this->assertEquals(2.50, (float) $campaign->spend);
    }

    public function test_campaign_auto_pauses_when_daily_budget_is_reached(): void
    {
        $campaign = SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Budget Cap Test',
            'bidding_type' => 'cpc',
            'cpc_bid' => 5.00,
            'daily_budget' => 10.00, // max ₹10
            'status' => 'active',
            'spend' => 8.00,
        ]);
        $campaign->products()->attach($this->product->id);

        // Click adds ₹5 => spend becomes ₹13 >= budget (₹10) -> auto pause!
        $this->get(route('product.show', ['slug' => $this->product->slug, 'from_ad' => '1']));

        $campaign->refresh();
        $this->assertEquals('paused', $campaign->status);
        $this->assertEquals(13.00, (float) $campaign->spend);
    }

    public function test_settlement_service_auto_deducts_ad_spend_from_seller_payout(): void
    {
        // 1. Create a delivered order for seller
        $order = Order::factory()->create([
            'status' => OrderStatus::DELIVERED,
            'payment_status' => PaymentStatus::PAID,
        ]);

        $fo = \App\Models\FulfilmentOrder::create([
            'fulfilment_order_number' => 'FO-TEST-1001',
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'status' => 'delivered',
            'delivered_at' => now()->subDays(10),
            'subtotal' => 2500.00,
            'seller_payable' => 2500.00,
            'delivery_fee' => 0.00,
            'fulfilment_type' => 'standard',
        ]);

        // 2. Create an ad campaign with spend
        SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Summer Electronics Ads',
            'bidding_type' => 'auto',
            'daily_budget' => 500,
            'status' => 'active',
            'spend' => 350.00,
        ]);

        $settlementService = app(SettlementService::class);
        $settlement = $settlementService->generateForSeller(
            $this->seller,
            now(),
            now()
        );

        $this->assertNotNull($settlement);
        $this->assertEquals(-350.00, (float) $settlement->adjustments);
        $this->assertDatabaseHas('settlement_items', [
            'seller_settlement_id' => $settlement->id,
            'type' => 'ad_spend_deduction',
            'amount' => -350.00,
        ]);
    }
}
