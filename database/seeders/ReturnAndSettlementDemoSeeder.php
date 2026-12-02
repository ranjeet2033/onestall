<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CODRemittanceStatus;
use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\QCStatus;
use App\Enums\ReturnStatus;
use App\Enums\SellerStatus;
use App\Enums\SettlementStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CodRemittance;
use App\Models\CommissionEntry;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\SellerBankAccount;
use App\Models\SellerSettlement;
use App\Models\SettlementItem;
use App\Models\Store;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class ReturnAndSettlementDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // 2. Ensure Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@onestall.in'],
            [
                'name' => 'OneStall Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole('super_admin');

        // 3. Ensure Seller & Seller User
        $sellerUser = User::whereHas('seller')->first();
        if (!$sellerUser) {
            $sellerUser = User::firstOrCreate(
                ['email' => 'seller@onestall.in'],
                [
                    'name' => 'Bengaluru Electronics Hub',
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $sellerUser->assignRole('seller');
        }

        $seller = $sellerUser->seller ?: Seller::create([
            'user_id' => $sellerUser->id,
            'business_name' => 'Bengaluru Electronics Hub',
            'legal_name' => 'Bengaluru Electronics Hub Pvt Ltd',
            'seller_type' => 'marketplace',
            'status' => SellerStatus::APPROVED,
            'commission_override' => 10.00,
        ]);

        // Seller Bank Account for Settlement Payouts
        SellerBankAccount::firstOrCreate(
            ['seller_id' => $seller->id],
            [
                'bank_name' => 'HDFC Bank Ltd',
                'account_no' => '50100482910482',
                'ifsc' => 'HDFC0000240',
                'account_holder' => 'Bengaluru Electronics Hub Pvt Ltd',
                'branch_name' => 'Indiranagar Branch',
                'is_primary' => true,
                'verified_at' => now(),
            ]
        );

        // Ensure Store
        $store = Store::firstOrCreate(
            ['seller_id' => $seller->id],
            [
                'name' => 'Bengaluru Electronics Hub - Indiranagar',
                'slug' => 'blr-ind-01',
                'status' => 'active',
            ]
        );

        // 4. Customer User & Address
        $customerUser = User::firstOrCreate(
            ['email' => 'rahul.sharma@example.com'],
            [
                'name' => 'Rahul Sharma',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'wallet_balance' => 5000.00,
            ]
        );
        $customerUser->assignRole('customer');

        $customer = Customer::firstOrCreate(
            ['user_id' => $customerUser->id],
            ['gender' => 'male']
        );

        $address = CustomerAddress::firstOrCreate(
            ['customer_id' => $customer->id],
            [
                'user_id' => $customerUser->id,
                'name' => 'Rahul Sharma',
                'phone' => '9876543210',
                'line1' => 'Flat 402, Prestige Palms, 100ft Road',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'pincode' => '560038',
                'is_default' => true,
            ]
        );

        // 5. Ensure Product & Variant
        $category = Category::whereNotNull('parent_id')->first() ?: Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'Headphones & Audio',
                'slug' => 'headphones-audio',
                'is_active' => true,
            ]);
        }
        $brand = Brand::first();
        if (!$brand) {
            $brand = Brand::create(['name' => 'Sony', 'slug' => 'sony', 'is_verified' => true]);
        }

        $product = Product::where('seller_id', $seller->id)->first();
        if (!$product) {
            $product = Product::create([
                'seller_id' => $seller->id,
                'brand_id' => $brand->id,
                'category_id' => $category?->id,
                'title' => 'Sony WH-1000XM5 Wireless Headphones',
                'slug' => 'sony-wh-1000xm5-headphones-' . Str::random(4),
                'status' => \App\Enums\ProductStatus::ACTIVE,
                'is_returnable' => true,
                'return_window_days' => 7,
            ]);
        }

        $variant = $product->variants()->first();
        if (!$variant) {
            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => 'SNY-XM5-BLK-' . rand(100, 999),
                'name' => 'Midnight Black',
                'selling_price' => 19990.00,
                'mrp' => 29990.00,
                'is_active' => true,
                'is_default' => true,
            ]);
        }

        // 6. CREATE SAMPLE RETURN LIFECYCLE ORDERS
        $returnCases = [
            [
                'ord_no' => 'AZ-ORD-RETURN-101',
                'fo_no' => 'AZ-FO-RETURN-101',
                'status' => ReturnStatus::REQUESTED,
                'qc_status' => QCStatus::PENDING,
                'days_ago' => 2,
                'reason' => 'Defective audio: left earcup has static noise and intermittent Bluetooth drop.',
                'refund_mode' => 'original',
                'amount' => 19990.00,
                'waybill' => null,
                'notes' => null,
            ],
            [
                'ord_no' => 'AZ-ORD-RETURN-102',
                'fo_no' => 'AZ-FO-RETURN-102',
                'status' => ReturnStatus::APPROVED,
                'qc_status' => QCStatus::PENDING,
                'days_ago' => 3,
                'reason' => 'Wrong color received: ordered Midnight Black, received Silver Platinum variant.',
                'refund_mode' => 'wallet',
                'amount' => 19990.00,
                'waybill' => 'REV-AZ-789012',
                'notes' => 'Please keep item in original box with all warranty leaflets.',
            ],
            [
                'ord_no' => 'AZ-ORD-RETURN-103',
                'fo_no' => 'AZ-FO-RETURN-103',
                'status' => ReturnStatus::RECEIVED,
                'qc_status' => QCStatus::PENDING,
                'days_ago' => 4,
                'reason' => 'Outer protective seal was torn and packaging crumpled upon doorstep arrival.',
                'refund_mode' => 'original',
                'amount' => 19990.00,
                'waybill' => 'REV-AZ-789013',
                'notes' => 'Reverse pickup completed by OneStall Cargo courier.',
            ],
            [
                'ord_no' => 'AZ-ORD-RETURN-104',
                'fo_no' => 'AZ-FO-RETURN-104',
                'status' => ReturnStatus::QC_PASSED,
                'qc_status' => QCStatus::PASSED,
                'days_ago' => 5,
                'reason' => 'Purchased as duplicate birthday gift by family member, unused in factory seal.',
                'refund_mode' => 'original',
                'amount' => 19990.00,
                'waybill' => 'REV-AZ-789014',
                'notes' => 'QC Inspection Passed: Item tested at Bangalore Hub. Factory seal untouched, verified 100% resellable.',
                'is_resellable' => true,
            ],
            [
                'ord_no' => 'AZ-ORD-RETURN-105',
                'fo_no' => 'AZ-FO-RETURN-105',
                'status' => ReturnStatus::REFUNDED,
                'qc_status' => QCStatus::PASSED,
                'days_ago' => 6,
                'reason' => 'Ear cushions too snug for user comfort.',
                'refund_mode' => 'wallet',
                'amount' => 19990.00,
                'waybill' => 'REV-AZ-789015',
                'notes' => 'Refund processed to customer wallet. Stock restored to inventory hub.',
                'is_resellable' => true,
                'refunded_at' => now()->subDay(),
            ],
        ];

        foreach ($returnCases as $rc) {
            $orderTime = Carbon::now()->subDays($rc['days_ago']);

            $order = Order::firstOrCreate(
                ['order_number' => $rc['ord_no']],
                [
                    'customer_id' => $customer->id,
                    'address_snapshot' => [
                        'name' => $address->name,
                        'phone' => $address->phone,
                        'line1' => $address->line1,
                        'city' => $address->city,
                        'state' => $address->state,
                        'pincode' => $address->pincode,
                    ],
                    'payment_method' => PaymentMethod::UPI,
                    'payment_status' => PaymentStatus::PAID,
                    'status' => OrderStatus::DELIVERED,
                    'subtotal' => $rc['amount'],
                    'discount' => 0.00,
                    'delivery_fee' => 0.00,
                    'tax' => 0.00,
                    'total' => $rc['amount'],
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime,
                ]
            );

            $fo = FulfilmentOrder::firstOrCreate(
                ['fulfilment_order_number' => $rc['fo_no']],
                [
                    'order_id' => $order->id,
                    'seller_id' => $seller->id,
                    'store_id' => $store->id,
                    'fulfilment_type' => FulfilmentType::STANDARD,
                    'status' => 'delivered',
                    'subtotal' => $rc['amount'],
                    'commission_amount' => $rc['amount'] * 0.10,
                    'seller_payable' => $rc['amount'] * 0.90,
                    'delivery_fee' => 0.00,
                    'delivered_at' => $orderTime,
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime,
                ]
            );

            $orderItem = OrderItem::firstOrCreate(
                [
                    'fulfilment_order_id' => $fo->id,
                    'variant_id' => $variant->id,
                ],
                [
                    'product_id' => $product->id,
                    'title' => $product->title,
                    'variant_name' => 'Midnight Black',
                    'sku' => $variant->sku,
                    'qty' => 1,
                    'price' => $rc['amount'],
                    'tax' => 0.00,
                    'discount' => 0.00,
                    'total' => $rc['amount'],
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime,
                ]
            );

            // Commission Entry
            CommissionEntry::firstOrCreate(
                ['fulfilment_order_id' => $fo->id],
                [
                    'base_amount' => $rc['amount'],
                    'commission' => $rc['amount'] * 0.10,
                    'tax_on_commission' => ($rc['amount'] * 0.10) * 0.18,
                    'net_payable' => $rc['amount'] - ($rc['amount'] * 0.10) - (($rc['amount'] * 0.10) * 0.18),
                    'entry_type' => ($rc['status'] === ReturnStatus::REFUNDED) ? 'reversal' : 'standard',
                    'created_at' => $orderTime,
                ]
            );

            // Order Return Record
            OrderReturn::firstOrCreate(
                ['order_item_id' => $orderItem->id],
                [
                    'return_number' => 'RET-' . str_replace('AZ-ORD-RETURN-', '2026-', $rc['ord_no']),
                    'type' => 'refund',
                    'reason' => $rc['reason'],
                    'status' => $rc['status'],
                    'qc_status' => $rc['qc_status'],
                    'refund_amount' => $rc['amount'],
                    'refund_mode' => $rc['refund_mode'],
                    'pickup_waybill' => $rc['waybill'],
                    'seller_notes' => $rc['notes'],
                    'qc_notes' => $rc['notes'],
                    'is_resellable' => $rc['is_resellable'] ?? false,
                    'refunded_at' => $rc['refunded_at'] ?? null,
                    'approved_at' => in_array($rc['status'], [ReturnStatus::APPROVED, ReturnStatus::RECEIVED, ReturnStatus::QC_PASSED, ReturnStatus::REFUNDED]) ? $orderTime->copy()->addHours(2) : null,
                    'received_at' => in_array($rc['status'], [ReturnStatus::RECEIVED, ReturnStatus::QC_PASSED, ReturnStatus::REFUNDED]) ? $orderTime->copy()->addHours(24) : null,
                    'qc_completed_at' => in_array($rc['status'], [ReturnStatus::QC_PASSED, ReturnStatus::REFUNDED]) ? $orderTime->copy()->addHours(30) : null,
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime,
                ]
            );
        }

        // 7. CREATE UNSETTLED ORDERS (Delivered > 7 days ago) FOR ADMIN BATCH GENERATION
        for ($i = 1; $i <= 4; $i++) {
            $delivDays = 8 + ($i * 2); // 10, 12, 14, 16 days ago (past 7-day return window)
            $ordTime = Carbon::now()->subDays($delivDays);
            $amount = 12500.00 * $i;

            $unsettledOrder = Order::firstOrCreate(
                ['order_number' => "AZ-ORD-SETTLE-00{$i}"],
                [
                    'customer_id' => $customer->id,
                    'address_snapshot' => [
                        'name' => $address->name,
                        'phone' => $address->phone,
                        'line1' => $address->line1,
                        'city' => $address->city,
                        'state' => $address->state,
                        'pincode' => $address->pincode,
                    ],
                    'payment_method' => PaymentMethod::UPI,
                    'payment_status' => PaymentStatus::PAID,
                    'status' => OrderStatus::DELIVERED,
                    'subtotal' => $amount,
                    'discount' => 0.00,
                    'delivery_fee' => 0.00,
                    'tax' => 0.00,
                    'total' => $amount,
                    'created_at' => $ordTime,
                    'updated_at' => $ordTime,
                ]
            );

            $unsettledFo = FulfilmentOrder::firstOrCreate(
                ['fulfilment_order_number' => "AZ-FO-SETTLE-00{$i}"],
                [
                    'order_id' => $unsettledOrder->id,
                    'seller_id' => $seller->id,
                    'store_id' => $store->id,
                    'fulfilment_type' => FulfilmentType::STANDARD,
                    'status' => 'delivered',
                    'subtotal' => $amount,
                    'commission_amount' => $amount * 0.10,
                    'seller_payable' => $amount * 0.90,
                    'delivery_fee' => 0.00,
                    'delivered_at' => $ordTime,
                    'created_at' => $ordTime,
                    'updated_at' => $ordTime,
                ]
            );

            OrderItem::firstOrCreate(
                [
                    'fulfilment_order_id' => $unsettledFo->id,
                    'variant_id' => $variant->id,
                ],
                [
                    'product_id' => $product->id,
                    'title' => $product->title . " (Batch Item #{$i})",
                    'variant_name' => 'Midnight Black',
                    'sku' => $variant->sku,
                    'qty' => 1,
                    'price' => $amount,
                    'tax' => 0.00,
                    'discount' => 0.00,
                    'total' => $amount,
                    'created_at' => $ordTime,
                    'updated_at' => $ordTime,
                ]
            );

            CommissionEntry::firstOrCreate(
                ['fulfilment_order_id' => $unsettledFo->id],
                [
                    'base_amount' => $amount,
                    'commission' => $amount * 0.10,
                    'tax_on_commission' => ($amount * 0.10) * 0.18,
                    'net_payable' => $amount - ($amount * 0.10) - (($amount * 0.10) * 0.18),
                    'entry_type' => 'standard',
                    'created_at' => $ordTime,
                ]
            );
        }

        // 8. CREATE PRE-EXISTING SETTLEMENTS IN DIFFERENT WORKFLOW STATES
        // Settlement 1: PENDING (Admin can click Approve)
        $s1 = SellerSettlement::firstOrCreate(
            ['settlement_number' => 'SET-AZ-2026-001'],
            [
                'seller_id' => $seller->id,
                'period_start' => now()->subDays(28)->toDateString(),
                'period_end' => now()->subDays(21)->toDateString(),
                'gross' => 50000.00,
                'commission' => 5000.00,
                'tax_on_commission' => 900.00,
                'cod_collected' => 0.00,
                'adjustments' => 0.00,
                'net' => 44100.00,
                'status' => SettlementStatus::PENDING,
            ]
        );
        SettlementItem::firstOrCreate(
            ['seller_settlement_id' => $s1->id, 'type' => 'order_payout'],
            ['amount' => 44100.00, 'description' => 'Delivered standard orders payout batch #1']
        );

        // Settlement 2: PROCESSING (Admin can click Disburse & Mark Paid with UTR)
        $s2 = SellerSettlement::firstOrCreate(
            ['settlement_number' => 'SET-AZ-2026-002'],
            [
                'seller_id' => $seller->id,
                'period_start' => now()->subDays(21)->toDateString(),
                'period_end' => now()->subDays(14)->toDateString(),
                'gross' => 35000.00,
                'commission' => 3500.00,
                'tax_on_commission' => 630.00,
                'cod_collected' => 0.00,
                'adjustments' => 0.00,
                'net' => 30870.00,
                'status' => SettlementStatus::PROCESSING,
            ]
        );
        SettlementItem::firstOrCreate(
            ['seller_settlement_id' => $s2->id, 'type' => 'order_payout'],
            ['amount' => 30870.00, 'description' => 'Approved batch pending bank NEFT wire transfer']
        );

        // Settlement 3: PAID (Completed payout with UTR, PDF & CSV downloadable)
        $s3 = SellerSettlement::firstOrCreate(
            ['settlement_number' => 'SET-AZ-2026-003'],
            [
                'seller_id' => $seller->id,
                'period_start' => now()->subDays(14)->toDateString(),
                'period_end' => now()->subDays(7)->toDateString(),
                'gross' => 100000.00,
                'commission' => 10000.00,
                'tax_on_commission' => 1800.00,
                'cod_collected' => 0.00,
                'adjustments' => 0.00,
                'net' => 88200.00,
                'status' => SettlementStatus::PAID,
                'reference' => 'UTR-HDFC-992810482910',
                'paid_at' => now()->subDays(2),
            ]
        );
        SettlementItem::firstOrCreate(
            ['seller_settlement_id' => $s3->id, 'type' => 'order_payout'],
            ['amount' => 88200.00, 'description' => 'Disbursed via HDFC Corporate Banking NEFT']
        );

        // Settlement 4: ON_HOLD (Admin can test Release Hold)
        $s4 = SellerSettlement::firstOrCreate(
            ['settlement_number' => 'SET-AZ-2026-004'],
            [
                'seller_id' => $seller->id,
                'period_start' => now()->subDays(35)->toDateString(),
                'period_end' => now()->subDays(28)->toDateString(),
                'gross' => 25000.00,
                'commission' => 2500.00,
                'tax_on_commission' => 450.00,
                'cod_collected' => 0.00,
                'adjustments' => 0.00,
                'net' => 22050.00,
                'status' => SettlementStatus::ON_HOLD,
                'hold_reason' => 'Compliance review: Seller bank IFSC verification in progress.',
            ]
        );
        SettlementItem::firstOrCreate(
            ['seller_settlement_id' => $s4->id, 'type' => 'order_payout'],
            ['amount' => 22050.00, 'description' => 'Held batch pending verification']
        );
    }
}
