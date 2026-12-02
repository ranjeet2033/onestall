<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\OrderReturn;
use App\Models\Seller;
use App\Models\SellerSettlement;
use App\Models\User;
use Database\Seeders\ReturnAndSettlementDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveReturnAndSettlementAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ReturnAndSettlementDemoSeeder::class);
    }
    public function test_seller_return_routes_render_and_work(): void
    {
        $sellerUser = User::whereHas('seller')->firstOrFail();
        $seller = $sellerUser->seller;

        // 1. Seller returns index
        $res = $this->actingAs($sellerUser)->get(route('seller.returns.index'));
        $res->assertOk();
        $res->assertSee('Returns &amp; Cancellations', false);

        // 2. Filter states
        foreach (['requested', 'in_transit', 'received', 'qc_passed', 'refunded'] as $st) {
            $fRes = $this->actingAs($sellerUser)->get(route('seller.returns.index', ['status' => $st]));
            $fRes->assertOk();
        }

        // 3. Export CSV
        $expRes = $this->actingAs($sellerUser)->get(route('seller.returns.export'));
        $expRes->assertOk();
        $this->assertStringContainsString('text/csv', (string)$expRes->headers->get('Content-Type'));

        // 4. Show page for each return
        $returns = OrderReturn::forSeller($seller->id)->get();
        $this->assertGreaterThan(0, $returns->count());

        foreach ($returns as $ret) {
            $showRes = $this->actingAs($sellerUser)->get(route('seller.returns.show', $ret));
            $showRes->assertOk();
            $showRes->assertSee($ret->return_number);
        }
    }

    public function test_seller_settlement_and_payment_routes_render_and_work(): void
    {
        $sellerUser = User::whereHas('seller')->firstOrFail();
        $seller = $sellerUser->seller;

        // 1. Seller payments ledger
        $payRes = $this->actingAs($sellerUser)->get(route('seller.payments.index'));
        $payRes->assertOk();

        // 2. Payments CSV
        $payCsv = $this->actingAs($sellerUser)->get(route('seller.payments.export'));
        $payCsv->assertOk();

        // 3. Seller settlements index
        $settleRes = $this->actingAs($sellerUser)->get(route('seller.settlements.index'));
        $settleRes->assertOk();

        // 4. Seller settlements export
        $settleExp = $this->actingAs($sellerUser)->get(route('seller.settlements.export'));
        $settleExp->assertOk();

        // 5. Individual settlement show and statement downloads
        $settlements = SellerSettlement::where('seller_id', $seller->id)->get();
        $this->assertGreaterThan(0, $settlements->count());

        foreach ($settlements as $s) {
            $sShow = $this->actingAs($sellerUser)->get(route('seller.settlements.show', $s));
            $sShow->assertOk();
            $sShow->assertSee($s->settlement_number);

            $pdfRes = $this->actingAs($sellerUser)->get(route('seller.settlements.pdf', $s));
            $pdfRes->assertOk();

            $csvRes = $this->actingAs($sellerUser)->get(route('seller.settlements.csv', $s));
            $csvRes->assertOk();
        }
    }

    public function test_admin_settlement_routes_render_and_work(): void
    {
        $admin = User::role('super_admin')->firstOrFail();

        // 1. Admin settlements index
        $res = $this->actingAs($admin)->get(route('admin.settlements.index'));
        $res->assertOk();
        $res->assertSee('Seller Settlements');

        // 2. Admin export summary
        $expRes = $this->actingAs($admin)->get(route('admin.settlements.export'));
        $expRes->assertOk();

        // 3. Admin show each settlement
        $settlements = SellerSettlement::all();
        $this->assertGreaterThan(0, $settlements->count());

        foreach ($settlements as $s) {
            $showRes = $this->actingAs($admin)->get(route('admin.settlements.show', $s));
            $showRes->assertOk();
            $showRes->assertSee($s->settlement_number);

            $pdfRes = $this->actingAs($admin)->get(route('admin.settlements.pdf', $s));
            $pdfRes->assertOk();

            $csvRes = $this->actingAs($admin)->get(route('admin.settlements.csv', $s));
            $csvRes->assertOk();
        }

        // 4. Admin trigger batch generation
        $genRes = $this->actingAs($admin)->post(route('admin.settlements.generate'));
        $genRes->assertRedirect(route('admin.settlements.index'));
    }
}
