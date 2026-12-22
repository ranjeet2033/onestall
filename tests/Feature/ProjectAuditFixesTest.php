<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\InventoryLocationType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReturnStatus;
use App\Enums\SellerStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StoreStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\FulfilmentOrder;
use App\Models\InventoryLocation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Shipment;
use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\Cargo\CargoClient;
use App\Services\Cargo\OneStallCargoProvider;
use App\Services\Cargo\ShiprocketClient;
use App\Services\Cargo\ShiprocketLogisticsProvider;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProjectAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_api_store_reads_and_updates_store_location(): void
    {
        $user = User::factory()->create();
        $seller = Seller::factory()->create([
            'user_id' => $user->id,
            'status' => SellerStatus::APPROVED,
        ]);
        $store = Store::create([
            'seller_id' => $seller->id,
            'name' => 'Gomti Electronics Hub',
            'slug' => 'gomti-electronics-hub',
            'phone' => '9876543210',
            'status' => StoreStatus::ACTIVE,
        ]);
        StoreLocation::create([
            'store_id' => $store->id,
            'address' => 'Shop 12, Gomti Nagar',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226010',
            'lat' => 26.8500,
            'lng' => 81.0000,
        ]);

        Sanctum::actingAs($user, ['seller']);

        $showRes = $this->getJson(route('api.vendor.store'));
        $showRes->assertOk()
            ->assertJsonPath('data.address', 'Shop 12, Gomti Nagar')
            ->assertJsonPath('data.city', 'Lucknow')
            ->assertJsonPath('data.state', 'Uttar Pradesh')
            ->assertJsonPath('data.pincode', '226010');

        $updateRes = $this->putJson(route('api.vendor.store.update'), [
            'name' => 'Gomti Electronics Pro',
            'description' => 'Authorized electronics distributor',
            'phone' => '9876543211',
            'address' => 'Plot 99, Hazratganj',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226001',
        ]);
        $updateRes->assertOk();

        $this->assertDatabaseHas('stores', [
            'id' => $store->id,
            'name' => 'Gomti Electronics Pro',
            'phone' => '9876543211',
        ]);
        $this->assertDatabaseHas('store_locations', [
            'store_id' => $store->id,
            'address' => 'Plot 99, Hazratganj',
            'pincode' => '226001',
        ]);
    }

    public function test_cargo_and_shiprocket_providers_read_store_location_coordinates(): void
    {
        $customerUser = User::factory()->create();
        $customer = Customer::create(['user_id' => $customerUser->id, 'loyalty_points' => 0]);
        $address = CustomerAddress::create([
            'user_id' => $customerUser->id,
            'customer_id' => $customer->id,
            'label' => 'Home',
            'name' => 'Asha Verma',
            'phone' => '9988776655',
            'line1' => 'House 14, Aliganj',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226024',
            'is_default' => true,
        ]);

        $sellerUser = User::factory()->create();
        $seller = Seller::factory()->create([
            'user_id' => $sellerUser->id,
            'status' => SellerStatus::APPROVED,
        ]);
        $store = Store::create([
            'seller_id' => $seller->id,
            'name' => 'Avadh Tech Depot',
            'slug' => 'avadh-tech-depot',
            'phone' => '9123456780',
            'status' => StoreStatus::ACTIVE,
        ]);
        StoreLocation::create([
            'store_id' => $store->id,
            'address' => '42 MG Marg Warehouse',
            'city' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pincode' => '226001',
            'lat' => 26.8467,
            'lng' => 80.9462,
        ]);
        $invLoc = InventoryLocation::create([
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'name' => 'Main Bay',
            'code' => 'AVD-01',
            'type' => InventoryLocationType::WAREHOUSE,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Audio', 'slug' => 'audio', 'is_active' => true]);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Wireless Soundbar',
            'slug' => 'wireless-soundbar',
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'AVD-SND-1',
            'name' => 'Black',
            'selling_price' => 3999.00,
            'mrp' => 4999.00,
            'weight_grams' => 1200,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-LOC-001',
            'customer_id' => $customer->id,
            'customer_address_id' => $address->id,
            'address_snapshot' => [
                'name' => $address->name,
                'phone' => $address->phone,
                'line1' => $address->line1,
                'city' => $address->city,
                'state' => $address->state,
                'pincode' => $address->pincode,
            ],
            'subtotal' => 3999.00,
            'tax' => 0.00,
            'delivery_fee' => 0.00,
            'discount' => 0.00,
            'total' => 3999.00,
            'status' => OrderStatus::PROCESSING,
            'payment_status' => PaymentStatus::PAID,
            'payment_method' => PaymentMethod::UPI,
        ]);

        $fo = FulfilmentOrder::create([
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'inventory_location_id' => $invLoc->id,
            'fulfilment_order_number' => 'FO-LOC-001',
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => 'packed',
            'subtotal' => 3999.00,
            'delivery_fee' => 0.00,
            'commission_amount' => 399.90,
            'total' => 3999.00,
        ]);

        $item = OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'title' => $product->title,
            'variant_name' => $variant->name,
            'sku' => $variant->sku,
            'price' => 3999.00,
            'qty' => 1,
            'tax' => 0.00,
            'discount' => 0.00,
            'total' => 3999.00,
        ]);

        $shipment = Shipment::create([
            'fulfilment_order_id' => $fo->id,
            'shipment_number' => 'SHP-LOC-001',
            'provider' => 'onestall_cargo',
            'awb' => 'AWB-LOC-001',
            'courier' => 'OneStall Express',
            'weight' => 1.2,
            'status' => ShipmentStatus::MANIFEST_CREATED,
        ]);

        $cargoClientMock = \Mockery::mock(CargoClient::class);
        $cargoClientMock->shouldReceive('requestPickup')
            ->once()
            ->withArgs(function (array $payload): bool {
                return $payload['pickup_pincode'] === '226001'
                    && $payload['pickup_address'] === '42 MG Marg Warehouse';
            })
            ->andReturn(['success' => true, 'pickup_token' => 'PCK-TEST']);

        $cargoProvider = new OneStallCargoProvider($cargoClientMock);
        $pickupRes = $cargoProvider->requestPickup($shipment);
        $this->assertTrue($pickupRes['success']);

        $orderReturn = OrderReturn::create([
            'return_number' => 'RET-LOC-001',
            'type' => 'return',
            'order_item_id' => $item->id,
            'reason' => 'Defective audio output',
            'status' => ReturnStatus::APPROVED,
            'refund_amount' => 3999.00,
        ]);

        $shiprocketMock = \Mockery::mock(ShiprocketClient::class);
        $shiprocketMock->shouldReceive('createReturnOrder')
            ->once()
            ->withArgs(function (array $payload): bool {
                return $payload['delivery_address'] === '42 MG Marg Warehouse'
                    && $payload['delivery_city'] === 'Lucknow'
                    && $payload['delivery_state'] === 'Uttar Pradesh'
                    && $payload['delivery_pincode'] === '226001';
            })
            ->andReturn(['success' => true, 'awb_code' => 'SR-RET-OK']);

        $shiprocketProvider = new ShiprocketLogisticsProvider($shiprocketMock);
        $revRes = $shiprocketProvider->createReversePickup($orderReturn);
        $this->assertTrue($revRes['success']);
    }

    public function test_seller_views_do_not_double_escape_html_entities_in_component_props(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $sellerUser = User::factory()->create([
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);
        $sellerUser->assignRole('seller_owner');

        $seller = Seller::factory()->create([
            'user_id' => $sellerUser->id,
            'status' => SellerStatus::APPROVED,
            'onboarding_step' => 7,
        ]);
        Store::create([
            'seller_id' => $seller->id,
            'name' => 'Seller Clean View Hub',
            'slug' => 'seller-clean-view-hub',
            'status' => StoreStatus::ACTIVE,
        ]);

        $ticket = SupportTicket::factory()->create([
            'ticket_number' => 'TCK-CLEAN-01',
            'user_id' => $sellerUser->id,
            'seller_id' => $seller->id,
            'subject' => 'Settlement query',
            'category' => 'payouts',
            'priority' => TicketPriority::MEDIUM,
            'status' => TicketStatus::OPEN,
        ]);

        $dashboardRes = $this->actingAs($sellerUser)->get(route('seller.dashboard'));
        $dashboardRes->assertOk();
        $this->assertStringNotContainsString('&amp;amp;', $dashboardRes->getContent());

        $walletRes = $this->actingAs($sellerUser)->get(route('seller.wallet.index'));
        $walletRes->assertOk();
        $this->assertStringNotContainsString('&amp;amp;', $walletRes->getContent());

        $ticketRes = $this->actingAs($sellerUser)->get(route('seller.support.show', $ticket));
        $ticketRes->assertOk();
        $this->assertStringNotContainsString('&amp;bull;', $ticketRes->getContent());
    }

    public function test_support_email_uses_onestall_in_across_storefront_and_contact(): void
    {
        $homeRes = $this->get(route('home'));
        $homeRes->assertOk();
        $homeRes->assertSee('support@onestall.in');
        $homeRes->assertDontSee('support@onestallcargo.com');

        $contactRes = $this->get(route('contact'));
        $contactRes->assertOk();
        $contactRes->assertSee('support@onestall.in');
        $contactRes->assertDontSee('support@onestallcargo.com');
    }
}
