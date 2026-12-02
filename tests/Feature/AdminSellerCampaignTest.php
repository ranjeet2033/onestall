<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Seller;
use App\Models\SellerCampaign;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSellerCampaignTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_merchant_ads_and_toggle_status(): void
    {
        $admin = User::factory()->create();
        Role::findOrCreate('super_admin');
        $admin->assignRole('super_admin');

        $sellerUser = User::factory()->create();
        $seller = Seller::factory()->create(['user_id' => $sellerUser->id]);

        $campaign = SellerCampaign::create([
            'seller_id' => $seller->id,
            'name' => 'Mega Diwali Boost Ad',
            'bidding_type' => 'cpc',
            'cpc_bid' => 2.50,
            'daily_budget' => 500.00,
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'status' => 'active',
            'views_count' => 120,
            'clicks_count' => 14,
            'orders_count' => 2,
            'spend' => 35.00,
            'revenue' => 1400.00,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.seller_campaigns.index'));
        $response->assertStatus(200);
        $response->assertSee('Mega Diwali Boost Ad');
        $response->assertSee($seller->store_name);

        // Toggle to paused
        $toggleResponse = $this->actingAs($admin)->post(route('admin.seller_campaigns.toggle', $campaign->id));
        $toggleResponse->assertRedirect();

        $this->assertEquals('paused', $campaign->fresh()->status);
    }
}
