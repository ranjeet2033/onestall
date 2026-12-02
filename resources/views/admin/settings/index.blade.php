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
