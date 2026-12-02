<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SellerStatus;
use App\Models\Product;
use App\Models\Seller;
use App\Models\SellerCampaign;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerCampaignTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Seller $seller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->user = User::factory()->create([
            'email' => 'meesho.seller@onestall.in',
        ]);
        $this->user->assignRole('seller_owner');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->user->id,
            'status' => SellerStatus::APPROVED,
        ]);
    }

    public function test_seller_can_access_campaigns_console(): void
    {
        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'status' => 'active',
        ]);
        \App\Models\ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'TEST-SKU-CAMP-1',
            'selling_price' => 299.00,
        ]);

        $response = $this->actingAs($this->user)->get(route('seller.campaigns.index'));

        $response->assertStatus(200);
        $response->assertSee('Advertisements');
        $response->assertSee('ROAS');
        $response->assertSee('Ad Spend');
        $response->assertSee('TEST-SKU-CAMP-1');
    }

    public function test_seller_can_create_new_campaign_with_catalogs(): void
    {
        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'status' => 'active',
        ]);

        $payload = [
            'name' => 'Mega Diwali Boost',
            'bidding_type' => 'auto',
            'daily_budget' => 500,
            'duration_type' => 'continuous',
            'product_ids' => [$product->id],
        ];

        $response = $this->actingAs($this->user)
            ->post(route('seller.campaigns.store'), $payload);

        $response->assertRedirect(route('seller.campaigns.index'));
        $this->assertDatabaseHas('seller_campaigns', [
            'seller_id' => $this->seller->id,
            'name' => 'Mega Diwali Boost',
            'daily_budget' => 500,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('seller_campaign_products', [
            'product_id' => $product->id,
        ]);
    }

    public function test_seller_can_toggle_campaign_status(): void
    {
        $campaign = SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Active Promo',
            'bidding_type' => 'auto',
            'daily_budget' => 300,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('seller.campaigns.toggle', $campaign));

        $response->assertSessionHas('success');
        $this->assertEquals('paused', $campaign->fresh()->status);

        // Toggle back to active
        $this->actingAs($this->user)->post(route('seller.campaigns.toggle', $campaign));
        $this->assertEquals('active', $campaign->fresh()->status);
    }

    public function test_seller_can_delete_campaign(): void
    {
        $campaign = SellerCampaign::create([
            'seller_id' => $this->seller->id,
            'name' => 'Promo To Delete',
            'bidding_type' => 'auto',
            'daily_budget' => 200,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('seller.campaigns.destroy', $campaign));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('seller_campaigns', [
            'id' => $campaign->id,
        ]);
    }
}
