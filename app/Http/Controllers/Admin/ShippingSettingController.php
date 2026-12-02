<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CODRemittanceStatus;
use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\Cargo\CreateShipmentJob;
use App\Jobs\Cargo\TrackingSyncJob;
use App\Models\CodRemittance;
use App\Models\NdrCase;
use App\Models\RtoCase;
use App\Models\Setting;
use App\Models\Shipment;
use App\Services\Cargo\Contracts\LogisticsProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingSettingController extends Controller
{
    public function __construct(
        protected LogisticsProvider $logisticsProvider
    ) {}

    /**
     * Display shipping logistics overview and configuration console.
     */
    public function index(): View
    {
        $settings = [
            'shipping_active_provider' => 'shiprocket',
            'default_weight_kg' => (float) Setting::get('shipping_default_weight_kg', 0.5),
            'cod_max_limit' => (float) Setting::get('shipping_cod_max_limit', 5000.00),
            'free_shipping_threshold' => (float) Setting::get('shipping_free_threshold', 999.00),
            'standard_base_fee' => (float) Setting::get('shipping_standard_base_fee', 40.00),
            'rto_max_attempts' => (int) Setting::get('shipping_rto_max_attempts', 3),
            // Shiprocket Logistics API
            'shiprocket_email' => Setting::get('shiprocket_email', config('services.shiprocket.email', '')),
            'shiprocket_password' => Setting::get('shiprocket_password', config('services.shiprocket.password', '')),
            'shiprocket_api_key' => Setting::get('shiprocket_api_key', config('services.shiprocket.api_key', '')),
            'shiprocket_base_url' => Setting::get('shiprocket_base_url', config('services.shiprocket.base_url', 'https://apiv2.shiprocket.in/v1/external')),
            'shiprocket_enabled' => (bool) (Setting::get('shiprocket_enabled') ?? config('services.shiprocket.is_enabled', true)),
            'shiprocket_fake' => (bool) (Setting::get('shiprocket_fake') ?? config('services.shiprocket.fake', true)),
        ];

        $metrics = [
            'total_shipments' => Shipment::count(),
            'in_transit' => Shipment::whereIn('status', [ShipmentStatus::IN_TRANSIT, ShipmentStatus::OUT_FOR_DELIVERY, ShipmentStatus::PICKED_UP])->count(),
            'ndr_unresolved' => NdrCase::where('status', 'pending')->count(),
            'rto_total' => RtoCase::count(),
            'cod_pending_remittance' => (float) CodRemittance::where('status', CODRemittanceStatus::COLLECTED)->sum('amount'),
            'failed_consignments' => Shipment::where('status', ShipmentStatus::FAILED)->orWhereNull('awb')->count(),
        ];

        $recentShipments = Shipment::with(['fulfilmentOrder.order', 'fulfilmentOrder.seller'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.shipping.index', compact('settings', 'metrics', 'recentShipments'));
    }

    /**
     * Display failed shipment queue with retry action.
     */
    public function failedQueue(Request $request): View
    {
        $failedShipments = Shipment::query()
            ->where(function ($q) {
                $q->where('status', ShipmentStatus::FAILED)
                  ->orWhereNull('awb');
            })
            ->with(['fulfilmentOrder.seller', 'fulfilmentOrder.order'])
            ->latest('id')
            ->paginate(15);

        return view('admin.shipping.failed-queue', compact('failedShipments'));
    }

    /**
     * Retry failed shipment booking or AWB generation.
     */
    public function retryShipment(Shipment $shipment): RedirectResponse
    {
        try {
            if (!$shipment->awb) {
                $this->logisticsProvider->generateAwb($shipment);
            }

            if ($shipment->status === ShipmentStatus::FAILED) {
                $shipment->status = ShipmentStatus::MANIFEST_CREATED;
                $shipment->save();
            }

            return back()->with('success', "Shipment #{$shipment->shipment_number} retried successfully. AWB: {$shipment->awb}");
        } catch (\Throwable $e) {
            return back()->with('error', "Retry failed: " . $e->getMessage());
        }
    }

    /**
     * Trigger bulk tracking sync for all in-transit shipments.
     */
    public function syncAllTracking(): RedirectResponse
    {
        TrackingSyncJob::dispatch();

        return back()->with('success', 'Bulk logistics tracking synchronization job has been dispatched.');
    }

    /**
     * Update shipping and courier configurations.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'default_weight_kg' => ['required', 'numeric', 'min:0.01'],
            'cod_max_limit' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0'],
            'standard_base_fee' => ['required', 'numeric', 'min:0'],
            'rto_max_attempts' => ['required', 'integer', 'min:1', 'max:5'],
            'shiprocket_email' => ['nullable', 'string', 'max:255'],
            'shiprocket_password' => ['nullable', 'string', 'max:255'],
            'shiprocket_api_key' => ['nullable', 'string', 'max:255'],
            'shiprocket_base_url' => ['nullable', 'string', 'max:255'],
            'shiprocket_enabled' => ['nullable', 'boolean'],
            'shiprocket_fake' => ['nullable', 'boolean'],
        ]);

        // Permanent primary logistics provider: Shiprocket
        Setting::set('shipping_active_provider', 'shiprocket', 'shipping');

        Setting::set('shipping_default_weight_kg', $validated['default_weight_kg'], 'shipping');
        Setting::set('shipping_cod_max_limit', $validated['cod_max_limit'], 'shipping');
        Setting::set('shipping_free_threshold', $validated['free_shipping_threshold'], 'shipping');
        Setting::set('shipping_standard_base_fee', $validated['standard_base_fee'], 'shipping');
        Setting::set('shipping_rto_max_attempts', $validated['rto_max_attempts'], 'shipping');

        // Cross-sync platform delivery settings
        Setting::set('free_shipping_threshold', $validated['free_shipping_threshold'], 'delivery');
        Setting::set('free_delivery_threshold', $validated['free_shipping_threshold'], 'delivery');
        Setting::set('standard_delivery_fee', $validated['standard_base_fee'], 'delivery');
        Setting::set('base_delivery_fee', $validated['standard_base_fee'], 'delivery');
        Setting::set('cod_max_limit_amount', $validated['cod_max_limit'], 'payment');

        // Shiprocket Logistics Platform Settings
        if (isset($validated['shiprocket_email'])) {
            Setting::set('shiprocket_email', $validated['shiprocket_email'], 'shiprocket');
        }
        if (isset($validated['shiprocket_password'])) {
            Setting::set('shiprocket_password', $validated['shiprocket_password'], 'shiprocket');
        }
        if (isset($validated['shiprocket_api_key'])) {
            Setting::set('shiprocket_api_key', $validated['shiprocket_api_key'], 'shiprocket');
        }
        if (!empty($validated['shiprocket_base_url'])) {
            Setting::set('shiprocket_base_url', $validated['shiprocket_base_url'], 'shiprocket');
        }
        Setting::set('shiprocket_enabled', $request->boolean('shiprocket_enabled'), 'shiprocket');
        Setting::set('shiprocket_fake', $request->boolean('shiprocket_fake'), 'shiprocket');

        if (function_exists('activity')) {
            activity('settings')
                ->causedBy(auth()->user())
                ->log("Shiprocket logistics settings updated");
        }

        return back()->with('success', 'Shiprocket shipping and logistics configurations updated successfully.');
    }

    /**
     * Test Shiprocket API connectivity and authentication.
     */
    public function testShiprocket(Request $request, \App\Services\Cargo\ShiprocketClient $client): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        try {
            $token = $client->authenticate();
            $mode = $client->isFakeMode() ? 'Sandbox / Simulation' : 'Live Production';

            // Check sample serviceability
            $rates = $client->checkServiceability('560038', '560001', 0.5, false);
            $couriers = $rates['data']['available_courier_companies'] ?? [];
            $courierCount = count($couriers);

            $msg = "Shiprocket connection successful! Mode: {$mode}. Available couriers found: {$courierCount}. Auth token active.";

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => $msg,
                    'mode' => $mode,
                    'couriers' => $couriers,
                ]);
            }

            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            $err = "Shiprocket connection test failed: " . $e->getMessage();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $err], 422);
            }
            return back()->with('error', $err);
        }
    }
}
