<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReturnStatus;
use App\Enums\SellerStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StoreStatus;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Shipment;
use App\Models\Store;
use App\Models\User;
use App\Services\Order\OrderPdfService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerContactPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_portal_and_documents_hide_customer_phone_number(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $secretPhone = '6393925458';
        $maskedLast4 = '5458';

        $adminUser = User::factory()->create();
        $adminUser->assignRole('admin');

        $customerUser = User::factory()->create([
            'name' => 'Vishal Bhati',
            'email' => 'vishal.privacy@example.com',
            'phone' => $secretPhone,
        ]);
        $customerUser->assignRole('customer');
        $customer = Customer::factory()->create(['user_id' => $customerUser->id]);
        $address = CustomerAddress::create([
            'user_id' => $customerUser->id,
            'customer_id' => $customer->id,
            'name' => 'Vishal Bhati',
            'phone' => $secretPhone,
            'line1' => 'Village Safipur Noida',
            'city' => 'Noida',
            'state' => 'Uttar Pradesh',
            'pincode' => '201310',
            'is_default' => true,
        ]);

        $sellerUser = User::factory()->create(['email_verified_at' => now(), 'phone_verified_at' => now()]);
        $sellerUser->assignRole('seller_owner');
        $seller = Seller::factory()->create(['user_id' => $sellerUser->id, 'status' => SellerStatus::APPROVED]);
        $store = Store::factory()->create(['seller_id' => $seller->id, 'status' => StoreStatus::ACTIVE]);

        $product = Product::factory()->create(['seller_id' => $seller->id]);
        $variant = ProductVariant::factory()->create(['product_id' => $product->id]);

        $order = Order::create([
            'order_number' => 'OS-PRIVACY-001',
            'customer_id' => $customer->id,
            'address_id' => $address->id,
            'address_snapshot' => [
                'name' => 'Vishal Bhati',
                'phone' => $secretPhone,
                'email' => 'vishal.privacy@example.com',
                'line1' => 'Village Safipur Noida',
                'city' => 'Noida',
                'state' => 'Uttar Pradesh',
                'pincode' => '201310',
            ],
            'subtotal' => 399,
            'discount' => 0,
            'delivery_fee' => 40,
            'tax' => 60.86,
            'total' => 439,
            'payment_method' => PaymentMethod::COD,
            'payment_status' => PaymentStatus::COD_PENDING,
            'status' => OrderStatus::PLACED,
        ]);

        $fo = FulfilmentOrder::create([
            'fulfilment_order_number' => 'OS-PRIVACY-001-FO1',
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'store_id' => $store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => 'placed',
            'subtotal' => 399,
            'delivery_fee' => 40,
            'total' => 439,
        ]);

        $orderItem = OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'title' => $product->title,
            'sku' => $variant->sku,
            'qty' => 1,
            'price' => 399,
            'total' => 399,
        ]);

        $shipment = Shipment::create([
            'fulfilment_order_id' => $fo->id,
            'shipment_number' => 'SHP-PRIVACY-01',
            'courier' => 'OneStall Cargo',
            'awb' => 'AWB-PRIV-001',
            'status' => ShipmentStatus::MANIFEST_CREATED,
            'weight' => 0.5,
            'cod_amount' => 439,
        ]);

        $return = OrderReturn::create([
            'return_number' => 'RET-PRIV-001',
            'order_item_id' => $orderItem->id,
            'fulfilment_order_id' => $fo->id,
            'customer_id' => $customer->id,
            'status' => ReturnStatus::REQUESTED,
            'reason' => 'Damaged box',
            'refund_amount' => 399,
        ]);

        // 1. Seller Order Detail hides phone
        $this->actingAs($sellerUser)
            ->get(route('seller.orders.show', $fo))
            ->assertOk()
            ->assertSee('Privacy Protected')
            ->assertDontSee($secretPhone)
            ->assertDontSee('&amp;bull;', false);

        // 2. Seller Return Detail hides phone & email
        $this->actingAs($sellerUser)
            ->get(route('seller.returns.show', $return))
            ->assertOk()
            ->assertSee('Privacy Protected')
            ->assertDontSee($secretPhone)
            ->assertDontSee('vishal.privacy@example.com');

        // 3. Seller Shipment Detail hides phone
        $this->actingAs($sellerUser)
            ->get(route('seller.shipments.show', $shipment))
            ->assertOk()
            ->assertSee('Privacy Protected')
            ->assertDontSee($secretPhone);

        // 4. Packing Slip & Shipping Label views hide phone
        $packingHtml = view('pdf.packing-slip', ['fo' => $fo->load('order')])->render();
        $this->assertStringContainsString('Privacy Protected', $packingHtml);
        $this->assertStringNotContainsString($secretPhone, $packingHtml);

        $labelHtml = view('pdf.shipping-label', ['fo' => $fo->load(['order', 'store', 'seller'])])->render();
        $this->assertStringContainsString('Privacy Protected', $labelHtml);
        $this->assertStringNotContainsString($secretPhone, $labelHtml);

        $printableHtml = view('seller.shipments.printable-label', [
            'shipment' => $shipment,
            'fo' => $fo,
            'order' => $order,
            'dest' => $address,
            'snapshot' => $order->address_snapshot,
        ])->render();
        $this->assertStringContainsString('Privacy Protected', $printableHtml);
        $this->assertStringNotContainsString($secretPhone, $printableHtml);

        // 5. Seller Invoice hides even masked phone digits
        $sellerInvoiceData = app(OrderPdfService::class)->prepareInvoiceData($order, hideContactForSeller: true);
        $this->assertEquals('Privacy Protected', $sellerInvoiceData['maskedCustomer']['phone']);
        $this->assertStringNotContainsString($maskedLast4, $sellerInvoiceData['maskedCustomer']['phone']);

        // 6. Admin Order Detail still shows phone & renders clean bullet
        $this->actingAs($adminUser)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($secretPhone)
            ->assertDontSee('&amp;bull;', false);
    }
}
