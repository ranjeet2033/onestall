@extends('layouts.dashboard', ['portal' => 'admin', 'title' => 'Logistics & Shipping Oversight'])

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">

    <!-- Page Header -->
    <x-page-header 
        title="Shiprocket Logistics Hub" 
        subtitle="Manage Shiprocket multi-carrier pan-India logistics, API credentials, weight tariffs, and live consignment tracking."
        :breadcrumbs="['Command Console' => route('admin.dashboard'), 'Shipping & Logistics' => '#']"
    >
        <x-slot name="badge">
            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-[#0056D2] border border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800">
                Shiprocket Integrated
            </span>
        </x-slot>

        <x-slot name="actions">
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.shipping.sync_all') }}">
                    @csrf
                    <x-button variant="outline" size="sm" type="submit">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Sync All Tracking
                    </x-button>
                </form>

                <x-button variant="outline" size="sm" href="{{ route('admin.shipping.failed_queue') }}" class="{{ $metrics['failed_consignments'] > 0 ? 'border-rose-300 text-rose-600' : '' }}">
                    Failed Queue ({{ $metrics['failed_consignments'] }})
                </x-button>
            </div>
        </x-slot>
    </x-page-header>

    <!-- KPI Summary Grid -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
        <x-stat-card 
            label="Total Consignments" 
            :value="$metrics['total_shipments']"
            color="primary"
        />
        <x-stat-card 
            label="In Transit" 
            :value="$metrics['in_transit']"
            color="sky"
        />
        <x-stat-card 
            label="NDR Exceptions" 
            :value="$metrics['ndr_unresolved']"
            color="rose"
        />
        <x-stat-card 
            label="RTO Total" 
            :value="$metrics['rto_total']"
            color="amber"
        />
        <x-stat-card 
            label="COD Pending" 
            :value="format_currency($metrics['cod_pending_remittance'])"
            color="emerald"
        />
        <x-stat-card 
            label="Failed / Missing AWB" 
            :value="$metrics['failed_consignments']"
            color="rose"
        />
    </div>

    <form method="POST" action="{{ route('admin.shipping.update') }}" class="space-y-6">
        @csrf

        <!-- Active Logistics Provider & OneStall Cargo Credentials -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">OneStall Cargo Platform Credentials</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Select primary courier driver and configure OneStall Cargo API &amp; webhook security.</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <label class="inline-flex items-center space-x-2 text-xs font-bold text-slate-800 dark:text-slate-200 cursor-pointer">
                        <input type="radio" name="shipping_active_provider" value="onestall_cargo" {{ in_array($settings['shipping_active_provider'] ?? 'onestall_cargo', ['onestall_cargo', 'cargo'], true) ? 'checked' : '' }} class="text-[#0056D2] focus:ring-[#0056D2]">
                        <span>Use OneStall Cargo (Default)</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 text-xs font-bold text-slate-800 dark:text-slate-200 cursor-pointer">
                        <input type="radio" name="shipping_active_provider" value="shiprocket" {{ ($settings['shipping_active_provider'] ?? '') === 'shiprocket' ? 'checked' : '' }} class="text-[#0056D2] focus:ring-[#0056D2]">
                        <span>Use Shiprocket</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="cargo_fake" value="1" {{ ($settings['cargo_fake'] ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#0056D2] focus:ring-[#0056D2]">
                        <span>Cargo Sandbox Mode</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">OneStall Cargo API Base URL</label>
                    <input
                        type="url"
                        name="cargo_base_url"
                        value="{{ old('cargo_base_url', $settings['cargo_base_url'] ?? 'http://localhost/onestatallcargo/public/api/v1') }}"
                        placeholder="http://localhost/onestatallcargo/public/api/v1"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Cargo API Key / Bearer Token</label>
                    <input
                        type="password"
                        name="cargo_api_key"
                        value="{{ old('cargo_api_key', $settings['cargo_api_key'] ?? '') }}"
                        placeholder="osc_live_..."
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Cargo API Secret (HMAC Signing)</label>
                    <input
                        type="password"
                        name="cargo_api_secret"
                        value="{{ old('cargo_api_secret', $settings['cargo_api_secret'] ?? '') }}"
                        placeholder="••••••••••••"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Cargo Webhook Secret</label>
                    <input
                        type="password"
                        name="cargo_webhook_secret"
                        value="{{ old('cargo_webhook_secret', $settings['cargo_webhook_secret'] ?? '') }}"
                        placeholder="osc_webhook_secret_..."
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>
            </div>

            <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl text-[11px] text-slate-500 flex flex-wrap items-center justify-between gap-2">
                <span>OneStall Cargo Webhook Endpoint: <strong class="font-mono text-slate-800 dark:text-slate-200">{{ url('/api/v1/cargo/webhook') }}</strong></span>
                <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Supports Instant AWB, Thermal Labels, NDR &amp; COD Remittance</span>
            </div>
        </div>

        <!-- Shiprocket API Configuration Card -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">Shiprocket Aggregator Configuration</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Automate consignment generation, AWBs, courier selection, tracking, labels, and reverse pickups through Shiprocket.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <label class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="shiprocket_enabled" value="1" {{ ($settings['shiprocket_enabled'] ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#0056D2] focus:ring-[#0056D2]">
                        <span>Enable Shiprocket Integration</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="shiprocket_fake" value="1" {{ ($settings['shiprocket_fake'] ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#0056D2] focus:ring-[#0056D2]">
                        <span>Sandbox / Simulation Mode</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Shiprocket Registered Email</label>
                    <input 
                        type="email" 
                        name="shiprocket_email" 
                        value="{{ old('shiprocket_email', $settings['shiprocket_email'] ?? '') }}" 
                        placeholder="logistics@onestall.in"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Shiprocket Account Password</label>
                    <input 
                        type="password" 
                        name="shiprocket_password" 
                        value="{{ old('shiprocket_password', $settings['shiprocket_password'] ?? '') }}" 
                        placeholder="••••••••••••"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Shiprocket API Token / Key (Optional)</label>
                    <input 
                        type="password" 
                        name="shiprocket_api_key" 
                        value="{{ old('shiprocket_api_key', $settings['shiprocket_api_key'] ?? '') }}" 
                        placeholder="Custom API Token (if using direct token)"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Shiprocket API Base URL</label>
                    <input 
                        type="url" 
                        name="shiprocket_base_url" 
                        value="{{ old('shiprocket_base_url', $settings['shiprocket_base_url'] ?? 'https://apiv2.shiprocket.in/v1/external') }}" 
                        placeholder="https://apiv2.shiprocket.in/v1/external"
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-mono focus:ring-1 focus:ring-[#0056D2]"
                    >
                </div>
            </div>

            <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl text-[11px] text-slate-500 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span>Shiprocket Webhook Endpoint: <strong class="font-mono text-slate-800 dark:text-slate-200">{{ url('/api/v1/shiprocket/webhook') }}</strong></span>
                </div>
                <div class="flex items-center space-x-2">
                    <button 
                        type="button" 
                        onclick="testShiprocketConnection()" 
                        class="px-3.5 py-2 bg-[#0056D2] hover:bg-[#0044A8] text-white rounded-lg text-xs font-semibold shadow-sm transition flex items-center space-x-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Test Shiprocket Connection</span>
                    </button>
                    <span id="shiprocket-test-result" class="text-xs font-medium"></span>
                </div>
            </div>
        </div>

        <!-- Weight & Parcel Thresholds -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">Weight, Distance &amp; Tariffs</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Default Package Weight (kg) *</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="default_weight_kg" 
                        value="{{ old('default_weight_kg', $settings['default_weight_kg']) }}" 
                        required 
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-[#0056D2]"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Applied for freight tariff rating when SKU weight is unspecified.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Standard Base Shipping Fee (₹) *</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="standard_base_fee" 
                        value="{{ old('standard_base_fee', $settings['standard_base_fee']) }}" 
                        required 
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-[#0056D2]"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Default flat rate per fulfilment group under standard delivery.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Free Delivery Cart Threshold (₹) *</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="free_shipping_threshold" 
                        value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold']) }}" 
                        required 
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-[#0056D2]"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Orders above this order value receive waiver on standard shipping.</p>
                </div>
            </div>
        </div>

        <!-- COD & Risk Parameters -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">Risk Mitigation &amp; RTO Policies</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Cash on Delivery (COD) Max Order Limit (₹) *</label>
                    <input 
                        type="number" 
                        step="1" 
                        name="cod_max_limit" 
                        value="{{ old('cod_max_limit', $settings['cod_max_limit']) }}" 
                        required 
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-indigo-500"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Orders exceeding this total value require digital prepaid settlement.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Max RTO Delivery Attempts *</label>
                    <input 
                        type="number" 
                        min="1" 
                        max="5" 
                        name="rto_max_attempts" 
                        value="{{ old('rto_max_attempts', $settings['rto_max_attempts']) }}" 
                        required 
                        class="w-full text-xs rounded-lg border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 focus:ring-1 focus:ring-indigo-500"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Attempt limit before courier initiates Return to Origin sequence.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button 
                type="submit" 
                class="px-6 py-2.5 bg-[#0056D2] hover:bg-[#0044A8] text-white text-xs font-semibold rounded-lg shadow-sm transition cursor-pointer"
            >
                Save Shipping Configurations
            </button>
        </div>
    </form>

    <!-- Recent Consignments Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider text-[11px]">Recent Cargo Consignments</h3>
                <p class="text-xs text-slate-500 mt-0.5">Live tracking status and carrier booking records for latest consignments.</p>
            </div>
            <a 
                href="{{ route('admin.shipping.failed_queue') }}" 
                class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center space-x-1"
            >
                <span>View Failed Queue ({{ $metrics['failed_consignments'] }})</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase text-[10px] tracking-wider border-b border-slate-200 dark:border-slate-800 font-semibold">
                    <tr>
                        <th class="px-6 py-3.5">Shipment #</th>
                        <th class="px-6 py-3.5">Order</th>
                        <th class="px-6 py-3.5">Merchant</th>
                        <th class="px-6 py-3.5">Courier &amp; AWB</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Created At</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentShipments as $shp)
                    @php
                        $fo = $shp->fulfilmentOrder;
                        $order = $fo?->order;
                        $stVal = is_object($shp->status) ? $shp->status->value : (string) $shp->status;
                    @endphp
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition">
                        <td class="px-6 py-4 font-mono font-bold text-slate-900 dark:text-white">
                            {{ $shp->shipment_number }}
                        </td>
                        <td class="px-6 py-4">
                            @if($order)
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-800 dark:text-slate-200">
                            {{ $fo?->seller?->business_name ?? $fo?->seller?->legal_name ?? (setting('name', 'OneStall') . ' Direct') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900 dark:text-white">{{ $shp->courier ?: (setting('name', 'OneStall') . ' Cargo') }}</div>
                            <div class="font-mono text-[10px] text-slate-400 mt-0.5">
                                {{ $shp->awb ? 'AWB: ' . $shp->awb : 'Missing AWB' }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border
                                {{ in_array($stVal, ['delivered']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-400' : '' }}
                                {{ in_array($stVal, ['in_transit', 'out_for_delivery', 'picked_up']) ? 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-sky-400' : '' }}
                                {{ in_array($stVal, ['manifest_created', 'pending']) ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-400' : '' }}
                                {{ in_array($stVal, ['failed', 'cancelled']) ? 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-400' : '' }}
                            ">
                                {{ ucfirst(str_replace('_', ' ', $stVal)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-[11px]">
                            {{ $shp->created_at?->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(!$shp->awb || $stVal === 'failed')
                                <form method="POST" action="{{ route('admin.shipping.retry_shipment', $shp) }}" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-400 text-[11px] font-semibold rounded-lg transition">
                                        Retry Booking
                                    </button>
                                </form>
                            @elseif($shp->label_url)
                                <a href="{{ $shp->label_url }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300 text-[11px] font-semibold rounded-lg transition inline-flex items-center space-x-1">
                                    <span>Shipping Label</span>
                                </a>
                            @else
                                <span class="text-slate-400 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                            No shipments created yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('courier-priority-list');
    if (!list) return;

    function updateBadges() {
        list.querySelectorAll('.courier-row').forEach((row, idx) => {
            const badge = row.querySelector('.courier-badge');
            if (badge) badge.textContent = idx + 1;
        });
    }

    list.addEventListener('click', function (e) {
        const upBtn = e.target.closest('.btn-move-up');
        const downBtn = e.target.closest('.btn-move-down');
        const row = e.target.closest('.courier-row');
        if (!row) return;

        if (upBtn && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
            updateBadges();
        } else if (downBtn && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
            updateBadges();
        }
    });
});

function testShiprocketConnection() {
    const resultSpan = document.getElementById('shiprocket-test-result');
    if (!resultSpan) return;

    resultSpan.className = 'text-xs font-medium text-slate-500';
    resultSpan.textContent = 'Testing connection...';

    fetch('{{ route('admin.shipping.test_shiprocket') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            resultSpan.className = 'text-xs font-semibold text-emerald-600 dark:text-emerald-400';
            resultSpan.textContent = '✓ ' + data.message;
        } else {
            resultSpan.className = 'text-xs font-semibold text-rose-600 dark:text-rose-400';
            resultSpan.textContent = '✗ ' + (data.message || 'Connection failed.');
        }
    })
    .catch(err => {
        resultSpan.className = 'text-xs font-semibold text-rose-600 dark:text-rose-400';
        resultSpan.textContent = '✗ Error: ' + err.message;
    });
}
</script>
@endsection
