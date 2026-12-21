@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Edit Product'])

@section('content')
@php
    $defaultVariant = $product->defaultVariant ?: $product->variants->first();
    $keyFeatures = old('key_features', $product->specifications->where('group', 'Key Features')->pluck('value')->values()->toArray());
    if (empty($keyFeatures) && !request()->has('key_features') && !old()) {
        $keyFeatures = [];
    }
    $existingSpecs = $product->specifications->where('group', '!=', 'Key Features')->map(fn($s) => ['group' => $s->group, 'key' => $s->key, 'value' => $s->value])->values();
    $existingVariants = $product->variants->map(function ($v) {
        return [
            'id' => $v->id,
            'name' => $v->name,
            'sku' => $v->sku,
            'mrp' => (float) $v->mrp,
            'selling_price' => (float) $v->selling_price,
            'stock' => $v->inventories->sum('quantity_on_hand'),
            'weight_grams' => (int) $v->weight_grams,
            'is_active' => (bool) $v->is_active,
            'attributes' => $v->attributes ?: [],
        ];
    })->values();

    $existingMediaList = $product->media->map(fn($m) => [
        'id' => $m->id,
        'url' => $m->url,
        'name' => basename($m->url),
        'isVideo' => $m->type === \App\Enums\MediaType::VIDEO,
        'isExisting' => true,
    ])->values();

    $adminAllowedWindows = array_filter(array_map('intval', explode(',', (string) setting('allowed_return_windows', '2,7,10,14'))));
    if (empty($adminAllowedWindows)) {
        $adminAllowedWindows = [2, 7, 10, 14];
    }
    $adminDefaultWindow = (int) setting('return_window_days', 2);
    $currentPolicyType = old('return_policy_type', $product->is_returnable ? 'return_refund' : 'no_returns');
    $currentPolicyWindow = (int) old('return_window_days', $product->return_window_days ?: $adminDefaultWindow);
    $currentShippingPaidBy = old('return_shipping_paid_by', (string) setting('default_return_shipping_paid_by', 'seller'));
@endphp

<div class="space-y-6" x-data="sellerProductWizard({
    isEdit: true,
    initialStep: 1,
    productType: @js(old('product_type', $product->product_type->value)),
    title: @js(old('title', $product->title)),
    shortDesc: @js(old('short_desc', $product->short_desc ?? '')),
    description: @js(old('description', $product->description ?? '')),
    categoryId: @js(old('category_id', $product->category_id)),
    brandId: @js(old('brand_id', $product->brand_id)),
    metaTitle: @js(old('meta_title', $product->meta_title ?? '')),
    metaDesc: @js(old('meta_description', $product->meta_description ?? '')),
    initialSku: @js(old('simple_sku', $defaultVariant?->sku ?? '')),
    initialMrp: @js(old('simple_mrp', $defaultVariant?->mrp ? (float) $defaultVariant->mrp : '')),
    initialPrice: @js(old('simple_selling_price', $defaultVariant?->selling_price ? (float) $defaultVariant->selling_price : '')),
    initialStock: @js(old('simple_stock', $defaultVariant ? (int) $defaultVariant->inventories->sum('quantity_on_hand') : '')),
    policyType: @js($currentPolicyType),
    policyWindow: {{ $currentPolicyWindow }},
    shippingPaidBy: @js($currentShippingPaidBy),
    initialVariants: @js($existingVariants),
    initialSpecs: @js($existingSpecs),
    initialKeyFeatures: @js($keyFeatures),
    initialKeywords: @js(old('keywords', $product->keywords ?? '')),
    initialExistingMedia: @js($existingMediaList),
    checkSkuUrl: '{{ route("seller.products.check_sku") }}'
})">

    <!-- OneStall Royal Blue Hero Banner (Pixel-Perfect Match with Add Product Page) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0044A8] via-[#0056D2] to-[#1D74F5] p-5 sm:p-6 text-white shadow-md shadow-blue-700/15">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">Edit Product</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $product->status->badgeClass() }}">
                            @if($product->status->value === 'pending_review')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping mr-1.5"></span>
                            @endif
                            {{ $product->status->label() }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-blue-100 font-medium truncate max-w-xl">{{ $product->title }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($product->status->value === 'active')
                    <a 
                        href="{{ route('store.show', $seller->stores->first()?->slug ?? 'store') }}" 
                        target="_blank" 
                        class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-xs border border-white/20 text-white text-xs font-bold transition shadow-2xs"
                    >
                        <span>View on Storefront</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif
                <a 
                    href="{{ route('seller.products.index') }}" 
                    class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-white text-[#0056D2] hover:bg-blue-50 text-xs font-bold transition shadow-2xs"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to Catalogue</span>
                </a>
            </div>
        </div>

        <!-- Decorative background glow and lines -->
        <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-blue-400/20 blur-2xl pointer-events-none"></div>
    </div>

    <!-- Mobile Step Indicator Header (Visible only on mobile) -->
    <div class="sm:hidden bg-white rounded-xl border border-slate-200 p-3 shadow-2xs flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <span class="w-6 h-6 rounded-full bg-[#0056D2] text-white flex items-center justify-center font-bold text-xs" x-text="currentStep"></span>
            <div>
                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Step <span x-text="currentStep"></span> of 6</div>
                <div class="text-xs font-black text-slate-800" x-text="['Select Category', 'Image Addition', 'Price, Stock & Shipping', 'Product Description', 'Additional Description', 'Variant Addition'][currentStep - 1]"></div>
            </div>
        </div>
        <div class="flex items-center space-x-1">
            <template x-for="i in 6" :key="i">
                <div class="w-2 h-2 rounded-full transition-all" :class="i === currentStep ? 'bg-[#0056D2] w-5' : (i < currentStep ? 'bg-emerald-500' : 'bg-slate-200')"></div>
            </template>
        </div>
    </div>

    <!-- 6-Step Horizontal Progress Stepper (Pixel-Perfect Reference Match with Add Product Page) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-4 shadow-2xs overflow-x-auto">
        <div class="flex items-center justify-between min-w-[760px] gap-2 text-xs">
            @foreach([
                ['num' => 1, 'label' => 'Select Category'],
                ['num' => 2, 'label' => 'Image Addition'],
                ['num' => 3, 'label' => 'Price, Stock & Shipping Info'],
                ['num' => 4, 'label' => 'Product Description'],
                ['num' => 5, 'label' => 'Additional Description'],
                ['num' => 6, 'label' => 'Variant Addition'],
            ] as $step)
                <button 
                    type="button" 
                    @click="goToStep({{ $step['num'] }})"
                    class="flex flex-col items-center group shrink-0 transition text-center focus:outline-hidden"
                >
                    <div class="flex items-center space-x-2 mb-1.5">
                        <span 
                            class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-2xs"
                            :class="currentStep === {{ $step['num'] }} 
                                ? 'bg-[#0056D2] text-white ring-4 ring-blue-100' 
                                : (currentStep > {{ $step['num'] }} ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500 border border-slate-200 group-hover:bg-blue-50 group-hover:text-[#0056D2]')"
                        >
                            <span x-show="currentStep <= {{ $step['num'] }}">{{ $step['num'] }}</span>
                            <span x-show="currentStep > {{ $step['num'] }}" x-cloak>✓</span>
                        </span>
                    </div>
                    <span 
                        class="text-[11px] font-bold transition"
                        :class="currentStep === {{ $step['num'] }} 
                            ? 'text-[#0056D2]' 
                            : (currentStep > {{ $step['num'] }} ? 'text-slate-800' : 'text-slate-500 group-hover:text-slate-800')"
                    >
                        {{ $step['label'] }}
                    </span>
                </button>
                @if(!$loop->last)
                    <div 
                        class="flex-1 h-0.5 mx-2 rounded-full transition-colors"
                        :class="currentStep > {{ $step['num'] }} ? 'bg-emerald-500' : 'bg-slate-200'"
                    ></div>
                @endif
            @endforeach
        </div>
    </div>

    @if($product->status->value === 'rejected' && $product->rejection_reason)
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs shadow-2xs">
            <div class="flex items-center space-x-2 text-rose-700 font-bold mb-1">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Rejection Notice from Quality Control:</span>
            </div>
            <p class="text-rose-800 pl-6">{{ $product->rejection_reason }}</p>
            <p class="text-rose-600 pl-6 mt-1 text-[11px]">Please revise the highlighted details and click <strong>Submit for QC Review</strong>.</p>
        </div>
    @endif

    @if($product->status->value === 'active')
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs flex items-center space-x-2 shadow-2xs">
            <svg class="w-5 h-5 text-[#0056D2] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
            <span><strong>Policy Guard:</strong> Editing sensitive fields (Title, Category, Brand, Tax, or Variant Selling Prices) on an active product will automatically re-trigger QC moderation review.</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-2xs">
            <div class="font-bold mb-1.5 flex items-center space-x-1.5">
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>Please fix the following validation errors:</span>
            </div>
            <ul class="list-disc pl-6 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MAIN FORM: Encapsulates all steps so full payload is submitted seamlessly -->
    <form 
        id="product-form"
        method="POST" 
        action="{{ route('seller.products.update', $product) }}" 
        enctype="multipart/form-data"
        novalidate
        @submit="handleFormSubmit($event)"
        class="space-y-6 pb-24"
    >
        @csrf
        @method('PUT')
        <input type="hidden" name="submit_action" id="submit-action-input-edit" :value="submitAction" />

        <!-- ============================================================== -->
        <!-- STEP 1: SELECT CATEGORY & BASIC PRODUCT DETAILS                -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" @category-selected="selectCategory($event.detail.id, $event.detail.name, $event.detail.path, $event.detail.image_url)">
                <!-- Left: Dual Column Inline Category & Subcategory Selector (Width Balanced: col-span-5) -->
                <div class="lg:col-span-5 xl:col-span-5 space-y-4">
                    <x-category-cascade-selector 
                        :categories="$categories" 
                        :category-tree="$categoryTree" 
                        :selected-id="old('category_id', $product->category_id)" 
                        input-name="category_id"
                    />
                </div>

                <!-- Right: Product Details & Basic Image Card (Width Balanced: col-span-7) -->
                <div class="lg:col-span-7 xl:col-span-7 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
                        <!-- Card Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-2 mb-4">
                            <div class="flex items-center space-x-2.5 text-slate-900 font-extrabold text-sm">
                                <template x-if="selectedCategoryImg">
                                    <img :src="selectedCategoryImg" x-on:error="$event.target.style.display='none'; selectedCategoryImg=null" class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 border border-slate-200 shrink-0 shadow-2xs" alt="Category Icon">
                                </template>
                                <template x-if="!selectedCategoryImg">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-sm font-bold shadow-2xs">📦</span>
                                </template>
                                <div>
                                    <span class="block leading-tight">Product Details</span>
                                    <span class="block text-[10px] text-slate-400 font-medium" x-text="selectedCategoryName ? ('Category: ' + selectedCategoryName) : ''"></span>
                                </div>
                            </div>
                            <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-[11px] font-bold">
                                <span>Step 1 of 6</span>
                            </div>
                        </div>

                        <!-- Step 1 Live Validation Alert -->
                        <div x-show="Object.keys(stepErrors).length > 0 && currentStep === 1" x-cloak class="p-3.5 mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-2xs flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div>
                                <div class="font-bold">Please complete the required details before moving to next step:</div>
                                <ul class="list-disc pl-5 mt-1 space-y-0.5 text-[11px]">
                                    <template x-for="(err, key) in stepErrors" :key="key">
                                        <li x-text="err"></li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        <!-- Active Assigned Category Banner -->
                        <div class="p-3 mb-4 rounded-xl border transition" :class="selectedCategoryId ? 'bg-[#EBF3FF] border-blue-200 text-[#0056D2]' : 'bg-amber-50 border-amber-200 text-amber-800'">
                            <div class="flex items-center space-x-3">
                                <template x-if="selectedCategoryImg">
                                    <img :src="selectedCategoryImg" x-on:error="$event.target.style.display='none'; selectedCategoryImg=null" class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 border border-blue-200 shrink-0 shadow-2xs" alt="Category Icon">
                                </template>
                                <template x-if="!selectedCategoryImg">
                                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-[#0056D2] flex items-center justify-center text-xs font-bold shrink-0">📁</span>
                                </template>
                                <div class="min-w-0 flex-1">
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-500">Selected Product Category</span>
                                    <div class="text-xs font-extrabold truncate text-slate-900" x-text="selectedCategoryPath || selectedCategoryName || 'Please select category & subcategory on the left'"></div>
                                    <template x-if="selectedCategoryId">
                                        <span class="text-[10px] font-mono font-bold text-[#0056D2]" x-text="'Category ID: #' + selectedCategoryId + ' • Assigned'"></span>
                                    </template>
                                </div>
                                <template x-if="selectedCategoryId">
                                    <span class="w-6 h-6 rounded-full bg-[#0056D2] text-white flex items-center justify-center text-xs font-bold shrink-0 shadow-2xs">✓</span>
                                </template>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-xs font-bold text-slate-700">
                                            Brand <span class="text-slate-400 font-normal">(Optional)</span>
                                        </label>
                                        <a href="{{ route('seller.brands.create') }}" target="_blank" class="text-[11px] font-bold text-[#0056D2] hover:underline flex items-center gap-1">
                                            + Apply for Brand Approval ↗
                                        </a>
                                    </div>
                                    <select 
                                        name="brand_id" 
                                        x-model="brandId"
                                        @change="markDirty(); delete stepErrors.brand"
                                        class="w-full p-2.5 text-xs rounded-xl bg-white border text-slate-900 font-medium focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                        :class="stepErrors.brand ? 'border-rose-500 ring-2 ring-rose-500/20 bg-rose-50/40' : 'border-slate-200'"
                                    >
                                        <option value="">-- Generic / No Brand (Optional) --</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }} (Approved)
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($brands->isEmpty())
                                        <div class="mt-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 text-[11px] flex items-center justify-between">
                                            <span>Selling unbranded / generic items? Leave Brand blank.</span>
                                            <a href="{{ route('seller.brands.create') }}" target="_blank" class="font-bold text-[#0056D2] hover:underline">Apply for Brand Approval →</a>
                                        </div>
                                    @endif
                                    <template x-if="stepErrors.brand">
                                        <p class="text-xs font-bold text-rose-600 mt-1 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            <span x-text="stepErrors.brand"></span>
                                        </p>
                                    </template>
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Every product must be listed under an authorized, approved brand.
                                    </p>
                                </div>
                            </div>

                            <!-- Product Name / Title -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-700">
                                        Product Name / Title <span class="text-rose-500">*</span>
                                    </label>
                                    <span class="text-[10px] font-mono text-slate-400" x-text="`${title.length}/200`"></span>
                                </div>
                                <input 
                                    type="text" 
                                    name="title" 
                                    x-model="title"
                                    @input="markDirty(); delete stepErrors.title"
                                    maxlength="200"
                                    placeholder="Enter Product Title... e.g. Musical Tumbling Monkey Toy with Voice Response"
                                    required
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border text-slate-900 font-medium focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                    :class="stepErrors.title ? 'border-rose-500 ring-2 ring-rose-500/20 bg-rose-50/40' : 'border-slate-200'"
                                />
                                <template x-if="stepErrors.title">
                                    <p class="text-xs font-bold text-rose-600 mt-1 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        <span x-text="stepErrors.title"></span>
                                    </p>
                                </template>
                            </div>

                            <!-- Seller SKU ID with Auto Generate -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-700">
                                        Seller SKU ID <span class="text-rose-500">*</span>
                                    </label>
                                    <button type="button" @click="suggestSkuAction(); delete stepErrors.sku" class="text-[11px] text-[#0056D2] font-bold hover:underline cursor-pointer">
                                        Auto Generate
                                    </button>
                                </div>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="simple_sku" 
                                        x-model="simpleSku"
                                        @input="markDirty(); delete stepErrors.sku; checkSkuLive()"
                                        placeholder="Enter SKU ID... e.g. OXM-001" 
                                        required
                                        class="w-full p-2.5 text-xs rounded-xl uppercase font-mono bg-white border text-slate-900 font-bold focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                        :class="stepErrors.sku ? 'border-rose-500 ring-2 ring-rose-500/20 bg-rose-50/40' : 'border-slate-200'"
                                    />
                                </div>
                                <template x-if="stepErrors.sku">
                                    <p class="text-xs font-bold text-rose-600 mt-1 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        <span x-text="stepErrors.sku"></span>
                                    </p>
                                </template>
                                <p class="text-[10px] mt-1 font-semibold" :class="skuAvailable ? 'text-emerald-600' : 'text-rose-500'" x-text="skuMessage"></p>
                            </div>

                            <!-- Product Images (Min. 5 images recommended) Box (Matching Create Page Image 1) -->
                            <div class="pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-1.5 text-xs font-bold text-slate-700">
                                        <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Product Images (Min. 5 images recommended)</span>
                                    </div>
                                    <span class="text-[11px] text-slate-400">Supported: JPG, PNG | Min Size: 1100 × 1100 px</span>
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <!-- Drag & Drop / Upload Trigger Box -->
                                    <div 
                                        @click="triggerImageUpload()"
                                        @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false"
                                        @drop.prevent="isDragging = false; handleDrop($event)"
                                        class="w-full sm:w-56 h-28 sm:h-32 rounded-xl border-2 border-dashed flex flex-col items-center justify-center p-3 text-center cursor-pointer transition"
                                        :class="isDragging ? 'border-[#0056D2] bg-blue-50/50' : 'border-slate-300 hover:border-[#0056D2] bg-[#F8FAFC]'"
                                    >
                                        <svg class="w-7 h-7 text-[#0056D2] mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <div class="text-[11px] font-bold text-slate-700">Drag &amp; Drop Images Here</div>
                                        <span class="text-[10px] text-slate-400">or</span>
                                        <div class="mt-1 px-3 py-1 rounded-lg bg-[#0056D2] text-white text-[10px] font-bold shadow-2xs hover:bg-[#0044A8] transition">
                                            Choose Images
                                        </div>
                                    </div>

                                    <!-- Uploaded Thumbnails Preview Row (Existing + New) -->
                                    <template x-for="(m, mIdx) in activeMediaList" :key="mIdx">
                                        <div class="relative w-28 h-32 rounded-xl border border-slate-200 overflow-hidden bg-white shadow-2xs group flex flex-col items-center justify-center p-1.5">
                                            <img :src="m.url" class="w-full h-24 object-contain" />
                                            <button 
                                                type="button" 
                                                @click="removeOrDeleteMedia(m, mIdx)"
                                                class="absolute top-1 right-1 w-5 h-5 rounded-full bg-slate-800/80 hover:bg-rose-600 text-white flex items-center justify-center text-[10px] font-bold shadow-xs transition cursor-pointer"
                                                title="Remove this image"
                                            >
                                                &times;
                                            </button>
                                            <div class="text-[9px] text-slate-500 truncate w-full text-center mt-1" x-text="m.name"></div>
                                        </div>
                                    </template>

                                    <!-- Add More Button -->
                                    <button 
                                        type="button"
                                        @click="triggerImageUpload()"
                                        class="w-24 h-32 rounded-xl border border-dashed border-slate-300 hover:border-[#0056D2] hover:bg-blue-50/30 flex flex-col items-center justify-center text-slate-500 hover:text-[#0056D2] transition cursor-pointer"
                                    >
                                        <span class="text-xl font-bold">+</span>
                                        <span class="text-[11px] font-bold mt-0.5">Add More</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 2: IMAGE ADDITION (FULL GALLERY VIEW)                     -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 2" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Upload &amp; Manage Product Images</h2>
                        <p class="text-xs text-slate-500 mt-0.5">High-quality packaging and demonstration photos significantly increase conversion rates.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-[#0056D2] text-xs font-bold">
                        <span x-text="activeMediaList.length"></span> Images Added
                    </span>
                </div>

                <!-- Drag & Drop Big Box -->
                <div 
                    class="p-8 rounded-2xl border-2 border-dashed transition-all text-center cursor-pointer bg-[#F8FAFC]"
                    :class="isDragging ? 'border-[#0056D2] bg-blue-50/50' : 'border-slate-300 hover:border-[#0056D2]'"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="isDragging = false; handleDrop($event)"
                    @click="triggerImageUpload()"
                >
                    <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-[#0056D2] flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <div class="text-sm font-bold text-slate-800">
                        Drag and drop product photos or <span class="text-[#0056D2] underline">browse your device</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Recommended: 1100 × 1100 px. Supports JPG, PNG, WebP up to 10MB each.</p>
                </div>

                <!-- Uploaded Images Grid (Both Existing Photos and New Uploads) -->
                <template x-if="activeMediaList.length > 0">
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
                        <template x-for="(m, mIdx) in activeMediaList" :key="mIdx">
                            <div class="relative group rounded-2xl border border-slate-200 overflow-hidden bg-white aspect-square shadow-2xs p-2 flex flex-col items-center justify-center">
                                <img :src="m.url" class="w-full h-full object-contain cursor-pointer" @click="openPreview(m.url)" />
                                
                                <template x-if="mIdx === 0">
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#0056D2] text-white text-[9px] font-black uppercase tracking-wider shadow-xs">
                                        Primary
                                    </span>
                                </template>

                                <button 
                                    type="button" 
                                    @click="removeOrDeleteMedia(m, mIdx)"
                                    class="absolute top-2 right-2 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-black shadow-md transition cursor-pointer"
                                    title="Delete photo"
                                >
                                    &times;
                                </button>
                                
                                <div class="absolute bottom-1 inset-x-1 bg-white/95 rounded-lg px-2 py-1 text-[10px] text-slate-600 truncate font-mono text-center border border-slate-100 shadow-2xs">
                                    <span x-text="m.name"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Hidden inputs to submit deleted media IDs -->
                <template x-for="delId in deletedMediaIds" :key="delId">
                    <input type="hidden" name="deleted_media_ids[]" :value="delId" />
                </template>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 3: PRICE, STOCK & SHIPPING INFORMATION (Image 2)          -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 3" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left: Product Image Preview (Matching Image 2) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Product Image Preview</h3>
                            <span class="px-2 py-0.5 rounded-md bg-[#0056D2] text-white text-[10px] font-black">
                                <span x-text="activeMediaList.length > 0 ? '1/' + activeMediaList.length : '0/0'"></span>
                            </span>
                        </div>

                        <!-- Main Preview Card -->
                        <div class="relative rounded-2xl border border-slate-100 bg-[#F8FAFC] aspect-square flex items-center justify-center p-4 overflow-hidden mb-3">
                            <template x-if="activeMediaList.length > 0">
                                <img :src="(activeMediaList[selectedPreviewIdx] || activeMediaList[0]).url" class="w-full h-full object-contain cursor-pointer" @click="openPreview((activeMediaList[selectedPreviewIdx] || activeMediaList[0]).url)" />
                            </template>
                            <template x-if="activeMediaList.length === 0">
                                <div class="text-center text-slate-400 cursor-pointer p-4 group" @click="triggerImageUpload()">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 group-hover:text-[#0056D2] mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-xs font-semibold block">No images added yet</span>
                                    <span class="mt-1.5 inline-flex items-center text-[11px] font-bold text-[#0056D2] bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition">+ Upload Photos</span>
                                </div>
                            </template>
                        </div>

                        <!-- Thumbnails Row -->
                        <div class="flex items-center space-x-2 overflow-x-auto pb-2">
                            <template x-for="(m, mIdx) in activeMediaList" :key="mIdx">
                                <div 
                                    @click="selectedPreviewIdx = mIdx"
                                    class="w-12 h-12 rounded-lg border overflow-hidden bg-white shrink-0 p-0.5 cursor-pointer transition"
                                    :class="selectedPreviewIdx === mIdx ? 'border-[#0056D2] ring-2 ring-blue-200 shadow-2xs' : 'border-slate-200 hover:border-slate-300'"
                                >
                                    <img :src="m.url" class="w-full h-full object-contain" />
                                </div>
                            </template>
                            <button 
                                type="button" 
                                @click="triggerImageUpload()" 
                                class="w-12 h-12 rounded-lg border border-dashed border-slate-300 hover:border-[#0056D2] hover:bg-blue-50/30 flex items-center justify-center text-slate-400 hover:text-[#0056D2] shrink-0 text-lg font-bold cursor-pointer transition"
                                title="Add another photo"
                            >
                                +
                            </button>
                        </div>

                        <div class="flex items-center space-x-2 mt-2">
                            <button 
                                type="button" 
                                @click="triggerImageUpload()"
                                class="flex-1 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-[#0056D2] flex items-center justify-center space-x-1.5 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Change / Add Images</span>
                            </button>
                            <button 
                                type="button" 
                                @click="currentStep = 2"
                                class="px-3 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600 transition cursor-pointer"
                                title="Open Full Gallery Manager"
                            >
                                Gallery &rarr;
                            </button>
                        </div>

                        <template x-if="activeMediaList.length > 0">
                            <div class="mt-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold flex items-center space-x-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                <span>Images Uploaded Successfully (<span x-text="activeMediaList.length"></span> Images)</span>
                            </div>
                        </template>
                        <template x-if="activeMediaList.length === 0">
                            <div class="mt-3 p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold flex items-center space-x-2">
                                <span class="w-4 h-4 rounded-full bg-amber-500 text-white flex items-center justify-center text-[10px]">!</span>
                                <span>Min. 1 image recommended before submitting.</span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Right: Price, Stock and Shipping Information Form (Matching Image 2) -->
                <div class="lg:col-span-8 space-y-5">
                    <!-- Price & Stock Card (No Cost Price) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">📊</span>
                            <span>Price, Stock and Shipping Information</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- MRP -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    MRP <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-xs">₹</span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        min="0.01"
                                        name="simple_mrp" 
                                        x-model="simpleMrp"
                                        @input="markDirty()"
                                        placeholder="999" 
                                        required
                                        class="w-full pl-7 pr-3 py-2.5 text-xs rounded-xl font-bold bg-white border border-slate-200 focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20"
                                    />
                                </div>
                            </div>

                            <!-- Selling Price -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Selling Price <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-xs">₹</span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        min="0.01"
                                        name="simple_selling_price" 
                                        x-model="simplePrice"
                                        @input="markDirty()"
                                        placeholder="499" 
                                        required
                                        class="w-full pl-7 pr-3 py-2.5 text-xs rounded-xl font-bold bg-white border border-slate-200 focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 text-[#0056D2]"
                                    />
                                </div>
                            </div>

                            <!-- Discount % (Auto calculated) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Discount (%)
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        readonly 
                                        :value="discountPercent"
                                        class="w-full pr-8 pl-3 py-2.5 text-xs rounded-xl font-bold bg-[#F8FAFC] border border-slate-200 text-emerald-600"
                                    />
                                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 font-bold text-xs">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Stock Quantity -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Stock Quantity <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    step="1" 
                                    min="0"
                                    name="simple_stock" 
                                    x-model="simpleStock"
                                    @input="markDirty()"
                                    placeholder="100" 
                                    required
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-bold"
                                />
                            </div>

                            <!-- Minimum Order Quantity -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Minimum Order Quantity
                                </label>
                                <input 
                                    type="number" 
                                    step="1" 
                                    min="1"
                                    value="1" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-medium"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- SKU Display -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    SKU <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    readonly 
                                    :value="simpleSku" 
                                    class="w-full p-2.5 text-xs rounded-xl font-mono bg-[#F8FAFC] border border-slate-200 text-slate-800 font-bold"
                                />
                            </div>

                            <!-- Barcode -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Barcode / EAN
                                </label>
                                <input 
                                    type="text" 
                                    name="simple_barcode" 
                                    value="{{ old('simple_barcode', $defaultVariant?->barcode ?? '') }}"
                                    placeholder="8901234567890"
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-mono"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- HSN Code -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    HSN Code
                                </label>
                                <input 
                                    type="text" 
                                    name="hsn_code" 
                                    value="{{ old('hsn_code', $product->hsn_code ?? '950300') }}"
                                    placeholder="e.g. 950300" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-mono"
                                />
                            </div>

                            <!-- GST / Tax Rate (Optional) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    GST / Tax Rate <span class="text-slate-400 font-normal">(Optional)</span>
                                </label>
                                <select 
                                    name="tax_percent" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-medium"
                                >
                                    <option value="0.00" {{ old('tax_percent', (string) ($product->tax_percent ?? '0.00')) == '0.00' ? 'selected' : '' }}>No GST / 0% GST (Optional)</option>
                                    <option value="5.00" {{ old('tax_percent', (string) $product->tax_percent) == '5.00' ? 'selected' : '' }}>5% GST</option>
                                    <option value="12.00" {{ old('tax_percent', (string) $product->tax_percent) == '12.00' ? 'selected' : '' }}>12% GST</option>
                                    <option value="18.00" {{ old('tax_percent', (string) $product->tax_percent) == '18.00' ? 'selected' : '' }}>18% GST</option>
                                    <option value="28.00" {{ old('tax_percent', (string) $product->tax_percent) == '28.00' ? 'selected' : '' }}>28% GST</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Package Details Card (Image 2) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-3">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-2 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">🚚</span>
                            <span>Package Details</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Length</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_length" value="{{ old('simple_length', $defaultVariant?->length ?? 15) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Width</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_width" value="{{ old('simple_width', $defaultVariant?->width ?? 10) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Height</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_height" value="{{ old('simple_height', $defaultVariant?->height ?? 5) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Weight</label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="simple_weight_grams" value="{{ old('simple_weight_grams', $defaultVariant?->weight_grams ?? 500) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">g</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Return & Non-Returnable Policy Selector -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm">
                                <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">🔄</span>
                                <span>Return &amp; Replacement Policy</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                  :class="policyType === 'no_returns' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'"
                                  x-text="policyType === 'no_returns' ? 'Non-Returnable' : (policyWindow + '-Day Return')"></span>
                        </div>

                        <input type="hidden" name="is_returnable" :value="policyType === 'no_returns' ? '0' : '1'">
                        <input type="hidden" name="return_window_days" :value="policyType === 'no_returns' ? 0 : policyWindow">
                        <input type="hidden" name="return_policy_type" :value="policyType">
                        <input type="hidden" name="return_shipping_paid_by" :value="shippingPaidBy">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                    @click="policyType = 'return_refund'; if (!policyWindow || Number(policyWindow) <= 0) policyWindow = {{ $adminDefaultWindow }}; markDirty()"
                                    class="p-3.5 rounded-xl border text-left transition cursor-pointer flex items-start space-x-2.5"
                                    :class="policyType !== 'no_returns' ? 'border-[#0056D2] bg-blue-50/70 ring-2 ring-[#0056D2]/15' : 'border-slate-200 bg-slate-50/60 hover:border-slate-300'">
                                <span class="text-base leading-none mt-0.5">🔄</span>
                                <div>
                                    <span class="block text-xs font-black text-slate-900">Returnable Item</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">Allow customer return/replacement within selected days.</span>
                                </div>
                            </button>

                            <button type="button"
                                    @click="policyType = 'no_returns'; markDirty()"
                                    class="p-3.5 rounded-xl border text-left transition cursor-pointer flex items-start space-x-2.5"
                                    :class="policyType === 'no_returns' ? 'border-rose-500 bg-rose-50/80 ring-2 ring-rose-500/15' : 'border-slate-200 bg-slate-50/60 hover:border-slate-300'">
                                <span class="text-base leading-none mt-0.5">🚫</span>
                                <div>
                                    <span class="block text-xs font-black text-slate-900">Non-Returnable (No Returns)</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">Final sale item (perfumes, cosmetics, innerwear, perishables).</span>
                                </div>
                            </button>
                        </div>

                        <div x-show="policyType !== 'no_returns'" class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="text-xs font-bold text-slate-700 block">Return Window Days</span>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    @foreach($adminAllowedWindows as $wDay)
                                        <button type="button"
                                                @click="policyWindow = {{ $wDay }}; markDirty()"
                                                class="px-2.5 py-1 rounded-lg text-xs font-bold border transition cursor-pointer"
                                                :class="Number(policyWindow) === {{ $wDay }} ? 'bg-[#0056D2] text-white border-[#0056D2]' : 'bg-white text-slate-700 border-slate-200 hover:bg-blue-50'">
                                            {{ $wDay }} Days
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="w-32">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Custom Days</label>
                                <input type="number" min="1" max="90" x-model.number="policyWindow" @input="markDirty()" class="w-full p-2 text-xs font-mono rounded-xl border border-slate-200 bg-white font-bold" />
                            </div>
                        </div>

                        <div x-show="policyType === 'no_returns'" x-cloak class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                            🚫 Marked as <strong>Non-Returnable</strong>: Customers will see "Non-Returnable" on the product page and cannot raise return requests.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 4: PRODUCT DESCRIPTION & LIVE PREVIEW (Image 4)           -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 4" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Product Description Form (Image 4) -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">📝</span>
                            <span>Product Description</span>
                        </div>

                        <!-- Product Title -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Product Title <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${title.length}/200`"></span>
                            </div>
                            <input 
                                type="text" 
                                x-model="title" 
                                @input="markDirty()" 
                                maxlength="200" 
                                class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium focus:border-[#0056D2]"
                            />
                        </div>

                        <!-- Short Description -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Short Description <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${shortDesc.length}/200`"></span>
                            </div>
                            <input 
                                type="text" 
                                name="short_desc" 
                                x-model="shortDesc" 
                                @input="markDirty()" 
                                maxlength="200" 
                                placeholder="A concise product highlight tagline."
                                class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium focus:border-[#0056D2]"
                            />
                        </div>

                        <!-- Full Product Description with Visual Toolbar -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Full Product Description <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${description.length}/5000`"></span>
                            </div>

                            <!-- Visual Editor Toolbar (Matching Image 4) -->
                            <div class="flex items-center space-x-1 p-2 bg-[#F8FAFC] border border-b-0 border-slate-200 rounded-t-xl text-xs text-slate-600 overflow-x-auto no-scrollbar">
                                <button type="button" class="p-1 hover:bg-white rounded font-black w-6 h-6">B</button>
                                <button type="button" class="p-1 hover:bg-white rounded italic w-6 h-6">I</button>
                                <button type="button" class="p-1 hover:bg-white rounded underline w-6 h-6">U</button>
                                <div class="h-4 w-px bg-slate-300 mx-1"></div>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px] font-mono">≡</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px]">≣</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px]">⋮≡</button>
                                <div class="h-4 w-px bg-slate-300 mx-1"></div>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">🔗</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">🖼️</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">▶️</button>
                            </div>

                            <textarea 
                                name="description" 
                                rows="6" 
                                x-model="description"
                                @input="markDirty()"
                                placeholder="Detailed description of features, materials, highlights, safety certifications..."
                                class="w-full p-3 text-xs rounded-b-xl border border-slate-200 bg-white font-sans focus:border-[#0056D2] focus:ring-0"
                            ></textarea>
                        </div>

                        <!-- Key Features & Specs Chips (Image 4) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Key Features & Highlights <span class="text-[10px] text-slate-400 font-normal">(Type feature & press Enter or Comma, or click + Add)</span>
                                </label>
                                <div class="flex flex-wrap items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/60 min-h-[46px] focus-within:border-[#0056D2] focus-within:ring-1 focus-within:ring-[#0056D2]/20 focus-within:bg-white transition">
                                    <template x-for="(feat, fIdx) in keyFeatures" :key="'kf-tag-' + fIdx">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200 shadow-2xs">
                                            <span x-text="feat"></span>
                                            <button type="button" @click="removeKeyFeature(fIdx)" class="w-4 h-4 rounded-full flex items-center justify-center hover:bg-blue-200/70 text-[#0056D2] text-xs leading-none transition cursor-pointer" title="Remove">&times;</button>
                                        </span>
                                    </template>

                                    <!-- Tag Input & Add Button -->
                                    <div class="flex-1 min-w-[220px] flex items-center gap-2">
                                        <input 
                                            type="text" 
                                            x-model="featureInput" 
                                            @keydown.enter.prevent="addKeyFeature()" 
                                            @keydown.comma.prevent="addKeyFeature()" 
                                            placeholder="Add feature (e.g. 50MP AI Camera)..." 
                                            class="flex-1 bg-transparent border-0 text-xs text-slate-800 placeholder-slate-400 focus:ring-0 p-0 font-medium"
                                        />
                                        <button 
                                            type="button" 
                                            @click="addKeyFeature()" 
                                            class="px-2.5 py-1 rounded-lg bg-[#0056D2] hover:bg-[#0044A8] text-white text-xs font-bold shadow-2xs transition cursor-pointer shrink-0"
                                        >
                                            + Add
                                        </button>
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">Press Enter or comma to add multiple key features. You can remove any feature anytime by clicking &times;.</p>

                                <!-- Hidden inputs to submit key_features[] -->
                                <template x-for="(feat, fIdx) in keyFeatures" :key="'kf-input-' + fIdx">
                                    <input type="hidden" name="key_features[]" :value="feat" />
                                </template>
                            </div>
                        </div>

                        <!-- Product Keywords / Search Tags (Step 4) -->
                        <div class="space-y-2 pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700">
                                    Product Keywords / Search Tags <span class="text-[10px] text-slate-400 font-normal">(Helps customers find this product in search &amp; Google)</span>
                                </label>
                                <span class="text-[10px] font-bold text-[#0056D2]" x-text="`${keywordTags.length} keywords`"></span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/60 min-h-[46px] focus-within:border-[#0056D2] focus-within:ring-1 focus-within:ring-[#0056D2]/20 focus-within:bg-white transition">
                                <template x-for="(kw, kIdx) in keywordTags" :key="'kw-tag-4-' + kIdx">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200 shadow-2xs">
                                        <span x-text="kw"></span>
                                        <button type="button" @click="removeKeyword(kIdx)" class="w-4 h-4 rounded-full flex items-center justify-center hover:bg-amber-200/70 text-amber-800 text-xs leading-none transition cursor-pointer" title="Remove">&times;</button>
                                    </span>
                                </template>
                                <div class="flex-1 min-w-[220px] flex items-center gap-2">
                                    <input
                                        type="text"
                                        x-model="keywordInput"
                                        @keydown.enter.prevent="addKeyword()"
                                        @keydown.comma.prevent="addKeyword()"
                                        placeholder="Add keywords (e.g. black perfume, luxury deo, men fragrance)..."
                                        class="flex-1 bg-transparent border-0 text-xs text-slate-800 placeholder-slate-400 focus:ring-0 p-0 font-medium"
                                    />
                                    <button
                                        type="button"
                                        @click="addKeyword()"
                                        class="px-2.5 py-1 rounded-lg bg-[#0056D2] hover:bg-[#0044A8] text-white text-xs font-bold shadow-2xs transition cursor-pointer shrink-0"
                                    >
                                        + Add
                                    </button>
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-400">Separate multiple keywords with commas or press Enter. Synced automatically with Step 5 SEO Keywords.</p>
                            <input type="hidden" name="keywords" :value="keywordTags.join(', ')" />
                        </div>

                        <!-- Video URL & Country of Origin (Image 4) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Video URL (YouTube/MP4)</label>
                                <input type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Country of Origin</label>
                                <select class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium">
                                    <option>India</option>
                                    <option>United States</option>
                                    <option>Germany</option>
                                    <option>Japan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Storefront Preview Card (Pixel-Perfect Image 4 Match) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-[#0056D2] font-extrabold text-xs uppercase tracking-wider">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Live Preview</span>
                        </div>

                        <!-- Storefront Card Simulation -->
                        <div class="rounded-2xl border border-slate-100 bg-[#F8FAFC] p-4 text-center">
                            <div class="h-44 flex items-center justify-center overflow-hidden mb-3">
                                <template x-if="activeMediaList.length > 0">
                                    <img :src="activeMediaList[0].url" class="max-h-full max-w-full object-contain" />
                                </template>
                                <template x-if="activeMediaList.length === 0">
                                    <div class="text-slate-300">
                                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                </template>
                            </div>

                            <h4 class="text-xs font-bold text-slate-900 line-clamp-2 text-left" x-text="title || 'Product Title on Storefront'"></h4>

                            <!-- Stars & Reviews -->
                            <div class="flex items-center space-x-1.5 mt-2 text-left">
                                <span class="text-amber-400 text-xs">★★★★★</span>
                                <span class="text-xs font-bold text-slate-800">4.5</span>
                                <span class="text-[11px] text-slate-400">(Customer Verified)</span>
                            </div>

                            <!-- Selling Price & Discount -->
                            <div class="flex items-baseline space-x-2 mt-2 text-left">
                                <span class="text-base font-black text-[#0056D2]">₹<span x-text="simplePrice || 499"></span></span>
                                <span class="text-xs text-slate-400 line-through">₹<span x-text="simpleMrp || 999"></span></span>
                                <span class="text-[10px] font-bold text-emerald-600" x-text="`${discountPercent}% OFF`"></span>
                            </div>

                            <!-- Green Check Benefits -->
                            <div class="mt-3 space-y-1.5 text-left text-xs font-semibold text-slate-700">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span>Genuine Brand Authenticity</span>
                                </div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span>Safe Packaging &amp; Fast Dispatch</span>
                                </div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span x-text="policyType === 'no_returns' ? 'Non-Returnable Final Sale' : (policyWindow + '-Day Easy Return/Exchange')"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 5: ADDITIONAL DESCRIPTION (Image 3)                       -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 5" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Category Details Summary Card (Image 3) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-3">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Category Details</h3>

                        <div class="space-y-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Category</span>
                                <span class="font-bold text-slate-800" x-text="selectedCategoryName || 'Assigned Category'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Product Name / Title</span>
                                <span class="font-bold text-slate-800 truncate block" x-text="title || 'Product Title'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Seller SKU ID</span>
                                <span class="font-mono font-bold text-[#0056D2]" x-text="simpleSku || 'OXM-001'"></span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold flex items-center justify-between">
                                <div>
                                    <span class="block">✓ Assigned Category</span>
                                    <span class="text-[10px] text-emerald-600 font-normal" x-text="selectedCategoryName || 'Assigned'"></span>
                                </div>
                                <button type="button" @click="currentStep = 1" class="text-[10px] text-[#0056D2] underline font-bold cursor-pointer">
                                    Change
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Detailed Specifications Subsections (Image 3) -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-6">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">⚙️</span>
                            <span>Additional Description &amp; Technical Attributes</span>
                        </div>

                        <!-- Dynamic Technical Specifications -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">1</span>
                                <span>Technical Specifications Matrix</span>
                            </h4>
                            
                            <template x-for="(spec, sIdx) in specifications" :key="sIdx">
                                <div class="flex items-center space-x-2">
                                    <input type="text" :name="`specifications[${sIdx}][group]`" x-model="spec.group" placeholder="Group (e.g. General)" @input="markDirty()" class="w-1/4 p-2 text-xs rounded-xl border border-slate-200 bg-white" />
                                    <input type="text" :name="`specifications[${sIdx}][key]`" x-model="spec.key" placeholder="Key (e.g. Warranty)" @input="markDirty()" class="w-1/3 p-2 text-xs rounded-xl border border-slate-200 bg-white" />
                                    <input type="text" :name="`specifications[${sIdx}][value]`" x-model="spec.value" placeholder="Value (e.g. 1 Year Warranty)" @input="markDirty()" class="w-1/2 p-2 text-xs rounded-xl border border-slate-200 bg-white" />
                                    <button type="button" @click="specifications.splice(sIdx, 1); markDirty()" class="text-rose-500 hover:text-rose-700 font-bold px-2 cursor-pointer">&times;</button>
                                </div>
                            </template>

                            <button type="button" @click="specifications.push({ group: 'General', key: '', value: '' }); markDirty()" class="px-3 py-1.5 rounded-xl border border-dashed border-slate-300 text-xs font-bold text-[#0056D2] hover:bg-blue-50 transition cursor-pointer">
                                + Add Specification Row
                            </button>
                        </div>

                        <!-- 2. Power & Details Subsection (Image 3) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">2</span>
                                <span>General &amp; Power Requirements</span>
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Powered By</label>
                                    <input type="text" placeholder="Battery / AC Power" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Rechargeable</label>
                                    <select class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                        <option>No</option>
                                        <option>Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Warranty Subsection (Image 3) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">3</span>
                                <span>Warranty &amp; Service</span>
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Domestic Warranty</label>
                                    <input type="text" placeholder="1 Year Manufacturer Warranty" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Warranty Service Type</label>
                                    <input type="text" placeholder="Carry-in to service center" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                            </div>
                        </div>

                        <!-- 4. Search Engine Optimization (SEO) -->
                        <div class="space-y-3 pt-4 border-t border-slate-100">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">4</span>
                                    <span>SEO Meta Title &amp; Description (Optional)</span>
                                </h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#0056D2]">Search Optimization</span>
                            </div>

                            <div class="grid grid-cols-1 gap-3">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label for="meta_title_edit" class="block text-[11px] font-bold text-slate-600">Meta Title</label>
                                        <span class="text-[10px] font-mono text-slate-400" x-text="(metaTitle || '').length + '/160'"></span>
                                    </div>
                                    <input type="text" id="meta_title_edit" name="meta_title" x-model="metaTitle" maxlength="160" @input="markDirty()"
                                        placeholder="Optional SEO title (defaults to product title on storefront)"
                                        class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/15" />
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label for="meta_desc_edit" class="block text-[11px] font-bold text-slate-600">Meta Description</label>
                                        <span class="text-[10px] font-mono text-slate-400" x-text="(metaDesc || '').length + '/320'"></span>
                                    </div>
                                    <textarea id="meta_desc_edit" name="meta_description" rows="3" x-model="metaDesc" maxlength="320" @input="markDirty()"
                                        placeholder="Short search snippet highlighting features, price, and warranty..."
                                        class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/15"></textarea>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[11px] font-bold text-slate-600">Product Keywords / Search Tags (Optional)</label>
                                        <span class="text-[10px] font-mono text-slate-400" x-text="keywordTags.join(', ').length + '/500'"></span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 p-2 rounded-xl border border-slate-200 bg-white min-h-[42px] focus-within:border-[#0056D2]">
                                        <template x-for="(kw, kIdx) in keywordTags" :key="'kw-tag-5-' + kIdx">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold border border-amber-200">
                                                <span x-text="kw"></span>
                                                <button type="button" @click="removeKeyword(kIdx)" class="hover:text-rose-600 font-bold cursor-pointer">&times;</button>
                                            </span>
                                        </template>
                                        <div class="flex-1 min-w-[180px] flex items-center gap-1.5">
                                            <input type="text" x-model="keywordInput" @keydown.enter.prevent="addKeyword()" @keydown.comma.prevent="addKeyword()"
                                                placeholder="Type keyword & press Enter..."
                                                class="flex-1 bg-transparent border-0 text-xs text-slate-800 placeholder-slate-400 focus:ring-0 p-0" />
                                            <button type="button" @click="addKeyword()" class="px-2 py-0.5 rounded bg-blue-50 text-[#0056D2] text-[10px] font-bold hover:bg-blue-100 cursor-pointer">+ Add</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Live Google Search Preview</div>
                                    <div class="text-xs font-semibold text-blue-700 truncate" x-text="metaTitle || (title ? title + ' | {{ setting('name', 'OneStall') }}' : 'Product Title | {{ setting('name', 'OneStall') }}')"></div>
                                    <div class="text-[11px] text-slate-500 line-clamp-2" x-text="metaDesc || 'Meta description will auto-summarize your product description if left blank.'"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 6: VARIANT ADDITION (MATRIX BUILDER)                       -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 6" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Product Variations &amp; SKU Matrix</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Manage single SKU standalone item or multi-attribute variant combinations.</p>
                    </div>

                    <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200 text-xs font-bold">
                        <span class="px-4 py-1.5 rounded-lg bg-[#0056D2] text-white shadow-xs uppercase">
                            {{ $product->product_type->value }} Product
                        </span>
                    </div>
                </div>

                <input type="hidden" name="product_type" value="{{ $product->product_type->value }}" />

                <!-- Simple Product Notification -->
                @if($product->product_type->value === 'simple')
                    <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 text-slate-800 text-xs space-y-2">
                        <div class="font-extrabold text-[#0056D2] flex items-center space-x-1.5">
                            <span>✓</span>
                            <span>Simple Product Selected</span>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            This item uses the single primary SKU, pricing, and stock details configured in <strong>Step 3 (Price, Stock &amp; Shipping Info)</strong>.
                            You do not need to create variant combinations. You can save your changes directly!
                        </p>
                    </div>
                @else
                    <!-- Variable Product Matrix -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Configured Variations</span>
                            <button type="button" @click="variants.push({ name: `${title || 'Product'} - Variant ${variants.length + 1}`, attributes: {}, sku: `${(simpleSku || 'VAR')}-${variants.length + 1}`, mrp: simpleMrp || 999, selling_price: simplePrice || 499, stock: 50, weight_grams: 500, is_active: true }); markDirty()" class="px-3 py-1 rounded-lg bg-blue-50 text-[#0056D2] text-xs font-bold hover:bg-blue-100 transition cursor-pointer">
                                + Add Variant Row
                            </button>
                        </div>
                        <div class="overflow-x-auto border border-slate-200 rounded-xl shadow-2xs">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F8FAFC] text-[10px] uppercase font-bold text-slate-500">
                                    <tr>
                                        <th class="p-3">Variant Combination</th>
                                        <th class="p-3">SKU *</th>
                                        <th class="p-3">MRP (₹) *</th>
                                        <th class="p-3">Selling Price (₹) *</th>
                                        <th class="p-3">Stock Units</th>
                                        <th class="p-3">Weight (g)</th>
                                        <th class="p-3 text-center">Active</th>
                                        <th class="p-3 text-right">Delete</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(v, vIdx) in variants" :key="vIdx">
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="p-3 font-bold text-slate-900 whitespace-nowrap">
                                                <span x-text="v.name"></span>
                                                <input type="hidden" :name="`variants[${vIdx}][id]`" :value="v.id" />
                                                <input type="hidden" :name="`variants[${vIdx}][name]`" :value="v.name" />
                                                <input type="hidden" :name="`variants[${vIdx}][attributes]`" :value="JSON.stringify(v.attributes)" />
                                            </td>
                                            <td class="p-3">
                                                <input type="text" :name="`variants[${vIdx}][sku]`" x-model="v.sku" required class="w-28 p-1.5 text-xs font-mono uppercase rounded-lg border border-slate-200 bg-white" />
                                            </td>
                                            <td class="p-3">
                                                <input type="number" step="0.01" :name="`variants[${vIdx}][mrp]`" x-model="v.mrp" required class="w-20 p-1.5 text-xs font-mono rounded-lg border border-slate-200 bg-white" />
                                            </td>
                                            <td class="p-3">
                                                <input type="number" step="0.01" :name="`variants[${vIdx}][selling_price]`" x-model="v.selling_price" required class="w-20 p-1.5 text-xs font-mono rounded-lg border border-slate-200 bg-white text-[#0056D2] font-bold" />
                                            </td>
                                            <td class="p-3">
                                                <input type="number" step="1" :name="`variants[${vIdx}][stock]`" x-model="v.stock" class="w-16 p-1.5 text-xs font-mono rounded-lg border border-slate-200 bg-white" />
                                            </td>
                                            <td class="p-3">
                                                <input type="number" step="1" :name="`variants[${vIdx}][weight_grams]`" x-model="v.weight_grams" class="w-16 p-1.5 text-xs font-mono rounded-lg border border-slate-200 bg-white" />
                                            </td>
                                            <td class="p-3 text-center">
                                                <input type="checkbox" :name="`variants[${vIdx}][is_active]`" value="1" x-model="v.is_active" @change="markDirty()" class="rounded text-[#0056D2] focus:ring-[#0056D2]" />
                                            </td>
                                            <td class="p-3 text-right">
                                                <button type="button" @click="variants.splice(vIdx, 1); markDirty()" class="text-rose-500 hover:text-rose-700 font-bold px-2 cursor-pointer">&times;</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Hidden standard feature flags (SEO inputs are in Step 5) -->
        <input type="hidden" name="is_cod_allowed" value="1" />

        <!-- Selling Channel Selection (E-Commerce vs Quick Commerce vs Both) -->
        <div class="mt-4 p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <div>
                <h4 class="text-xs font-black text-slate-900 flex items-center space-x-1.5">
                    <span>🚀</span>
                    <span>Selling Channel (Where Do You Want to Sell This Product?)</span>
                </h4>
                <p class="text-[11px] text-slate-600 mt-0.5">
                    Choose whether to sell on Pan-India E-Commerce, 10-25 Min Quick Commerce, or both channels simultaneously.
                </p>
            </div>
            @php
                $selectedProductChannel = old('selling_channel', $product->effectiveSellingChannel()->value);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach(\App\Enums\SellingChannel::cases() as $channelOption)
                    <label class="p-3.5 rounded-xl border border-slate-200 bg-white flex items-start space-x-2.5 cursor-pointer hover:border-[#0056D2] transition has-[:checked]:border-[#0056D2] has-[:checked]:bg-blue-50/70 has-[:checked]:ring-2 has-[:checked]:ring-[#0056D2]/15">
                        <input
                            type="radio"
                            name="selling_channel"
                            value="{{ $channelOption->value }}"
                            {{ $selectedProductChannel === $channelOption->value ? 'checked' : '' }}
                            class="mt-0.5 border-slate-300 text-[#0056D2] focus:ring-[#0056D2]"
                        />
                        <div>
                            <span class="block text-xs font-black text-slate-900">
                                @if($channelOption === \App\Enums\SellingChannel::ECOMMERCE)
                                    📦 E-Commerce Only
                                @elseif($channelOption === \App\Enums\SellingChannel::QUICK_COMMERCE)
                                    ⚡ Quick Commerce Only
                                @else
                                    🚀 Both (E-Commerce &amp; Quick Commerce)
                                @endif
                            </span>
                            <span class="block text-[11px] text-slate-500 mt-0.5">{{ $channelOption->description() }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
        <!-- Dedicated Picker Input for file browsing (cleared after each pick without clearing form data) -->
        <input type="file" id="picker-media-input" multiple accept="image/jpeg,image/png,image/webp,video/mp4" @change="handleFileSelect($event)" class="hidden" />
        <!-- Form Payload Holder (synced from Alpine mediaFiles on change & before submit) -->
        <input type="file" id="product-media-input" name="media[]" multiple accept="image/jpeg,image/png,image/webp,video/mp4" class="hidden" />

        <!-- ============================================================== -->
        <!-- BOTTOM STICKY ACTION BAR (Pixel-Perfect Reference Match)       -->
        <!-- ============================================================== -->
        <div class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 py-3 px-3 sm:px-8 shadow-lg">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
                <!-- Left: Previous / Save & Go Back Button -->
                <div>
                    <button 
                        type="button" 
                        x-show="currentStep > 1"
                        @click="prevStep()"
                        class="px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center space-x-1 cursor-pointer"
                    >
                        <span>&larr; <span class="hidden sm:inline">Save &amp; </span>Go Back</span>
                    </button>
                    <a 
                        href="{{ route('seller.products.index') }}" 
                        x-show="currentStep === 1"
                        class="px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition inline-flex items-center space-x-1"
                    >
                        <span>&larr; <span class="hidden sm:inline">Back to </span>Catalogue</span>
                    </a>
                </div>

                <!-- Right: Save as Draft, Preview Listing, Save & Next / Submit for Approval -->
                <div class="flex items-center space-x-2 sm:space-x-3 shrink-0">
                    <!-- Save as Draft (White button with blue border/text) -->
                    @if(in_array($product->status->value, ['draft', 'rejected'], true))
                        <button 
                            type="button" 
                            @click="submitForm('save_draft')"
                            :disabled="isSubmitting"
                            class="px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-[#0056D2] bg-white hover:bg-blue-50 text-[#0056D2] text-xs font-bold transition flex items-center space-x-1.5 cursor-pointer shadow-2xs"
                        >
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span class="hidden sm:inline">Save as Draft</span>
                            <span class="sm:hidden">Draft</span>
                        </button>
                    @endif

                    <!-- Preview Listing -->
                    <button 
                        type="button" 
                        @click="currentStep = 4"
                        class="px-4 py-2.5 rounded-xl border border-[#0056D2] bg-white hover:bg-blue-50 text-[#0056D2] text-xs font-bold transition hidden sm:flex items-center space-x-1.5 cursor-pointer shadow-2xs"
                    >
                        <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Preview Listing</span>
                    </button>

                    <!-- Next Step Button (when step < 6) -->
                    <button 
                        type="button" 
                        x-show="currentStep < 6"
                        @click="nextStep()"
                        class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] active:scale-95 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition cursor-pointer flex items-center space-x-1.5 sm:space-x-2"
                    >
                        <span>Save &amp; Next &rarr;</span>
                    </button>

                    <!-- Save Changes / Submit Button (when step === 6) -->
                    <div x-show="currentStep >= 6">
                        @if(in_array($product->status->value, ['draft', 'rejected'], true))
                            <button 
                                type="button" 
                                @click="submitForm('submit_review')"
                                :disabled="isSubmitting"
                                class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 active:scale-95 text-white text-xs font-bold shadow-md transition cursor-pointer flex items-center space-x-1.5 sm:space-x-2"
                            >
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                <span>Submit for QC Review</span>
                            </button>
                        @else
                            <button 
                                type="button" 
                                @click="submitForm('save_changes')"
                                :disabled="isSubmitting"
                                class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] active:scale-95 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition cursor-pointer flex items-center space-x-1.5 sm:space-x-2"
                            >
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Save Changes</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Image Lightbox Modal -->
    <div 
        x-show="previewModalUrl" 
        @click="closePreview()" 
        x-cloak 
        class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 transition-all"
    >
        <div class="relative max-w-3xl max-h-[90vh] bg-white rounded-3xl overflow-hidden shadow-2xl p-2" @click.stop>
            <button 
                type="button" 
                @click="closePreview()" 
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center text-base font-bold shadow-md cursor-pointer z-10"
            >
                &times;
            </button>
            <img :src="previewModalUrl" class="w-full max-h-[80vh] object-contain rounded-2xl" alt="Product Preview" />
        </div>
    </div>
</div>

<script>
function sellerProductWizard(config) {
    return {
        isEdit: true,
        currentStep: config.initialStep || 1,
        isDirty: false,
        isSubmitting: false,
        isDragging: false,
        productType: config.productType || 'simple',
        title: config.title || '',
        shortDesc: config.shortDesc || '',
        description: config.description || '',
        selectedCategoryId: config.categoryId || '',
        selectedCategoryName: '',
        selectedCategoryPath: '',
        selectedCategoryImg: '',
        categorySearch: '',
        brandId: config.brandId || '',
        metaTitle: config.metaTitle || '',
        metaDesc: config.metaDesc || '',
        submitAction: 'save_changes',
        simpleSku: config.initialSku || '',
        simpleMrp: (config.initialMrp !== undefined && config.initialMrp !== null && config.initialMrp !== '') ? config.initialMrp : '',
        simplePrice: (config.initialPrice !== undefined && config.initialPrice !== null && config.initialPrice !== '') ? config.initialPrice : '',
        simpleStock: (config.initialStock !== undefined && config.initialStock !== null && config.initialStock !== '') ? config.initialStock : '',
        policyType: config.policyType || 'return_refund',
        policyWindow: config.policyWindow !== undefined ? config.policyWindow : 7,
        shippingPaidBy: config.shippingPaidBy || 'seller',
        skuAvailable: true,
        skuMessage: '',
        stepErrors: {},

        // Existing and new media management
        existingMedia: config.initialExistingMedia || [],
        deletedMediaIds: [],
        mediaFiles: [], // new uploads
        selectedPreviewIdx: 0,
        previewModalUrl: null,

        triggerImageUpload() {
            const picker = document.getElementById('picker-media-input');
            if (picker) {
                picker.click();
            } else {
                const input = document.getElementById('product-media-input');
                if (input) input.click();
            }
        },

        get activeMediaList() {
            const existingFiltered = this.existingMedia.filter(m => !this.deletedMediaIds.includes(m.id));
            return [...existingFiltered, ...this.mediaFiles];
        },

        variants: config.initialVariants || [],
        specifications: config.initialSpecs || [],
        keyFeatures: Array.isArray(config.initialKeyFeatures) ? [...config.initialKeyFeatures] : [],
        featureInput: '',
        keywordTags: String(config.initialKeywords || '').split(',').map(s => s.trim()).filter(Boolean),
        keywordInput: '',

        addKeyword() {
            const raw = (this.keywordInput || '').trim();
            if (!raw) return;
            raw.split(',').map(s => s.trim()).filter(Boolean).forEach(item => {
                if (!this.keywordTags.includes(item)) {
                    this.keywordTags.push(item);
                }
            });
            this.keywordInput = '';
            this.markDirty();
        },

        removeKeyword(idx) {
            this.keywordTags.splice(idx, 1);
            this.markDirty();
        },

        addKeyFeature() {
            const raw = (this.featureInput || '').trim();
            if (!raw) return;
            const items = raw.split(',').map(s => s.trim()).filter(Boolean);
            items.forEach(item => {
                if (!this.keyFeatures.includes(item)) {
                    this.keyFeatures.push(item);
                }
            });
            this.featureInput = '';
            this.markDirty();
        },

        removeKeyFeature(idx) {
            this.keyFeatures.splice(idx, 1);
            this.markDirty();
        },

        validateStep(step) {
            this.stepErrors = {};

            if (step === 1) {
                if (!this.selectedCategoryId) {
                    this.stepErrors.category = 'Please select a Category and Subcategory on the left.';
                }
                if (!this.title || !this.title.trim()) {
                    this.stepErrors.title = 'Product Name / Title is required.';
                }
                if (!this.simpleSku || !this.simpleSku.trim()) {
                    this.stepErrors.sku = 'Seller SKU ID is required.';
                }
                return Object.keys(this.stepErrors).length === 0;
            }

            if (step === 3) {
                if (this.productType === 'simple') {
                    if (!this.simpleMrp || Number(this.simpleMrp) <= 0) {
                        this.stepErrors.mrp = 'Please enter a valid MRP.';
                    }
                    if (!this.simplePrice || Number(this.simplePrice) <= 0) {
                        this.stepErrors.price = 'Please enter a valid Selling Price.';
                    }
                    if (Number(this.simplePrice) > Number(this.simpleMrp)) {
                        this.stepErrors.price = 'Selling Price cannot be greater than MRP.';
                    }
                }
                return Object.keys(this.stepErrors).length === 0;
            }

            return true;
        },

        init() {
            if (this.selectedCategoryId) {
                const flatList = @js($categories);
                const found = flatList.find(c => String(c.id) === String(this.selectedCategoryId));
                if (found) {
                    this.selectedCategoryName = found.name;
                    this.selectedCategoryPath = (found.path || found.name).replace(/&rarr;/g, '>').replace(/<[^>]*>/g, '');
                    if (found.image_url) this.selectedCategoryImg = found.image_url;
                }
            }

            window.addEventListener('beforeunload', (e) => {
                if (this.isDirty && !this.isSubmitting) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        },

        goToStep(step) {
            if (step > this.currentStep) {
                for (let s = this.currentStep; s < step; s++) {
                    if (!this.validateStep(s)) {
                        this.$nextTick(() => {
                            const firstErr = document.querySelector('.border-rose-500, .bg-rose-50');
                            if (firstErr) {
                                firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        });
                        return;
                    }
                }
            }
            this.currentStep = step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        nextStep() {
            if (!this.validateStep(this.currentStep)) {
                this.$nextTick(() => {
                    const firstErr = document.querySelector('.border-rose-500, .bg-rose-50');
                    if (firstErr) {
                        firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
                return;
            }
            if (this.currentStep < 6) {
                this.currentStep++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        selectCategory(id, name, path, imageUrl) {
            this.selectedCategoryId = id;
            this.selectedCategoryName = name;
            this.selectedCategoryPath = path;
            if (imageUrl) this.selectedCategoryImg = imageUrl;
            delete this.stepErrors.category;
            this.markDirty();
        },

        markDirty() {
            this.isDirty = true;
        },

        get discountPercent() {
            const mrp = Number(this.simpleMrp) || 0;
            const price = Number(this.simplePrice) || 0;
            if (mrp > 0 && price > 0 && price < mrp) {
                return Math.round(((mrp - price) / mrp) * 100);
            }
            return 0;
        },

        openPreview(url) {
            this.previewModalUrl = url;
        },

        closePreview() {
            this.previewModalUrl = null;
        },

        async handleFileSelect(event) {
            const files = Array.from(event.target.files || []);
            if (files.length > 0) {
                await this.addFiles(files);
            }
            try { event.target.value = ''; } catch(e) {}
        },

        async handleDrop(event) {
            const files = Array.from(event.dataTransfer?.files || []);
            if (files.length > 0) {
                await this.addFiles(files);
            }
        },

        async addFiles(newFiles) {
            const updated = [...this.mediaFiles];
            for (const file of newFiles) {
                // Clone OS/mobile content-URI file into stable RAM-backed File so Chrome never throws ERR_UPLOAD_FILE_CHANGED on multi-step submit
                let stableFile = file;
                try {
                    const buf = await file.arrayBuffer();
                    stableFile = new File([buf], file.name, {
                        type: file.type || 'application/octet-stream',
                        lastModified: Date.now()
                    });
                } catch (e) {}

                const isVideo = stableFile.type.startsWith('video/');
                const url = URL.createObjectURL(stableFile);
                updated.push({
                    file: stableFile,
                    url: url,
                    name: stableFile.name,
                    size: (stableFile.size / 1024 / 1024).toFixed(2) + ' MB',
                    isVideo: isVideo,
                    isExisting: false
                });
            }
            this.mediaFiles = updated;
            this.selectedPreviewIdx = 0;
            this.syncFileInput();
            this.markDirty();
        },

        removeOrDeleteMedia(mediaItem, index) {
            if (mediaItem.isExisting) {
                this.deletedMediaIds = [...this.deletedMediaIds, mediaItem.id];
            } else {
                const newIdx = this.mediaFiles.findIndex(m => m === mediaItem);
                if (newIdx > -1) {
                    if (this.mediaFiles[newIdx].url) {
                        URL.revokeObjectURL(this.mediaFiles[newIdx].url);
                    }
                    this.mediaFiles = this.mediaFiles.filter((_, i) => i !== newIdx);
                    this.syncFileInput();
                }
            }
            if (this.selectedPreviewIdx >= this.activeMediaList.length) {
                this.selectedPreviewIdx = Math.max(0, this.activeMediaList.length - 1);
            }
            this.markDirty();
        },

        syncFileInput() {
            const input = document.getElementById('product-media-input');
            if (!input) return;
            try {
                const dt = new DataTransfer();
                this.mediaFiles.forEach(item => {
                    if (item.file) dt.items.add(item.file);
                });
                input.files = dt.files;
            } catch (err) {}
        },

        suggestSkuAction() {
            const base = (this.title || 'OXM').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 4) || 'OXM';
            const rand = Math.floor(100 + Math.random() * 900);
            this.simpleSku = `${base}-${rand}`;
            this.markDirty();
            this.checkSkuLive();
        },

        async checkSkuLive() {
            if (!this.simpleSku) {
                this.skuMessage = '';
                return;
            }
            try {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const res = await fetch(config.checkSkuUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
                    },
                    body: JSON.stringify({ sku: this.simpleSku })
                });
                if (res.ok) {
                    const data = await res.json();
                    this.skuAvailable = data.available;
                    this.skuMessage = data.message;
                }
            } catch (e) {}
        },

        submitForm(action) {
            this.submitAction = action;
            const actionInput = document.getElementById('submit-action-input-edit');
            if (actionInput) {
                actionInput.value = action;
            }

            // Sync category ID from component input if available
            const catHidden = document.getElementById('selected-category-input') || document.querySelector('input[name="category_id"]');
            if (catHidden && catHidden.value) {
                this.selectedCategoryId = catHidden.value;
            }

            // If submitting for approval, validate all steps first and navigate to the invalid step if any!
            if (action === 'submit_review') {
                for (let s = 1; s <= 6; s++) {
                    if (!this.validateStep(s)) {
                        this.currentStep = s;
                        this.$nextTick(() => {
                            const firstErr = document.querySelector('.border-rose-500, .bg-rose-50, .text-rose-600');
                            if (firstErr) {
                                firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        });
                        return;
                    }
                }
            }

            this.addKeyword();
            this.addKeyFeature();
            this.syncFileInput();
            this.isSubmitting = true;

            const form = document.getElementById('product-form');
            if (form) {
                form.submit();
            }
        },

        handleFormSubmit(event) {
            this.addKeyword();
            this.addKeyFeature();
            const actionInput = document.getElementById('submit-action-input-edit');
            if (actionInput && this.submitAction) {
                actionInput.value = this.submitAction;
            }
            this.syncFileInput();
            this.isSubmitting = true;
            return true;
        }
    };
}
</script>
@endsection
