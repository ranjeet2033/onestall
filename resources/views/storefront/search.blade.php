@extends('layouts.storefront')

@section('content')
<div class="max-w-[1520px] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 py-5 space-y-6">

    <!-- Top Search Header & Typo Tolerance -->
    <div class="space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    @if($query)
                        Search results for "<span class="text-blue-600">{{ $query }}</span>"
                    @else
                        Explore {{ setting('name', 'OneStall') }} Catalog
                    @endif
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Showing {{ $results->total() }} results across {{ setting('name', 'OneStall') }} network
                </p>
            </div>

            <!-- Tabs: Products / Brands -->
            <div class="flex items-center p-1 bg-slate-100 rounded-2xl border border-slate-200 self-stretch sm:self-auto text-xs font-bold overflow-x-auto no-scrollbar">
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'products', 'page' => 1]) }}"
                   class="flex-1 sm:flex-none text-center px-3 sm:px-4 py-2 rounded-xl transition whitespace-nowrap {{ $tab !== 'brands' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Products ({{ $tab !== 'brands' ? $results->total() : '•' }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'brands', 'page' => 1]) }}"
                   class="flex-1 sm:flex-none text-center px-3 sm:px-4 py-2 rounded-xl transition whitespace-nowrap {{ $tab === 'brands' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Official Brands ({{ $tab === 'brands' ? $results->total() : '•' }})
                </a>
            </div>
        </div>

        <!-- Typo Correction Suggestion ("Did you mean?") -->
        @if(!empty($corrections['suggested_query']) && strtolower($corrections['suggested_query']) !== strtolower($query))
            <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-slate-800 flex items-center space-x-2">
                <span class="text-amber-600 font-bold">Did you mean:</span>
                <a href="{{ request()->fullUrlWithQuery(['q' => $corrections['suggested_query']]) }}" class="font-bold text-blue-600 hover:underline">
                    {{ $corrections['suggested_query'] }}
                </a>
            </div>
        @endif
    </div>

    <!-- Main Layout with Filters Sidebar & Product/Store/Brand Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start" x-data="{ mobileFilterOpen: false }">

        <!-- Mobile Filter Button Trigger -->
        <div class="lg:hidden flex items-center justify-between">
            <button type="button"
                    @click="mobileFilterOpen = !mobileFilterOpen"
                    class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 flex items-center space-x-2 shadow-sm">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span>Filter & Refine</span>
                @if(count($appliedChips) > 0)
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[10px] flex items-center justify-center font-bold">
                        {{ count($appliedChips) }}
                    </span>
                @endif
            </button>

            <!-- Sorting Dropdown (Mobile) -->
            <form method="GET" action="{{ url()->current() }}" class="flex items-center space-x-2">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    @if(is_array($v))
                        @foreach($v as $subV)
                            <input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <select name="sort" onchange="this.form.submit()" class="text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl py-2 pl-3 pr-8 focus:ring-blue-600">
                    <option value="relevance" {{ $sort === 'relevance' ? 'selected' : '' }}>Relevance</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="discount_desc" {{ $sort === 'discount_desc' ? 'selected' : '' }}>Top Discount</option>
                    <option value="rating_desc" {{ $sort === 'rating_desc' ? 'selected' : '' }}>Customer Rating</option>
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                </select>
            </form>
        </div>

        <!-- Filter Sidebar -->
        <aside :class="mobileFilterOpen ? 'fixed inset-0 z-50 bg-white p-6 overflow-y-auto' : 'hidden lg:block'"
               class="bg-white rounded-3xl border border-slate-200/80 p-5 space-y-6 shadow-sm">

            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filters</span>
                    @if(count($appliedChips) > 0)
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                            {{ count($appliedChips) }}
                        </span>
                    @endif
                </h3>

                <div class="flex items-center space-x-2">
                    @if(count($appliedChips) > 0)
                        <a href="{{ request()->url() }}?q={{ urlencode($query) }}&tab={{ $tab }}" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2 py-0.5 rounded-md border border-rose-200 transition">
                            Reset All
                        </a>
                    @endif
                    <button type="button" @click="mobileFilterOpen = false" class="lg:hidden p-1 text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="space-y-6 text-xs">
                <input type="hidden" name="q" value="{{ $query }}">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <!-- Delivery Speed -->
                <div class="space-y-2">
                    <h4 class="font-bold text-slate-900 text-xs">Delivery Speed</h4>
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="radio" name="delivery_type" value="" {{ empty($filters['delivery_type']) ? 'checked' : '' }} onchange="this.form.submit()" class="text-blue-600 focus:ring-0">
                        <span class="text-slate-600">All Delivery Speeds</span>
                    </label>
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="radio" name="delivery_type" value="quick" {{ $filters['delivery_type'] === 'quick' ? 'checked' : '' }} onchange="this.form.submit()" class="text-blue-600 focus:ring-0">
                        <span class="font-extrabold text-amber-600 flex items-center">
                            <span>⚡ 15-30 Min Quick</span>
                        </span>
                    </label>
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="radio" name="delivery_type" value="pickup" {{ $filters['delivery_type'] === 'pickup' ? 'checked' : '' }} onchange="this.form.submit()" class="text-blue-600 focus:ring-0">
                        <span class="text-slate-700">🛍️ Store Pickup</span>
                    </label>
                    <label class="flex items-center space-x-2.5 cursor-pointer">
                        <input type="radio" name="delivery_type" value="standard" {{ $filters['delivery_type'] === 'standard' ? 'checked' : '' }} onchange="this.form.submit()" class="text-blue-600 focus:ring-0">
                        <span class="text-slate-700">📦 Standard Shipping</span>
                    </label>
                </div>

                <!-- Availability Toggle -->
                <div class="pt-3 border-t border-slate-100">
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="font-bold text-slate-900">In Stock Only</span>
                        <input type="checkbox" name="in_stock" value="1" {{ !empty($filters['in_stock']) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-blue-600 focus:ring-blue-500 h-4 w-4">
                    </label>
                </div>

                <!-- Price Range -->
                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <h4 class="font-bold text-slate-900 text-xs">Price Range (₹)</h4>
                    <div class="flex items-center space-x-2">
                        <input type="number" name="price_min" value="{{ $filters['price_min'] ?? '' }}" placeholder="Min" class="w-full text-xs p-2 rounded-xl border border-slate-200 focus:ring-blue-500">
                        <span class="text-slate-400">-</span>
                        <input type="number" name="price_max" value="{{ $filters['price_max'] ?? '' }}" placeholder="Max" class="w-full text-xs p-2 rounded-xl border border-slate-200 focus:ring-blue-500">
                        <button type="submit" class="px-3 py-2 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition">Go</button>
                    </div>
                </div>

                <!-- Brands Filter -->
                @if(isset($facets['brands']) && $facets['brands']->isNotEmpty())
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <h4 class="font-bold text-slate-900 text-xs">Brands</h4>
                        <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                            @foreach($facets['brands'] as $b)
                                <label class="flex items-center justify-between text-slate-600 hover:text-slate-900 cursor-pointer">
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="brands[]" value="{{ $b->slug }}"
                                               {{ in_array($b->slug, (array) ($filters['brands'] ?? []), true) ? 'checked' : '' }}
                                               onchange="this.form.submit()"
                                               class="rounded text-blue-600 focus:ring-blue-500 h-3.5 w-3.5">
                                        <span class="truncate max-w-[140px]">{{ $b->name }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400">{{ $b->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Categories Filter -->
                @if(isset($facets['categories']) && $facets['categories']->isNotEmpty())
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <h4 class="font-bold text-slate-900 text-xs">Categories</h4>
                        <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                            @foreach($facets['categories'] as $c)
                                <label class="flex items-center justify-between text-slate-600 hover:text-slate-900 cursor-pointer">
                                    <div class="flex items-center space-x-2">
                                        <input type="radio" name="category" value="{{ $c->slug }}"
                                               {{ ($filters['category'] ?? '') === $c->slug ? 'checked' : '' }}
                                               onchange="this.form.submit()"
                                               class="text-blue-600 focus:ring-0 h-3.5 w-3.5">
                                        <span class="truncate max-w-[140px]">{{ $c->name }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400">{{ $c->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                        Apply Filters
                    </button>
                    @if(count($appliedChips) > 0)
                        <a href="{{ request()->url() }}?q={{ urlencode($query) }}&tab={{ $tab }}"
                           class="py-2.5 px-3 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs transition text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </aside>

        <!-- Main Results Grid -->
        <main class="lg:col-span-3 space-y-5">

            <!-- Applied Filter Chips & Sorting Header (Desktop) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <!-- Applied Filter Chips -->
                <div class="flex flex-wrap items-center gap-1.5 flex-1">
                    @forelse($appliedChips as $chip)
                        <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shadow-2xs">
                            <span>{{ $chip['label'] }}</span>
                            <a href="{{ $chip['remove_url'] }}" class="text-blue-500 hover:text-blue-900 ml-1 font-black" title="Remove filter">&times;</a>
                        </span>
                    @empty
                        <span class="text-xs text-slate-400 font-medium">All active filters applied</span>
                    @endforelse

                    @if(count($appliedChips) > 0)
                        <a href="{{ request()->url() }}?q={{ urlencode($query) }}&tab={{ $tab }}" class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded-full border border-rose-200 transition ml-1">
                            <span>↺</span>
                            <span>Reset All Filters</span>
                        </a>
                    @endif
                </div>

                <!-- Desktop Sort Selector -->
                <div class="hidden sm:flex items-center space-x-2 flex-shrink-0">
                    <span class="text-xs font-medium text-slate-500">Sort by:</span>
                    <form method="GET" action="{{ url()->current() }}">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $subV)
                                    <input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="text-xs font-bold text-slate-800 bg-white border border-slate-200 rounded-xl py-1.5 pl-3 pr-8 focus:ring-blue-600 cursor-pointer shadow-2xs">
                            <option value="relevance" {{ $sort === 'relevance' ? 'selected' : '' }}>Relevance & Nearby</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="discount_desc" {{ $sort === 'discount_desc' ? 'selected' : '' }}>Top Discount</option>
                            <option value="rating_desc" {{ $sort === 'rating_desc' ? 'selected' : '' }}>Customer Rating</option>
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Tab 1: Products Grid -->
            @if($tab === 'products')
                @if($results->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                        @foreach($results as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-6">
                        {{ $results->links() }}
                    </div>
                @else
                    <div class="p-12 text-center bg-white rounded-3xl border border-slate-200 space-y-3">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mx-auto text-2xl">
                            🔍
                        </div>
                        <h3 class="text-base font-bold text-slate-900">No products match your search</h3>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">Try checking your spelling, removing filters, or browsing our popular categories.</p>
                        <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-md">
                            Browse All Categories
                        </a>
                    </div>
                @endif
            @endif

            <!-- Tab 2: Brands Grid -->
            @if($tab === 'brands')
                @if($results->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                        @foreach($results as $brand)
                            <a href="{{ route('brand.show', $brand->slug) }}" class="p-4 rounded-3xl bg-white border border-slate-200 hover:border-indigo-400 hover:shadow-md transition text-center flex flex-col items-center justify-between">
                                <div class="w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center p-2 mb-2 overflow-hidden">
                                    @if($brand->logo_url)
                                        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="w-full h-full object-contain" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                        <span style="display:none;" class="text-xl font-black text-blue-600">{{ substr($brand->name, 0, 2) }}</span>
                                    @else
                                        <span class="text-xl font-black text-blue-600">{{ substr($brand->name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center space-x-1">
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $brand->name }}</span>
                                    @if($brand->is_verified)
                                        <span class="text-blue-500">✓</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 mt-1">{{ $brand->products_count }} Products</span>
                            </a>
                        @endforeach
                    </div>
                    <div class="pt-6">
                        {{ $results->links() }}
                    </div>
                @else
                    <div class="p-12 text-center bg-white rounded-3xl border border-slate-200">
                        <p class="text-sm font-bold text-slate-800">No brands found matching your search</p>
                    </div>
                @endif
            @endif

        </main>
    </div>

</div>
@endsection
