<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImagePreviewAndUploadAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $sellerUser;
    protected Seller $seller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->adminUser = User::factory()->create(['name' => 'Admin Visual Director']);
        $this->adminUser->assignRole('super_admin');

        $this->sellerUser = User::factory()->create(['name' => 'Seller Media Manager']);
        $this->sellerUser->assignRole('seller_owner');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'status' => \App\Enums\SellerStatus::APPROVED,
        ]);
    }

    public function test_image_url_helper_normalizes_all_path_formats_cleanly(): void
    {
        // 1. Bare relative storage path
        $url1 = image_url('products/sample.jpg');
        $this->assertStringContainsString('/storage/products/sample.jpg', $url1);
        $this->assertStringNotContainsString('/storage/storage/', $url1);

        // 2. Path already starting with storage/
        $url2 = image_url('storage/products/sample.jpg');
        $this->assertStringContainsString('/storage/products/sample.jpg', $url2);
        $this->assertStringNotContainsString('/storage/storage/', $url2);

        // 3. Absolute URL with localhost/127.0.0.1
        $url3 = image_url('http://localhost:8000/storage/brands/apple.png');
        $this->assertStringContainsString('/storage/brands/apple.png', $url3);

        // 4. Data URI
        $dataUri = 'data:image/svg+xml;utf8,<svg></svg>';
        $this->assertEquals($dataUri, image_url($dataUri));

        // 5. Public images asset path
        $url5 = image_url('images/placeholder-banner.svg');
        $this->assertStringContainsString('/images/placeholder-banner.svg', $url5);
        $this->assertStringNotContainsString('/storage/images/', $url5);
    }

    public function test_brand_logo_upload_and_logo_url_attribute(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('sony_logo.png', 400, 400);

        $response = $this->actingAs($this->adminUser)->post('/admin/catalogue/brands', [
            'name' => 'Sony Electronics',
            'slug' => 'sony-electronics',
            'logo_file' => $file,
            'is_verified' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $brand = Brand::where('slug', 'sony-electronics')->firstOrFail();

        $this->assertNotNull($brand->logo);
        $this->assertNotNull($brand->logo_url);
        $this->assertStringContainsString('/storage/' . $brand->logo, $brand->logo_url);
        $this->assertStringNotContainsString('/storage/storage/', $brand->logo_url);
        Storage::disk('public')->assertExists($brand->logo);
    }

    public function test_category_image_upload_and_image_url_attribute(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('tablets.png', 500, 500);

        $response = $this->actingAs($this->adminUser)->post('/admin/catalogue/categories', [
            'name' => 'Smart Tablets',
            'slug' => 'smart-tablets',
            'image_file' => $file,
            'is_active' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $category = Category::where('slug', 'smart-tablets')->firstOrFail();

        $this->assertNotNull($category->image);
        $this->assertNotNull($category->image_url);
        $this->assertStringContainsString('/storage/' . $category->image, $category->image_url);
        $this->assertStringNotContainsString('/storage/storage/', $category->image_url);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_banner_image_upload_and_image_url_attribute(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('mega_sale.jpg', 1920, 600);

        $response = $this->actingAs($this->adminUser)->post('/admin/banners', [
            'title' => 'Mega Summer Sale',
            'position' => 'home_hero',
            'image_file' => $file,
            'link' => '/sale',
            'sort' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $banner = Banner::where('title', 'Mega Summer Sale')->firstOrFail();

        $this->assertNotNull($banner->image);
        $this->assertNotNull($banner->image_url);
        $this->assertStringContainsString('/storage/' . $banner->image, $banner->image_url);
        Storage::disk('public')->assertExists($banner->image);
    }

    public function test_product_primary_image_and_variant_image_url(): void
    {
        Storage::fake('public');

        $category = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio-test']);

        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'title' => 'Wireless ANC Headphones',
            'slug' => 'wireless-anc-headphones',
        ]);

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'selling_price' => 2999,
        ]);

        ProductMedia::create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'path' => 'products/sample_anc.jpg',
            'sort_order' => 1,
        ]);

        $product->refresh();
        $variant->refresh();

        $this->assertStringContainsString('/storage/products/sample_anc.jpg', $product->primary_image_url);
        $this->assertStringContainsString('/storage/products/sample_anc.jpg', $variant->image_url);
        $this->assertStringNotContainsString('/storage/storage/', $product->primary_image_url);
    }

    public function test_order_item_image_url_resolves_reliably(): void
    {
        $category = Category::factory()->create(['name' => 'Cameras', 'slug' => 'cameras-test']);

        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
            'title' => '4K Action Camera',
            'slug' => '4k-action-camera',
        ]);

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);

        ProductMedia::create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'path' => 'products/action_cam.jpg',
            'sort_order' => 1,
        ]);

        $customer = Customer::factory()->create();
        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'payment_status' => PaymentStatus::PAID,
            'status' => OrderStatus::PROCESSING,
        ]);

        $store = Store::factory()->create(['seller_id' => $this->seller->id]);
        $fo = FulfilmentOrder::factory()->create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'store_id' => $store->id,
        ]);

        $orderItem = OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'title' => '4K Action Camera',
            'sku' => 'CAM-4K-001',
            'qty' => 1,
            'price' => 4999,
            'tax' => 0,
            'discount' => 0,
            'total' => 4999,
        ]);

        $this->assertNotNull($orderItem->image_url);
        $this->assertStringContainsString('/storage/products/action_cam.jpg', $orderItem->image_url);
    }
}
