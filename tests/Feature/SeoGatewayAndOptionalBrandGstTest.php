<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoGatewayAndOptionalBrandGstTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $sellerUser;
    protected Seller $seller;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');

        $this->sellerUser = User::factory()->create();
        $this->sellerUser->assignRole('seller_owner');
        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);

        $this->category = Category::factory()->create(['is_active' => true]);
    }

    public function test_cms_page_meta_title_and_description_render_on_storefront(): void
    {
        $this->actingAs($this->admin)->post(route('admin.cms.store'), [
            'title' => 'Warranty Policy',
            'slug' => 'warranty-policy',
            'content' => '<p>Standard 1-year brand warranty applies.</p>',
            'meta_title' => 'Official Warranty Policy | OneStall',
            'meta_description' => 'Read the official manufacturer warranty terms for OneStall products.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.cms.index'));

        $page = CmsPage::where('slug', 'warranty-policy')->firstOrFail();

        $this->get(route('pages.show', $page->slug))
            ->assertStatus(200)
            ->assertSee('<title>Official Warranty Policy | OneStall</title>', false)
            ->assertSee('content="Read the official manufacturer warranty terms for OneStall products."', false);
    }

    public function test_seller_and_admin_can_manage_product_seo_with_optional_brand_and_gst(): void
    {
        // Seller creates product without brand_id and without tax_percent, with SEO metadata
        $this->actingAs($this->sellerUser)->post(route('seller.products.store'), [
            'title' => 'Universal USB-C Braided Cable',
            'category_id' => $this->category->id,
            'brand_id' => null,
            'product_type' => 'simple',
            'tax_percent' => null,
            'return_window_days' => 7,
            'is_returnable' => '1',
            'submit_action' => 'save_draft',
            'simple_sku' => 'GEN-USBC-777',
            'simple_mrp' => 599,
            'simple_selling_price' => 299,
            'meta_title' => 'USB-C Braided Fast Cable | Best Price',
            'meta_description' => 'Durable universal USB-C cable with fast charging support.',
        ])->assertRedirect(route('seller.products.index'));

        $product = Product::where('seller_id', $this->seller->id)->firstOrFail();
        $this->assertNull($product->brand_id);
        $this->assertEquals(0.0, (float) $product->tax_percent);
        $this->assertEquals('USB-C Braided Fast Cable | Best Price', $product->meta_title);
        $this->assertEquals('Durable universal USB-C cable with fast charging support.', $product->meta_description);

        // Admin edits SEO metadata on moderation edit screen and approves
        $this->actingAs($this->admin)->put(route('admin.catalogue.moderation.update', $product), [
            'title' => $product->title,
            'category_id' => $this->category->id,
            'brand_id' => null,
            'tax_percent' => 0,
            'meta_title' => 'Admin Updated SEO Cable Title',
            'meta_description' => 'Admin updated SEO meta description for product detail.',
        ])->assertRedirect(route('admin.catalogue.moderation.show', $product));

        $product->update(['status' => ProductStatus::ACTIVE]);

        $this->get(route('product.show', $product->slug))
            ->assertStatus(200)
            ->assertSee('<title>Admin Updated SEO Cable Title</title>', false)
            ->assertSee('content="Admin updated SEO meta description for product detail."', false);
    }

    public function test_seller_onboarding_step3_allows_optional_gst_without_exemption_flag(): void
    {
        $pendingUser = User::factory()->create();
        $pendingUser->assignRole('seller_owner');
        $pendingSeller = Seller::factory()->create([
            'user_id' => $pendingUser->id,
            'status' => SellerStatus::PENDING,
        ]);

        $this->actingAs($pendingUser)->post(route('seller.onboarding.step3'), [
            'pan' => 'ABCDE1234F',
            'gstin' => '',
            'save_and_continue' => 1,
        ])->assertRedirect(route('seller.onboarding', ['step' => 4]))
            ->assertSessionHasNoErrors();

        $this->assertNull($pendingSeller->fresh()->gstin);
    }

    public function test_admin_can_connect_and_test_payment_gateways(): void
    {
        $this->actingAs($this->admin)->get(route('admin.settings.index', ['tab' => 'payment']))
            ->assertStatus(200)
            ->assertSee('Payment Gateway Connect')
            ->assertSee('Cashfree Payment Gateway')
            ->assertSee('Razorpay Payment Gateway');

        // Save Cashfree & Razorpay gateway keys
        $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'tab' => 'payment',
            'settings' => [
                'payment_gateway_default' => 'razorpay',
                'razorpay_enabled' => '1',
                'razorpay_key_id' => 'rzp_test_sample',
                'razorpay_key_secret' => 'rzp_secret_sample',
                'razorpay_webhook_secret' => 'whsec_test_123',
                'cashfree_enabled' => '1',
                'cashfree_environment' => 'sandbox',
                'cashfree_app_id' => 'cf_test_app',
                'cashfree_secret_key' => 'cf_test_sec',
                'cod_allowed' => '1',
                'cod_max_limit_amount' => '3000',
            ],
        ])->assertRedirect(route('admin.settings.index', ['tab' => 'payment']));

        $this->assertEquals('razorpay', Setting::get('payment_gateway_default'));
        $this->assertEquals('whsec_test_123', Setting::get('razorpay_webhook_secret'));

        // Test sandbox gateway ping endpoint for both gateways
        $this->actingAs($this->admin)->postJson(route('admin.settings.test_gateway'), [
            'gateway' => 'razorpay',
            'razorpay_key_id' => 'rzp_test_sample',
            'razorpay_key_secret' => 'rzp_secret_sample',
        ])->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->actingAs($this->admin)->postJson(route('admin.settings.test_gateway'), [
            'gateway' => 'cashfree',
            'cashfree_app_id' => 'cf_test_app',
            'cashfree_secret_key' => 'cf_test_sec',
        ])->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}
