@extends('layouts.storefront')

@section('hideBottomNav', 'true')

@section('title', 'Secure Checkout - ' . setting('name', 'OneStall'))

@section('content')
<div class="min-h-screen bg-slate-50 py-6 sm:py-10"
     x-data="{
        selectedAddressId: {{ $selectedAddress?->id ?? 'null' }},
        paymentMethod: 'online',
        showAddressModal: false,
        submitting: false,
        idempotencyKey: '{{ (string) \Illuminate\Support\Str::uuid() }}',
        newAddress: {
            name: '{{ Auth::user()->name ?? '' }}',
            phone: '{{ preg_replace('/^\+?91/', '', Auth::user()->phone ?? '') }}',
            type: 'home',
            line1: '',
            line2: '',
            landmark: '',
            city: '{{ setting('default_city', 'Lucknow') }}',
            state: '{{ setting('default_state', 'Uttar Pradesh') }}',
            pincode: '{{ setting('default_pincode', '226023') }}',
            lat: {{ (float) setting('default_lat', 26.8467) }},
            lng: {{ (float) setting('default_lng', 80.9462) }},
            is_default: true
        },
        detectingGps: false,
        gpsSuccess: false,
        gpsMessage: '',
        pincodeStatus: '', // '', 'loading', 'success', 'error'
        pincodeMessage: '',
        pincodeDebounceTimer: null,
        useCurrentGeo() {
            if (navigator.geolocation) {
                this.detectingGps = true;
                this.gpsMessage = 'Detecting accurate doorstep GPS location...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        this.newAddress.lat = parseFloat(pos.coords.latitude.toFixed(6));
                        this.newAddress.lng = parseFloat(pos.coords.longitude.toFixed(6));
                        this.detectingGps = false;
                        this.gpsSuccess = true;
                        this.gpsMessage = '✓ Precise GPS Pin locked (' + this.newAddress.lat + ', ' + this.newAddress.lng + ')';
                    },
                    (err) => {
                        this.detectingGps = false;
                        this.gpsSuccess = false;
                        this.gpsMessage = 'GPS access unavailable. You can enter or adjust coordinates manually.';
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            }
        },
        autoFetchPincode() {
            clearTimeout(this.pincodeDebounceTimer);
            const pin = (this.newAddress.pincode || '').trim();
            if (pin.length < 6) {
                this.pincodeStatus = '';
                this.pincodeMessage = '';
                return;
            }
            if (pin.length > 6 || !/^[1-9][0-9]{5}$/.test(pin)) {
                this.pincodeStatus = 'error';
                this.pincodeMessage = 'Enter valid 6-digit PIN';
                return;
            }

            this.pincodeStatus = 'loading';
            this.pincodeMessage = 'Detecting city & state...';

            this.pincodeDebounceTimer = setTimeout(async () => {
                try {
                    const urlPattern = '{{ route('pincode.lookup.direct', ['pincode' => ':pin']) }}';
                    const res = await fetch(urlPattern.replace(':pin', encodeURIComponent(pin)), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data && data.success && data.city && data.state) {
                        this.newAddress.city = data.city;
                        this.newAddress.state = data.state;
                        this.pincodeStatus = 'success';
                        this.pincodeMessage = `✓ ${data.city}, ${data.state}`;
                    } else {
                        this.pincodeStatus = 'error';
                        this.pincodeMessage = data.message || 'Pincode not found. Enter city manually.';
                    }
                } catch(e) {
                    this.pincodeStatus = 'error';
                    this.pincodeMessage = 'Enter city & state manually.';
                }
            }, 250);
        }
     }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Title -->
        <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('cart.index') }}" class="hover:text-blue-600 transition">Cart</a>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-900 font-bold">Checkout</span>
        </nav>

        <!-- Flash messages -->
        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center space-x-2 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold shadow-sm space-y-1">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
                    <span>Secure Checkout</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold flex items-center space-x-1">
                        <span>🔒</span>
                        <span>256-Bit SSL Encrypted</span>
                    </span>
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-1">
                    Complete your order in 3 simple steps with automated split fulfilment.
                </p>
            </div>
        </div>

        <!-- Main Checkout Form -->
        <form action="{{ route('checkout.place-order') }}" method="POST" @submit="submitting = true" id="checkout-form">
            @csrf
            <input type="hidden" name="idempotency_key" :value="idempotencyKey">
            <input type="hidden" name="address_id" :value="selectedAddressId">
            <input type="hidden" name="payment_method" :value="paymentMethod">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left 8 Columns: Address, Fulfilment Breakdown, Payment Method -->
                <div class="lg:col-span-8 space-y-8">

                    <!-- Section 1: Delivery Address -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold text-xs">
                                    1
                                </div>
                                <h2 class="text-base sm:text-lg font-black text-slate-900">Delivery Address</h2>
                            </div>

                            <button type="button" @click="showAddressModal = true"
                                    class="px-3.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-extrabold text-xs transition flex items-center space-x-1">
                                <span>+ Add New Address</span>
                            </button>
                        </div>

                        @if ($addresses->isEmpty())
                            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-3">
                                <p class="text-xs font-bold text-amber-800">You don't have any saved delivery address yet.</p>
                                <button type="button" @click="showAddressModal = true"
                                        class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md transition">
                                    Add Your Address
                                </button>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($addresses as $addr)
                                    <label class="relative rounded-2xl border-2 p-4 cursor-pointer transition flex flex-col justify-between"
                                           :class="selectedAddressId === {{ $addr->id }} ? 'border-blue-600 bg-blue-50/30 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                                        <div class="flex items-start justify-between">
                                            <div class="flex items-center space-x-2">
                                                <input type="radio" name="_address_selector" value="{{ $addr->id }}"
                                                       @change="selectedAddressId = {{ $addr->id }}; window.location = '{{ route('checkout.index') }}?address_id=' + {{ $addr->id }}"
                                                       :checked="selectedAddressId === {{ $addr->id }}"
                                                       class="w-4 h-4 text-blue-600 focus:ring-blue-600">
                                                <span class="text-xs font-black text-slate-900">{{ $addr->name }}</span>
                                            </div>

                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-slate-100 text-slate-700">
                                                {{ $addr->type?->value ?? 'Home' }}
                                            </span>
                                        </div>

                                        <div class="mt-3 text-xs text-slate-600 space-y-0.5">
                                            <p>{{ $addr->line1 }}{{ $addr->line2 ? ', ' . $addr->line2 : '' }}</p>
                                            @if ($addr->landmark)
                                                <p class="text-slate-400">Landmark: {{ $addr->landmark }}</p>
                                            @endif
                                            <p class="font-bold text-slate-800">{{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}</p>
                                            <p class="text-slate-500">📞 {{ $addr->phone }}</p>
                                        </div>

                                        @if ($addr->is_default)
                                            <div class="mt-3 pt-2 border-t border-slate-100 text-[10px] font-bold text-emerald-600 flex items-center space-x-1">
                                                <span>✓ Default Delivery Address</span>
                                            </div>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Section 2: Delivery Summary Per Fulfilment Group (Automated Order Splitting) -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold text-xs">
                                    2
                                </div>
                                <div>
                                    <h2 class="text-base sm:text-lg font-black text-slate-900">Delivery Packages & Fulfilment Plan</h2>
                                    <p class="text-xs text-slate-500 font-medium">
                                        {{ count($fulfilmentPlan->groups) }} Package{{ count($fulfilmentPlan->groups) > 1 ? 's' : '' }} routed for optimal speed and reliability
                                    </p>
                                </div>
                            </div>

                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-[#0056D2] border border-blue-200">
                                🚚 Standard Courier Delivery
                            </span>
                        </div>

                        <!-- Packages Grid -->
                        <div class="space-y-4">
                            @foreach ($fulfilmentPlan->groups as $index => $group)
                                <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50/50">
                                    <!-- Package Header -->
                                    <div class="p-4 bg-slate-100/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs font-black">
                                                {{ $index + 1 }}
                                            </span>
                                            <div>
                                                <span class="text-xs font-black text-slate-900">Package {{ $index + 1 }}: {{ setting('name', 'OneStall') }} Assured</span>
                                                <span class="text-[11px] text-slate-500">({{ active_logistics_express_name() }} Courier)</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-black {{ $group->fulfilmentType->value === 'quick' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-slate-200 text-slate-800' }}">
                                                {{ $group->deliveryBadge }}
                                            </span>
                                            <span class="text-xs font-bold text-blue-700">
                                                ETA: {{ $group->estimatedMinutes <= 60 ? $group->estimatedMinutes . ' mins' : '2-4 Days' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Items in Package -->
                                    <div class="p-4 divide-y divide-slate-100">
                                        @foreach ($group->items as $item)
                                            <div class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-4 text-xs">
                                                <div class="flex items-center space-x-3">
                                                    <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] font-black">
                                                        {{ $item['quantity'] }}×
                                                    </span>
                                                    <div>
                                                        <span class="font-extrabold text-slate-900">{{ $item['title'] }}</span>
                                                        <span class="text-[11px] text-slate-400">({{ $item['variant_name'] }})</span>
                                                    </div>
                                                </div>

                                                <span class="font-bold text-slate-900">{{ format_currency($item['subtotal']) }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Package Delivery Subtotal & Fee -->
                                    <div class="p-3 bg-white border-t border-slate-200/80 flex items-center justify-between text-[11px] text-slate-500">
                                        <span>Package items subtotal: <strong class="text-slate-800">{{ format_currency($group->subtotal) }}</strong></span>
                                        <span>Delivery Fee: <strong class="{{ $group->deliveryFee == 0 ? 'text-emerald-600 font-extrabold' : 'text-slate-800' }}">{{ $group->deliveryFee == 0 ? 'FREE' : format_currency($group->deliveryFee) }}</strong></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Section 3: Payment Method -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm space-y-5">
                        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-extrabold text-xs">
                                3
                            </div>
                            <h2 class="text-base sm:text-lg font-black text-slate-900">Select Payment Method</h2>
                        </div>

                        <div class="space-y-3">
                            <!-- Option 1: Online Payment (UPI / Cards / Netbanking) -->
                            <label class="rounded-2xl border-2 p-4 cursor-pointer transition flex items-center justify-between"
                                   :class="paymentMethod === 'online' ? 'border-emerald-600 bg-emerald-50/30 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="_payment_selector" value="online"
                                           @change="paymentMethod = 'online'"
                                           :checked="paymentMethod === 'online'"
                                           class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
                                    <div>
                                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                                            <span>UPI / Credit & Debit Cards / NetBanking / Wallets</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-600 text-white">Recommended</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">Instant confirmation &amp; priority dispatch via Cashfree gateway</div>
                                    </div>
                                </div>

                                <div class="hidden sm:flex items-center space-x-1.5 text-lg">
                                    <span>⚡</span>
                                    <span>💳</span>
                                </div>
                            </label>

                            <!-- Option 2: Cash on Delivery (COD) -->
                            <label class="rounded-2xl border-2 p-4 transition flex items-center justify-between {{ $codEligible ? 'cursor-pointer hover:border-slate-300' : 'opacity-60 cursor-not-allowed bg-slate-50' }}"
                                   :class="paymentMethod === 'cod' ? 'border-blue-600 bg-blue-50/30 ring-2 ring-blue-600/20' : 'border-slate-200'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="_payment_selector" value="cod"
                                           @change="paymentMethod = 'cod'"
                                           :checked="paymentMethod === 'cod'"
                                           {{ !$codEligible ? 'disabled' : '' }}
                                           class="w-4 h-4 text-blue-600 focus:ring-blue-600">
                                    <div>
                                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                                            <span>Cash on Delivery (COD)</span>
                                            @if (!$codEligible)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Not Eligible</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            @if ($codEligible)
                                                Pay cash or UPI to delivery executive at your doorstep (limit: {{ format_currency($maxCodAmount) }})
                                            @else
                                                <span class="text-rose-600 font-semibold">{{ $codReason }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <span class="text-xl">💵</span>
                            </label>

                            @php
                                $walletBal = (float) (auth()->user()?->wallet_balance ?? 0.00);
                                $walletEligible = $walletBal >= $summary['total_payable'];
                            @endphp
                            <!-- Option 3: Digital Wallet -->
                            <label class="rounded-2xl border-2 p-4 transition flex items-center justify-between {{ $walletEligible ? 'cursor-pointer hover:border-slate-300' : 'opacity-60 cursor-not-allowed bg-slate-50' }}"
                                   :class="paymentMethod === 'wallet' ? 'border-emerald-600 bg-emerald-50/30 ring-2 ring-emerald-500/20' : 'border-slate-200'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="_payment_selector" value="wallet"
                                           @change="paymentMethod = 'wallet'"
                                           :checked="paymentMethod === 'wallet'"
                                           {{ !$walletEligible ? 'disabled' : '' }}
                                           class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
                                    <div>
                                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                                            <span>OneStall Digital Wallet</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $walletEligible ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                                Balance: {{ format_currency($walletBal) }}
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            @if ($walletEligible)
                                                Instant 1-click checkout from your store credit balance
                                            @else
                                                <span class="text-amber-600 font-semibold">Insufficient wallet balance for this order</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <span class="text-xl">👛</span>
                            </label>
                        </div>
                    </div>

                    <!-- Section 4: Delivery Instructions Notes (Optional) -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3">
                        <label for="order-notes" class="text-xs font-black text-slate-900 block">
                            Delivery Instructions or Order Notes (Optional)
                        </label>
                        <textarea id="order-notes" name="notes" rows="2"
                                  placeholder="e.g. Ring the doorbell twice, leave package at reception or security gate..."
                                  class="w-full text-xs p-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>

                </div>

                <!-- Right 4 Columns: Order Summary Card & Place Order CTA -->
                <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    
                    <!-- Bill Summary Card -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5">
                        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Payment Summary</h3>

                        <div class="space-y-3 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span>Items Subtotal</span>
                                <span class="font-bold text-slate-800">{{ $summary['formatted_subtotal'] }}</span>
                            </div>

                            @if ($summary['coupon_discount'] > 0)
                                <div class="flex items-center justify-between text-emerald-600">
                                    <span>Coupon Discount ({{ $summary['coupon_code'] }})</span>
                                    <span class="font-bold">- {{ $summary['formatted_coupon_discount'] }}</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between">
                                <span>Delivery Charges</span>
                                <span class="font-bold {{ $summary['delivery_fee'] == 0 ? 'text-emerald-600 font-extrabold' : 'text-slate-800' }}">
                                    {{ $summary['formatted_delivery_fee'] }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1 border-t border-slate-100">
                                <span>Taxes (Estimated GST Included)</span>
                                <span class="font-semibold">{{ $summary['formatted_estimated_tax'] }}</span>
                            </div>

                            <div class="flex items-center justify-between text-base font-black text-slate-900 pt-3 border-t border-slate-200">
                                <span>Total Payable</span>
                                <span class="text-blue-600 text-lg">{{ $summary['formatted_total_payable'] }}</span>
                            </div>
                        </div>

                        @if ($summary['total_savings'] > 0)
                            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-bold text-center">
                                🎉 You are saving {{ $summary['formatted_total_savings'] }} on this purchase!
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <button type="submit"
                                :disabled="submitting || !selectedAddressId"
                                class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-blue-600 hover:from-emerald-700 hover:to-blue-700 text-white font-extrabold text-sm flex items-center justify-between shadow-lg shadow-emerald-500/25 active:scale-95 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span x-show="!submitting">Place Order Now</span>
                            <span x-show="submitting" class="animate-pulse">Processing Order...</span>
                            <span class="flex items-center space-x-1">
                                <span>{{ $summary['formatted_total_payable'] }}</span>
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </button>

                        <div class="pt-2 text-center">
                            <a href="{{ route('cart.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">
                                ← Return to Cart
                            </a>
                        </div>
                    </div>

                    <!-- Trust & Guarantee -->
                    <div class="bg-white rounded-3xl p-5 border border-slate-200 text-xs text-slate-500 space-y-2.5">
                        <div class="flex items-center space-x-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Direct Hyperlocal Fulfillment Guarantee</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Live {{ active_logistics_name() }} Shipment Tracking</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Automated GST Invoice on Dispatch</span>
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>

    <!-- Add New Address Modal (Fully Centered, Auto-Sized, Never Clipped) -->
    <div x-show="showAddressModal" x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true">
        <!-- Backdrop with Blur -->
        <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"
             @click="showAddressModal = false"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"></div>

        <!-- Centering Frame (Prevents Negative Scroll Overflow) -->
        <div class="min-h-full flex items-center justify-center p-3 sm:p-4">
            <!-- Dialog Container -->
            <div class="relative bg-white rounded-3xl max-w-lg w-full max-h-[calc(100dvh-2.5rem)] sm:max-h-[calc(100vh-3.5rem)] flex flex-col shadow-2xl border border-slate-200/90 z-10 overflow-hidden transform transition-all"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">

            <!-- 1. Header (Always Fixed at Top) -->
            <div class="px-6 py-4 bg-gradient-to-r from-slate-50 via-white to-blue-50/30 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div class="flex items-center space-x-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center text-lg shrink-0 shadow-2xs">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 tracking-tight leading-snug">Add Delivery Address</h3>
                        <p class="text-xs text-slate-500 font-normal">Accurate address ensures faster 10-30 min doorstep arrival</p>
                    </div>
                </div>
                <button type="button" @click="showAddressModal = false" class="w-8 h-8 rounded-full bg-slate-100/80 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition active:scale-95 cursor-pointer" aria-label="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- 2. Form Container (flex-1 min-h-0 flex flex-col) -->
            <form action="{{ route('checkout.address.add') }}" method="POST" class="flex-1 min-h-0 flex flex-col">
                @csrf

                <!-- 2a. Scrollable Fields Body -->
                <div class="flex-1 min-h-0 overflow-y-auto px-5 sm:px-6 py-4 sm:py-5 space-y-4 text-xs">

                    <!-- Contact Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700">Full Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" x-model="newAddress.name" required placeholder="Enter full name"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium text-slate-900 placeholder:text-slate-400 transition outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700">Phone Number <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">+91</div>
                                <input type="tel" name="phone" x-model="newAddress.phone" required maxlength="10" placeholder="10-digit mobile"
                                       class="w-full pl-11 pr-3.5 py-2.5 rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium text-slate-900 placeholder:text-slate-400 transition outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Address Type Selector (Clickable Pill Buttons - Clean Icons & Typography) -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Address Type</label>
                        <div class="grid grid-cols-3 gap-2.5">
                            <button type="button"
                                    @click="newAddress.type = 'home'"
                                    :class="newAddress.type === 'home' ? 'bg-blue-50/90 border-blue-600 text-blue-900 ring-2 ring-blue-600/20 shadow-xs' : 'bg-slate-50/60 hover:bg-slate-100/80 border-slate-200/80 text-slate-600'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-semibold flex items-center justify-center space-x-1.5 transition cursor-pointer select-none">
                                <span class="text-sm">🏠</span>
                                <span>Home</span>
                            </button>
                            <button type="button"
                                    @click="newAddress.type = 'work'"
                                    :class="newAddress.type === 'work' ? 'bg-blue-50/90 border-blue-600 text-blue-900 ring-2 ring-blue-600/20 shadow-xs' : 'bg-slate-50/60 hover:bg-slate-100/80 border-slate-200/80 text-slate-600'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-semibold flex items-center justify-center space-x-1.5 transition cursor-pointer select-none">
                                <span class="text-sm">🏢</span>
                                <span>Work</span>
                            </button>
                            <button type="button"
                                    @click="newAddress.type = 'other'"
                                    :class="newAddress.type === 'other' ? 'bg-blue-50/90 border-blue-600 text-blue-900 ring-2 ring-blue-600/20 shadow-xs' : 'bg-slate-50/60 hover:bg-slate-100/80 border-slate-200/80 text-slate-600'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-semibold flex items-center justify-center space-x-1.5 transition cursor-pointer select-none">
                                <span class="text-sm">📍</span>
                                <span>Other</span>
                            </button>
                        </div>
                        <input type="hidden" name="type" :value="newAddress.type">
                    </div>

                    <!-- House & Street Info -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Flat, House no., Building, Apartment <span class="text-rose-500">*</span></label>
                        <input type="text" name="line1" x-model="newAddress.line1" required placeholder="e.g. Flat 402, Sunshine Heights, Tower B"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium text-slate-900 placeholder:text-slate-400 transition outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Area, Street, Sector, Village (Line 2)</label>
                        <input type="text" name="line2" x-model="newAddress.line2" placeholder="e.g. 5th Main, 4th Cross, Koramangala"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium text-slate-900 placeholder:text-slate-400 transition outline-none">
                    </div>

                    <!-- Landmark & Pincode with Auto-detection -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700">Landmark (Optional)</label>
                            <input type="text" name="landmark" x-model="newAddress.landmark" placeholder="e.g. Opposite Metro Pillar 140"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200/90 bg-slate-50/40 hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium text-slate-900 placeholder:text-slate-400 transition outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-700">Pincode <span class="text-rose-500">*</span></label>
                                <!-- Live Auto-detect Feedback -->
                                <div class="flex items-center">
                                    <template x-if="pincodeStatus === 'loading'">
                                        <span class="inline-flex items-center space-x-1 text-[11px] font-semibold text-blue-600 animate-pulse">
                                            <svg class="animate-spin h-3 w-3 text-blue-600" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                            <span>Detecting city...</span>
                                        </span>
                                    </template>
                                    <template x-if="pincodeStatus === 'success'">
                                        <span class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" x-text="pincodeMessage"></span>
                                    </template>
                                    <template x-if="pincodeStatus === 'error'">
                                        <span class="text-[10px] font-medium text-amber-600" x-text="pincodeMessage"></span>
                                    </template>
                                    <template x-if="!pincodeStatus">
                                        <span class="text-[10px] text-slate-400 font-medium">Auto-detects city</span>
                                    </template>
                                </div>
                            </div>
                            <input type="text" name="pincode" x-model="newAddress.pincode" @input="autoFetchPincode()" required pattern="^[1-9][0-9]{5}$" maxlength="6" placeholder="e.g. 560001"
                                   :class="pincodeStatus === 'success' ? 'border-emerald-300 bg-emerald-50/20' : (pincodeStatus === 'error' ? 'border-amber-300' : 'border-slate-200/90 bg-slate-50/40')"
                                   class="w-full px-3.5 py-2.5 rounded-xl border hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-semibold tracking-wider text-slate-900 placeholder:text-slate-400 transition outline-none">
                        </div>
                    </div>

                    <!-- City & State -->
                    <div class="grid grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700">City <span class="text-rose-500">*</span></label>
                            <input type="text" name="city" x-model="newAddress.city" required placeholder="City name"
                                   :class="pincodeStatus === 'success' ? 'border-emerald-200/90 bg-emerald-50/15 font-semibold text-emerald-950' : 'border-slate-200/90 bg-slate-50/40 text-slate-900'"
                                   class="w-full px-3.5 py-2.5 rounded-xl border hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium placeholder:text-slate-400 transition outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-semibold text-slate-700">State <span class="text-rose-500">*</span></label>
                            <input type="text" name="state" x-model="newAddress.state" required placeholder="State name"
                                   :class="pincodeStatus === 'success' ? 'border-emerald-200/90 bg-emerald-50/15 font-semibold text-emerald-950' : 'border-slate-200/90 bg-slate-50/40 text-slate-900'"
                                   class="w-full px-3.5 py-2.5 rounded-xl border hover:bg-slate-50/70 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 text-xs sm:text-sm font-medium placeholder:text-slate-400 transition outline-none">
                        </div>
                    </div>

                    <!-- GPS Map Pin Location Card -->
                    <div class="p-3.5 bg-gradient-to-br from-blue-50/50 via-slate-50/80 to-blue-50/20 rounded-2xl border border-blue-100/70 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center space-x-2.5">
                                <div class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs shadow-2xs shrink-0">
                                    📍
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 text-xs block leading-tight">GPS Doorstep Pin</span>
                                    <span class="text-[10px] text-slate-500 font-normal">Guides delivery courier accurately to your building gate</span>
                                </div>
                            </div>
                            <button type="button" @click="useCurrentGeo()" :disabled="detectingGps"
                                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-blue-50/80 text-blue-700 border border-indigo-200/90 font-bold text-[11px] shadow-2xs active:scale-95 transition flex items-center space-x-1.5 shrink-0 cursor-pointer disabled:opacity-50">
                                <span x-show="!detectingGps" class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <svg x-show="detectingGps" class="animate-spin h-3 w-3 text-blue-600" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span x-text="detectingGps ? 'Locating...' : 'Locate via GPS'">Locate via GPS</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white/90 rounded-xl px-2.5 py-1.5 border border-slate-200/70">
                                <span class="text-[10px] font-semibold text-slate-400 block leading-tight">Latitude</span>
                                <input type="number" step="any" name="lat" x-model="newAddress.lat"
                                       class="w-full bg-transparent font-mono text-xs font-bold text-slate-800 focus:outline-hidden p-0 border-0 mt-0.5">
                            </div>
                            <div class="bg-white/90 rounded-xl px-2.5 py-1.5 border border-slate-200/70">
                                <span class="text-[10px] font-semibold text-slate-400 block leading-tight">Longitude</span>
                                <input type="number" step="any" name="lng" x-model="newAddress.lng"
                                       class="w-full bg-transparent font-mono text-xs font-bold text-slate-800 focus:outline-hidden p-0 border-0 mt-0.5">
                            </div>
                        </div>

                        <div x-show="gpsMessage" x-text="gpsMessage"
                             :class="gpsSuccess ? 'text-emerald-700 font-semibold' : 'text-slate-500'"
                             class="text-[11px] pt-0.5"></div>
                    </div>

                    <!-- Primary Delivery Address Checkbox -->
                    <label class="flex items-center space-x-3 p-3 rounded-2xl bg-slate-50/60 border border-slate-200/80 cursor-pointer hover:bg-slate-100/70 transition select-none">
                        <input type="checkbox" name="is_default" value="1" x-model="newAddress.is_default" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-600 border-slate-300">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block leading-tight">Make this my primary delivery address</span>
                            <span class="text-[10px] text-slate-500">Auto-selected for all future quick and standard orders</span>
                        </div>
                    </label>

                </div>

                <!-- 2b. Fixed Action Footer (ALWAYS VISIBLE AT BOTTOM) -->
                <div class="px-6 py-4 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-end space-x-3 shrink-0">
                    <button type="button" @click="showAddressModal = false"
                            class="px-5 py-2.5 rounded-xl border border-slate-200/90 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold text-xs shadow-md shadow-blue-600/25 active:scale-95 transition flex items-center space-x-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Save Address</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

</div>
@endsection
