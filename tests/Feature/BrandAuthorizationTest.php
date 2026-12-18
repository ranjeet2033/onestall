<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Models\Brand;
use App\Models\BrandAuthorization;
use App\Models\Category;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $sellerUser;
    protected Seller $seller;
    protected User $adminUser;
    protected Category $category;
    protected Brand $globalBrand;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->sellerUser = User::factory()->create([
            'email' => 'merchant.brand@onestall.in',
            'phone' => '+919876543299',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);
        $this->sellerUser->assignRole('seller_owner');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'business_name' => 'Apex Electronics Hub',
            'legal_name' => 'Apex Retail Pvt Ltd',
            'seller_type' => SellerType::LOCAL_STORE,
            'status' => SellerStatus::APPROVED,
            'onboarding_step' => 7,
            'pan' => 'ABCDE1234F',
            'gstin' => '29ABCDE1234F1Z5',
        ]);

        Store::factory()->create([
            'seller_id' => $this->seller->id,
            'status' => 'active',
        ]);

        $this->adminUser = User::factory()->create(['email' => 'admin.brand@onestall.in']);
        $this->adminUser->assignRole('super_admin');

        $this->category = Category::factory()->create([
            'name' => 'Smartphones & Accessories',
            'slug' => 'smartphones-accessories',
            'is_active' => true,
        ]);

        // A global marketplace brand owned by no specific seller
        $this->globalBrand = Brand::factory()->create([
            'name' => 'Sony Electronics',
            'slug' => 'sony-electronics',
            'seller_id' => null,
            'is_verified' => true,
        ]);
    }

    public function test_seller_can_access_dedicated_brand_apply_page(): void
    {
        $response = $this->actingAs($this->sellerUser)
            ->get(route('seller.brands.create'));

        $response->assertOk();
        $response->assertSee('Apply for Brand Approval');
        $response->assertSee('Acceptable Documents');
        $response->assertSee($this->globalBrand->name);
    }

    public function test_seller_cannot_sell_under_unauthorized_brand(): void
    {
        $payload = [
            'title' => 'Sony WH-1000XM5 Noise Canceling Headphones',
            'category_id' => $this->category->id,
            'brand_id' => $this->globalBrand->id, // Seller is NOT authorized for Sony!
            'product_type' => 'simple',
            'tax_percent' => 18.00,
            'return_window_days' => 7,
            'is_returnable' => '1',
            'submit_action' => 'save_draft',
            'simple_sku' => 'SONY-XM5-BLK',
            'simple_mrp' => 29990.00,
            'simple_selling_price' => 26990.00,
        ];

        $response = $this->actingAs($this->sellerUser)
            ->post(route('seller.products.store'), $payload);

        // Must fail brand_id validation!
        $response->assertSessionHasErrors(['brand_id']);
    }

    public function test_seller_can_create_product_without_brand_when_brand_is_optional(): void
    {
        $payload = [
            'title' => 'Generic High Speed USB-C Fast Charging Cable',
            'category_id' => $this->category->id,
            'brand_id' => null, // Brand is optional for generic / unbranded products
            'product_type' => 'simple',
            'tax_percent' => null, // GST is also optional (defaults to 0%)
            'return_window_days' => 7,
            'is_returnable' => '1',
            'submit_action' => 'save_draft',
            'simple_sku' => 'GEN-CBL-001',
            'simple_mrp' => 499.00,
            'simple_selling_price' => 299.00,
        ];

        $response = $this->actingAs($this->sellerUser)
            ->post(route('seller.products.store'), $payload);

        $response->assertRedirect(route('seller.products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'seller_id' => $this->seller->id,
            'title' => 'Generic High Speed USB-C Fast Charging Cable',
            'brand_id' => null,
            'tax_percent' => 0.00,
        ]);
    }

    public function test_seller_can_submit_brand_authorization_and_admin_approves(): void
    {
        Storage::fake('public');

        // 1. Seller submits authorization application with proof document
        $doc = UploadedFile::fake()->create('sony_authorized_distributor_invoice.pdf', 500, 'application/pdf');

        $applyResponse = $this->actingAs($this->sellerUser)
            ->post(route('seller.brands.store'), [
                'request_type' => 'existing_brand',
                'brand_id' => $this->globalBrand->id,
                'document_type' => BrandAuthorization::DOC_INVOICE,
                'document' => $doc,
                'seller_notes' => 'Authorized distributor invoice attached for Q4.',
            ]);

        $applyResponse->assertRedirect(route('seller.brands.index'));
        $applyResponse->assertSessionHas('success');

        $auth = BrandAuthorization::where('seller_id', $this->seller->id)
            ->where('brand_id', $this->globalBrand->id)
            ->first();

        $this->assertNotNull($auth);
        $this->assertEquals(BrandAuthorization::STATUS_PENDING, $auth->status);

        // 2. Admin reviews and approves the request
        $approveResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.catalogue.brand_requests.approve', $auth), [
                'admin_notes' => 'Tax invoice verified with distributor registry.',
            ]);

        $approveResponse->assertSessionHas('success');
        $this->assertEquals(BrandAuthorization::STATUS_APPROVED, $auth->fresh()->status);

        // 3. Now seller can successfully list under Sony!
        $payload = [
            'title' => 'Sony WH-1000XM5 Noise Canceling Headphones',
            'category_id' => $this->category->id,
            'brand_id' => $this->globalBrand->id, // Now authorized!
            'product_type' => 'simple',
            'tax_percent' => 18.00,
            'return_window_days' => 7,
            'is_returnable' => '1',
            'submit_action' => 'save_draft',
            'simple_sku' => 'SONY-XM5-BLK',
            'simple_mrp' => 29990.00,
            'simple_selling_price' => 26990.00,
        ];

        $createResponse = $this->actingAs($this->sellerUser)
            ->post(route('seller.products.store'), $payload);

        $createResponse->assertRedirect(route('seller.products.index'));
        $this->assertDatabaseHas('products', [
            'seller_id' => $this->seller->id,
            'brand_id' => $this->globalBrand->id,
            'title' => 'Sony WH-1000XM5 Noise Canceling Headphones',
        ]);
    }

    public function test_admin_can_reject_brand_request_with_reason(): void
    {
        Storage::fake('public');

        $doc = UploadedFile::fake()->create('expired_noc.pdf', 300, 'application/pdf');

        $this->actingAs($this->sellerUser)
            ->post(route('seller.brands.store'), [
                'request_type' => 'existing_brand',
                'brand_id' => $this->globalBrand->id,
                'document_type' => BrandAuthorization::DOC_AUTHORIZATION,
                'document' => $doc,
            ]);

        $auth = BrandAuthorization::where('seller_id', $this->seller->id)->first();

        $rejectResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.catalogue.brand_requests.reject', $auth), [
                'admin_notes' => 'Submitted NOC is expired. Please submit a valid authorization letter.',
            ]);

        $rejectResponse->assertSessionHas('success');
        $this->assertEquals(BrandAuthorization::STATUS_REJECTED, $auth->fresh()->status);
        $this->assertEquals('Submitted NOC is expired. Please submit a valid authorization letter.', $auth->fresh()->admin_notes);
    }
}
