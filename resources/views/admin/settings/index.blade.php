@extends('layouts.dashboard', ['portal' => 'admin', 'title' => 'System Settings'])

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">

    <!-- Page Header -->
    <x-page-header 
        title="Global Platform Settings" 
        subtitle="Configure application parameters, payment keys, notification providers, SEO, and fulfilment logic."
        :breadcrumbs="['Admin Central' => route('admin.dashboard'), 'System Settings' => '#']"
    >
        <x-slot name="badge">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                Configuration Engine
            </span>
        </x-slot>
        <x-slot name="actions">
            <form method="POST" action="{{ route('admin.settings.link_storage') }}" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-indigo-500 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-semibold shadow-xs hover:bg-slate-50 transition cursor-pointer" title="Generate symlink: storage/app/public -> public/storage">
                    <span>🔗 Fix / Link Storage Folder</span>
                </button>
            </form>
        </x-slot>
    </x-page-header>

    <!-- Tabbed Settings Layout -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Tab Bar -->
        <div class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 p-2 overflow-x-auto flex items-center space-x-1">
            @foreach($groups as $grpKey => $grpTitle)
                <a 
                    href="{{ route('admin.settings.index', ['tab' => $grpKey]) }}" 
                    class="px-4 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition {{ $currentTab === $grpKey ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ $grpTitle }}
                </a>
            @endforeach
        </div>

        <!-- Tab Body Form -->
        <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6 space-y-6">
            @csrf
            <input type="hidden" name="tab" value="{{ $currentTab }}">

            @php
                $tabSettings = $settings->get($currentTab, collect());
            @endphp

            @if($tabSettings->isEmpty())
                <div class="py-12 text-center text-slate-400 text-xs">
                    No configurable settings found under {{ $groups[$currentTab] ?? $currentTab }}.
                </div>
            @elseif($currentTab === 'payment')
                @php
                    $ps = $tabSettings->pluck('value', 'key');
                    $activeGw = $ps['payment_gateway_default'] ?? 'cashfree';
                @endphp
                <div class="space-y-6" x-data="{
                    testing: null,
                    testMsg: '',
                    testOk: null,
                    showCfSecret: false,
                    showRzpSecret: false,
                    showRzpWebhook: false,
                    async runGatewayTest(gw) {
                        this.testing = gw;
                        this.testMsg = '';
                        this.testOk = null;
                        const form = this.$el.closest('form');
                        const payload = { gateway: gw };
                        form.querySelectorAll('[name^=\'settings[\']').forEach(el => {
                            const k = el.name.replace(/^settings\[/, '').replace(/\]$/, '');
                            payload[k] = el.value;
                        });
                        try {
                            const res = await fetch('{{ route('admin.settings.test_gateway') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify(payload)
                            });
                            const data = await res.json();
                            this.testOk = !!data.success;
                            this.testMsg = data.message || (data.success ? 'Connected' : 'Connection failed');
                        } catch (e) {
                            this.testOk = false;
                            this.testMsg = 'Network error testing gateway.';
                        } finally {
                            this.testing = null;
                        }
                    }
                }">
                    <!-- Gateway Connection Status Banner -->
                    <div class="p-4 rounded-2xl bg-indigo-50/70 dark:bg-indigo-950/30 border border-indigo-200 dark:border-indigo-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-xs font-black uppercase tracking-wider text-indigo-900 dark:text-indigo-200">Payment Gateway Connect</h3>
                            <p class="text-xs text-indigo-700 dark:text-indigo-300 mt-0.5">
                                Connect Cashfree or Razorpay API credentials and manage Cash on Delivery (COD) checkout limits.
                            </p>
                        </div>
                        <div class="flex items-center space-x-2 text-xs">
                            <span class="text-slate-500 font-semibold">Primary Gateway:</span>
                            <select name="settings[payment_gateway_default]" class="text-xs rounded-lg border-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2 font-bold">
                                <option value="cashfree" {{ $activeGw === 'cashfree' ? 'selected' : '' }}>Cashfree (Primary)</option>
                                <option value="razorpay" {{ $activeGw === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                            </select>
                        </div>
                    </div>

                    <template x-if="testMsg">
                        <div class="p-3.5 rounded-xl border text-xs font-semibold"
                             :class="testOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'"
                             x-text="testMsg"></div>
                    </template>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Cashfree Card -->
                        <div class="p-5 rounded-2xl border {{ $activeGw === 'cashfree' ? 'border-indigo-300 dark:border-indigo-700 bg-slate-50/60 dark:bg-slate-800/40' : 'border-slate-200 dark:border-slate-800' }} space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 dark:text-white">Cashfree Payment Gateway</h4>
                                    <span class="text-[11px] text-slate-500">UPI, Cards, NetBanking &amp; Wallets</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ !empty($ps['cashfree_app_id']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ !empty($ps['cashfree_app_id']) ? 'Keys Configured' : 'Sandbox / Setup Needed' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Enable Cashfree</label>
                                    <select name="settings[cashfree_enabled]" class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2">
                                        <option value="1" {{ ($ps['cashfree_enabled'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($ps['cashfree_enabled'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Environment</label>
                                    <select name="settings[cashfree_environment]" class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2">
                                        <option value="sandbox" {{ ($ps['cashfree_environment'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Test)</option>
                                        <option value="production" {{ ($ps['cashfree_environment'] ?? '') === 'production' ? 'selected' : '' }}>Production (Live)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-3 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Cashfree App ID (Client ID)</label>
                                    <input type="text" name="settings[cashfree_app_id]" value="{{ $ps['cashfree_app_id'] ?? '' }}" placeholder="TEST..."
                                        class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Cashfree Secret Key</label>
                                    <div class="relative">
                                        <input :type="showCfSecret ? 'text' : 'password'" name="settings[cashfree_secret_key]" value="{{ $ps['cashfree_secret_key'] ?? '' }}" placeholder="cfsk_ma_..."
                                            class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 pr-12">
                                        <button type="button" @click="showCfSecret = !showCfSecret" class="absolute inset-y-0 right-0 pr-3 text-[11px] font-bold text-slate-400" x-text="showCfSecret ? 'Hide' : 'Show'"></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">API Version</label>
                                    <input type="text" name="settings[cashfree_api_version]" value="{{ $ps['cashfree_api_version'] ?? '2023-08-01' }}"
                                        class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5">
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-200/70 dark:border-slate-700 flex items-center justify-between gap-2 text-[11px]">
                                <span class="text-slate-500 font-mono truncate">Webhook: {{ url('/webhook/payment/cashfree') }}</span>
                                <button type="button" @click="runGatewayTest('cashfree')" :disabled="testing === 'cashfree'"
                                    class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-indigo-600 text-white font-bold shrink-0 hover:opacity-90 transition">
                                    <span x-text="testing === 'cashfree' ? 'Testing...' : 'Test Cashfree'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Razorpay Card -->
                        <div class="p-5 rounded-2xl border {{ $activeGw === 'razorpay' ? 'border-indigo-300 dark:border-indigo-700 bg-slate-50/60 dark:bg-slate-800/40' : 'border-slate-200 dark:border-slate-800' }} space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 dark:text-white">Razorpay Payment Gateway</h4>
                                    <span class="text-[11px] text-slate-500">Razorpay Checkout, UPI &amp; Cards</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ !empty($ps['razorpay_key_id']) && !str_contains((string)$ps['razorpay_key_id'], 'sample') ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ !empty($ps['razorpay_key_id']) && !str_contains((string)$ps['razorpay_key_id'], 'sample') ? 'Keys Configured' : 'Test / Backup' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-3 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Enable Razorpay</label>
                                    <select name="settings[razorpay_enabled]" class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2">
                                        <option value="1" {{ ($ps['razorpay_enabled'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($ps['razorpay_enabled'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Razorpay Key ID</label>
                                    <input type="text" name="settings[razorpay_key_id]" value="{{ $ps['razorpay_key_id'] ?? '' }}" placeholder="rzp_live_... or rzp_test_..."
                                        class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Razorpay Key Secret</label>
                                    <div class="relative">
                                        <input :type="showRzpSecret ? 'text' : 'password'" name="settings[razorpay_key_secret]" value="{{ $ps['razorpay_key_secret'] ?? '' }}" placeholder="Razorpay secret"
                                            class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 pr-12">
                                        <button type="button" @click="showRzpSecret = !showRzpSecret" class="absolute inset-y-0 right-0 pr-3 text-[11px] font-bold text-slate-400" x-text="showRzpSecret ? 'Hide' : 'Show'"></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Razorpay Webhook Secret</label>
                                    <div class="relative">
                                        <input :type="showRzpWebhook ? 'text' : 'password'" name="settings[razorpay_webhook_secret]" value="{{ $ps['razorpay_webhook_secret'] ?? '' }}" placeholder="whsec_..."
                                            class="w-full text-xs font-mono rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 pr-12">
                                        <button type="button" @click="showRzpWebhook = !showRzpWebhook" class="absolute inset-y-0 right-0 pr-3 text-[11px] font-bold text-slate-400" x-text="showRzpWebhook ? 'Hide' : 'Show'"></button>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-200/70 dark:border-slate-700 flex items-center justify-between gap-2 text-[11px]">
                                <span class="text-slate-500 font-mono truncate">Webhook: {{ url('/webhook/payment/razorpay') }}</span>
                                <button type="button" @click="runGatewayTest('razorpay')" :disabled="testing === 'razorpay'"
                                    class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-indigo-600 text-white font-bold shrink-0 hover:opacity-90 transition">
                                    <span x-text="testing === 'razorpay' ? 'Testing...' : 'Test Razorpay'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- COD Governance Card -->
                    <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-900 dark:text-white mb-1">Enable Cash On Delivery (COD)</label>
                            <select name="settings[cod_allowed]" class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-semibold">
                                <option value="1" {{ ($ps['cod_allowed'] ?? '1') == '1' ? 'selected' : '' }}>Enabled / Allowed</option>
                                <option value="0" {{ ($ps['cod_allowed'] ?? '1') == '0' ? 'selected' : '' }}>Disabled (Prepaid Only)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-900 dark:text-white mb-1">Maximum COD Order Limit (INR)</label>
                            <input type="number" step="any" name="settings[cod_max_limit_amount]" value="{{ $ps['cod_max_limit_amount'] ?? '5000' }}"
                                class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 font-semibold">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6 border-t border-slate-100 dark:border-slate-800">
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        Save Payment Gateways &amp; Connect Keys
                    </button>
                </div>
            @else
                <div class="space-y-4 divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($tabSettings as $setting)
                        <div class="pt-4 first:pt-0 grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                            <div>
                                <label class="text-xs font-bold text-slate-900 dark:text-white block">
                                    {{ $setting->label ?: ucwords(str_replace('_', ' ', $setting->key)) }}
                                </label>
                                <span class="font-mono text-[10px] text-slate-400 block mt-0.5">
                                    {{ $setting->key }}
                                </span>
                            </div>

                            <div class="md:col-span-2">
                                @if($setting->type === 'boolean' || $setting->type === 'bool')
                                    <select 
                                        name="settings[{{ $setting->key }}]" 
                                        class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500"
                                    >
                                        <option value="1" {{ ($setting->value == '1' || $setting->value === 'true' || $setting->value === true) ? 'selected' : '' }}>Enabled / True</option>
                                        <option value="0" {{ ($setting->value == '0' || $setting->value === 'false' || $setting->value === false || empty($setting->value)) ? 'selected' : '' }}>Disabled / False</option>
                                    </select>
                                @elseif($setting->type === 'textarea' || $setting->type === 'text')
                                    <textarea 
                                        name="settings[{{ $setting->key }}]" 
                                        rows="3" 
                                        class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 w-full focus:ring-1 focus:ring-indigo-500 font-mono leading-relaxed"
                                    >{{ is_array($setting->value) ? json_encode($setting->value, JSON_PRETTY_PRINT) : $setting->value }}</textarea>
                                @elseif($setting->key === 'default_return_policy_type')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                                        @php
                                            $policies = [
                                                'return_refund' => ['title' => 'Return & Refund', 'badge' => 'Recommended', 'desc' => 'Buyer can return for 100% money refund if unsatisfied.', 'icon' => '💵'],
                                                'replacement_only' => ['title' => 'Replacement Only', 'badge' => null, 'desc' => 'Free replacement if defective or damaged (no cash refund).', 'icon' => '🔄'],
                                                'exchange_only' => ['title' => 'Exchange Only', 'badge' => null, 'desc' => 'Size, color or fit variant replacement for fashion.', 'icon' => '🔄'],
                                                'no_returns' => ['title' => 'Non-Returnable', 'badge' => null, 'desc' => 'No returns or refunds (hygiene, consumables, final sale).', 'icon' => '🚫'],
                                            ];
                                        @endphp
                                        @foreach($policies as $pVal => $pData)
                                            <label class="relative flex flex-col p-3 rounded-xl border {{ $setting->value === $pVal ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30 ring-1 ring-indigo-600' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800' }} cursor-pointer hover:border-indigo-400 transition">
                                                <div class="flex items-center justify-between mb-1">
                                                    <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                                        <span>{{ $pData['icon'] }}</span>
                                                        <span>{{ $pData['title'] }}</span>
                                                    </span>
                                                    @if($pData['badge'])
                                                        <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">{{ $pData['badge'] }}</span>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">{{ $pData['desc'] }}</p>
                                                <input type="radio" name="settings[{{ $setting->key }}]" value="{{ $pVal }}" {{ $setting->value === $pVal ? 'checked' : '' }} class="mt-2 text-indigo-600 focus:ring-indigo-500">
                                            </label>
                                        @endforeach
                                    </div>
                                @elseif($setting->key === 'default_return_shipping_paid_by')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                                        <label class="flex items-center gap-3 p-3 rounded-xl border {{ $setting->value === 'seller' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30 ring-1 ring-indigo-600' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800' }} cursor-pointer">
                                            <input type="radio" name="settings[{{ $setting->key }}]" value="seller" {{ $setting->value === 'seller' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 dark:text-white block">🚚 Free Doorstep Pickup</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Reverse shipping borne by Platform/Seller</span>
                                            </div>
                                        </label>
                                        <label class="flex items-center gap-3 p-3 rounded-xl border {{ $setting->value === 'buyer' ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30 ring-1 ring-indigo-600' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800' }} cursor-pointer">
                                            <input type="radio" name="settings[{{ $setting->key }}]" value="buyer" {{ $setting->value === 'buyer' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 dark:text-white block">📦 Customer Ships Back</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Buyer dispatches back to platform hub</span>
                                            </div>
                                        </label>
                                    </div>
                                @elseif($setting->key === 'payment_gateway_default')
                                    <select name="settings[{{ $setting->key }}]" class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500">
                                        @foreach(['cashfree' => 'Cashfree (Primary)', 'razorpay' => 'Razorpay'] as $gwKey => $gwLabel)
                                            <option value="{{ $gwKey }}" {{ $setting->value === $gwKey ? 'selected' : '' }}>{{ $gwLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif($setting->key === 'cashfree_environment')
                                    <select name="settings[{{ $setting->key }}]" class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500">
                                        @foreach(['sandbox' => 'Sandbox (Test Mode)', 'production' => 'Production (Live)'] as $envKey => $envLabel)
                                            <option value="{{ $envKey }}" {{ $setting->value === $envKey ? 'selected' : '' }}>{{ $envLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif($setting->key === 'default_shipping_method')
                                    <select name="settings[{{ $setting->key }}]" class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500">
                                        @foreach(['Standard Shipping', 'Express Delivery (Quick Commerce)', 'Heavy Cargo Courier'] as $sm)
                                            <option value="{{ $sm }}" {{ $setting->value === $sm ? 'selected' : '' }}>{{ $sm }}</option>
                                        @endforeach
                                    </select>
                                @elseif($setting->key === 'default_shipping_coverage')
                                    <select name="settings[{{ $setting->key }}]" class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500">
                                        @foreach(['All India', 'Selected Serviceable Pincodes', 'Local City Only'] as $sc)
                                            <option value="{{ $sc }}" {{ $setting->value === $sc ? 'selected' : '' }}>{{ $sc }}</option>
                                        @endforeach
                                    </select>
                                @elseif($setting->key === 'default_dispatch_time')
                                    <select name="settings[{{ $setting->key }}]" class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full font-semibold focus:ring-1 focus:ring-indigo-500">
                                        @foreach(['Same Day Dispatch', '1-2 Days', '2-3 Days', '3-5 Days'] as $dt)
                                            <option value="{{ $dt }}" {{ $setting->value === $dt ? 'selected' : '' }}>{{ $dt }}</option>
                                        @endforeach
                                    </select>
                                @elseif(in_array($setting->type, ['integer', 'numeric', 'float', 'number'], true))
                                    @if($setting->key === 'return_window_days')
                                        <div class="flex items-center gap-2 mb-2">
                                            @foreach([2, 7, 10, 14] as $day)
                                                <button 
                                                    type="button" 
                                                    onclick="document.getElementById('setting_{{ $setting->key }}').value = '{{ $day }}'"
                                                    class="px-3 py-1 rounded-lg border border-indigo-200 dark:border-indigo-800 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 font-bold text-xs hover:bg-indigo-100 transition cursor-pointer"
                                                >
                                                    {{ $day }} Days
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                    <input 
                                        type="number" 
                                        step="any" 
                                        id="setting_{{ $setting->key }}"
                                        name="settings[{{ $setting->key }}]" 
                                        value="{{ $setting->value }}" 
                                        class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 max-w-xs w-full focus:ring-1 focus:ring-indigo-500 font-semibold"
                                    >
                                @else
                                    <input 
                                        type="text" 
                                        name="settings[{{ $setting->key }}]" 
                                        value="{{ is_array($setting->value) ? json_encode($setting->value) : $setting->value }}" 
                                        class="text-xs rounded-lg border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2.5 w-full focus:ring-1 focus:ring-indigo-500"
                                    >
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end pt-6 border-t border-slate-100 dark:border-slate-800">
                    <button 
                        type="submit" 
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold shadow-sm transition"
                    >
                        Save {{ $groups[$currentTab] ?? 'Settings' }}
                    </button>
                </div>
            @endif
        </form>

    </div>

</div>
@endsection
