@extends('layouts.auth')

@php
    $wideLayout = true;
@endphp

@section('content')
<div class="bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/90 shadow-xl shadow-slate-200/50 space-y-6"
     x-data="{ showPass: false, showConfirm: false, loading: false }">
    <!-- Header -->
    <div>
        <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#0056D2] border border-blue-100 text-xs font-bold mb-3">
            <span>🏪 {{ setting('name', 'OneStall') }} Merchant Network</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
            Register as a Seller
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Sell to millions of customers across India with fast weekly payouts and express logistics.
        </p>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Please fix the registration errors:</span>
            </div>
            <ul class="list-disc list-inside text-rose-700 pl-1 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Seller Register Form -->
    <form method="POST" action="{{ route('seller.register') }}" class="space-y-4" @submit="loading = true">
        @csrf

        <div>
            <label for="business_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                Business / Store Trade Name
            </label>
            <input 
                type="text" 
                id="business_name"
                name="business_name" 
                value="{{ old('business_name') }}" 
                placeholder="e.g. Apex Electronics & Retail" 
                required 
                autofocus 
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="owner_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Owner / Contact Name
                </label>
                <input 
                    type="text" 
                    id="owner_name"
                    name="owner_name" 
                    value="{{ old('owner_name') }}" 
                    placeholder="e.g. Ramesh Sharma" 
                    required 
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>

            <div>
                <label for="seller_type" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Business Model
                </label>
                <select 
                    id="seller_type"
                    name="seller_type" 
                    required 
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                >
                    <option value="marketplace" {{ old('seller_type', 'marketplace') === 'marketplace' ? 'selected' : '' }}>Marketplace Vendor</option>
                    <option value="brand" {{ old('seller_type') === 'brand' ? 'selected' : '' }}>Direct-to-Consumer (D2C) Brand</option>
                    <option value="local_store" {{ old('seller_type') === 'local_store' ? 'selected' : '' }}>Regional Retail Store</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Where Do You Want to Sell? (Selling Channel) <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                @foreach(\App\Enums\SellingChannel::cases() as $channelOption)
                    <label class="relative flex items-start space-x-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:border-[#0056D2] cursor-pointer transition has-[:checked]:border-[#0056D2] has-[:checked]:bg-blue-50/70">
                        <input
                            type="radio"
                            name="selling_channel"
                            value="{{ $channelOption->value }}"
                            {{ old('selling_channel', \App\Enums\SellingChannel::BOTH->value) === $channelOption->value ? 'checked' : '' }}
                            class="mt-0.5 text-[#0056D2] border-slate-300 focus:ring-[#0056D2]"
                        />
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-slate-900">
                                @if($channelOption === \App\Enums\SellingChannel::ECOMMERCE)
                                    📦 E-Commerce
                                @elseif($channelOption === \App\Enums\SellingChannel::QUICK_COMMERCE)
                                    ⚡ Quick Commerce
                                @else
                                    🚀 Both (Recommended)
                                @endif
                            </span>
                            <span class="block text-[10px] text-slate-500 leading-snug mt-0.5">{{ $channelOption->description() }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label for="category_focus" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                Primary Product Category <span class="text-rose-500">*</span>
            </label>
            <select 
                id="category_focus"
                name="category_focus" 
                required 
                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
            >
                <option value="">Select Primary Category</option>
                @if(isset($categories))
                    @foreach ($categories as $cat)
                        @if ($cat->children && $cat->children->isNotEmpty())
                            <optgroup label="{{ $cat->name }}">
                                <option value="{{ $cat->name }}" {{ old('category_focus') === $cat->name ? 'selected' : '' }}>
                                    All {{ $cat->name }}
                                </option>
                                @foreach ($cat->children as $sub)
                                    <option value="{{ $sub->name }}" {{ old('category_focus') === $sub->name ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @else
                            <option value="{{ $cat->name }}" {{ old('category_focus') === $cat->name ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endif
                    @endforeach
                @endif
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Official Business Email
                </label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="seller@business.in" 
                    required 
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Registered Mobile Phone
                </label>
                <input 
                    type="tel" 
                    id="phone"
                    name="phone" 
                    value="{{ old('phone') }}" 
                    placeholder="9876543210" 
                    required 
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Account Password
                </label>
                <div class="relative">
                    <input 
                        :type="showPass ? 'text' : 'password'" 
                        id="password"
                        name="password" 
                        placeholder="Min. 8 characters" 
                        required 
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                    <button 
                        type="button" 
                        @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        tabindex="-1"
                    >
                        <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Confirm Password
                </label>
                <div class="relative">
                    <input 
                        :type="showConfirm ? 'text' : 'password'" 
                        id="password_confirmation"
                        name="password_confirmation" 
                        placeholder="Repeat password" 
                        required 
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                    <button 
                        type="button" 
                        @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        tabindex="-1"
                    >
                        <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-100 text-xs text-slate-600 space-y-1">
            <div class="font-bold text-[#0056D2] flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Instant Merchant Activation</span>
            </div>
            <p class="text-slate-500">Your seller account is activated immediately upon submission. You can manage your catalogue, setup stores, and configure payouts right away.</p>
        </div>

        <button 
            type="submit" 
            :disabled="loading"
            class="w-full py-3 px-4 rounded-xl font-black text-sm text-white bg-[#0056D2] hover:bg-[#0044A8] active:bg-[#003887] shadow-lg shadow-blue-600/25 transition flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
        >
            <svg x-show="loading" x-cloak class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
            <span x-text="loading ? 'Registering Seller Account...' : 'Complete Seller Registration'">Complete Seller Registration</span>
            <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <!-- Footer Links -->
    <div class="pt-4 border-t border-slate-100 text-center space-y-2">
        <p class="text-xs text-slate-500">
            Already have a merchant account? 
            <a href="{{ route('seller.login') }}" class="font-bold text-[#0056D2] hover:text-[#0044A8]">
                Sign in to Seller Hub &rarr;
            </a>
        </p>
        <p class="text-xs text-slate-400">
            Looking to purchase products? 
            <a href="{{ route('login') }}" class="font-bold text-slate-700 hover:text-[#0056D2]">
                Customer Login &rarr;
            </a>
        </p>
    </div>
</div>
@endsection
