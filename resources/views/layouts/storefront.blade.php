<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta, OpenGraph, Canonical, Webmaster & JSON-LD (Blueprint Section 32) -->
    <x-seo-head 
        :meta="$seoMeta ?? null" 
        :type="$seoType ?? 'website'" 
        :model="$seoModel ?? null" 
        :overrides="$seoOverrides ?? (isset($title) ? ['title' => $title] : [])" 
        :paginator="$seoPaginator ?? null" 
    />

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Base URL & Global App Config for Dynamic Subfolder & Domain Support -->
    <meta name="base-url" content="{{ url('/') }}">
    <script>
        window.appConfig = {
            baseUrl: @json(url('/')),
            apiUrl: @json(url('/api/storefront')),
            csrfToken: @json(csrf_token())
        };
        window.apiUrl = function(endpoint) {
            var base = (window.appConfig && window.appConfig.baseUrl) ? window.appConfig.baseUrl : '';
            if (endpoint.startsWith('http://') || endpoint.startsWith('https://')) return endpoint;
            if (!endpoint.startsWith('/')) endpoint = '/' + endpoint;
            return base + endpoint;
        };
    </script>

    <!-- Preconnect Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @php
        $manifestPath = public_path('build/manifest.json');
        $buildCss = null;
        $buildJs = null;
        if (file_exists($manifestPath)) {
            $manifestData = json_decode(file_get_contents($manifestPath), true);
            $buildCss = $manifestData['resources/css/app.css']['file'] ?? null;
            $buildJs = $manifestData['resources/js/app.js']['file'] ?? null;
        }
    @endphp

    @if($buildCss)
        <link rel="stylesheet" href="{{ asset('build/' . $buildCss) }}">
    @endif
    @if($buildJs)
        <script type="module" src="{{ asset('build/' . $buildJs) }}"></script>
    @endif

    <!-- Tailwind CSS with OneStall Royal Blue Brand System -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            300: '#93C5FD',
                            400: '#60A5FA',
                            500: '#2563EB',
                            600: '#0056D2',
                            700: '#0044A8',
                            800: '#1E40AF',
                            900: '#1E3A8A',
                            950: '#172554',
                        }
                    }
                }
            }
        };
    </script>
    @if(!$buildJs)
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif

    <!-- Global SVG Safety Dimensions & Dropdown Styles -->
    <style>
        [x-cloak] { display: none !important; }
        svg { display: inline-block; vertical-align: middle; }
        svg:not([width]) { max-width: 100%; }
        svg.w-3 { width: 0.75rem !important; height: 0.75rem !important; }
        svg.w-3\.5 { width: 0.875rem !important; height: 0.875rem !important; }
        svg.w-4 { width: 1rem !important; height: 1rem !important; }
        svg.w-5 { width: 1.25rem !important; height: 1.25rem !important; }
        svg.w-6 { width: 1.5rem !important; height: 1.5rem !important; }
        svg.w-7 { width: 1.75rem !important; height: 1.75rem !important; }
        svg.w-8 { width: 2rem !important; height: 2rem !important; }
        svg.w-10 { width: 2.5rem !important; height: 2.5rem !important; }
        svg.w-12 { width: 3rem !important; height: 3rem !important; }
        svg.w-14 { width: 3.5rem !important; height: 3.5rem !important; }
        svg.w-16 { width: 4rem !important; height: 4rem !important; }

        /* Pure CSS Instant Hover Submenu System */
        .cat-hover-group:hover > .cat-hover-panel,
        .mega-hover-group:hover > .mega-hover-panel {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            transform: translateY(0) !important;
        }
    </style>

    <!-- Force Clean High-Contrast Light Mode -->
    <script>
        document.documentElement.classList.remove('dark');
        try { localStorage.setItem('theme', 'light'); } catch(e) {}
    </script>
</head>
<body class="min-h-full flex flex-col font-sans antialiased text-slate-800 bg-slate-50 pb-24 sm:pb-0 overflow-x-hidden"
      x-data="{
        mobileCategoryOpen: false,
        megaMenuOpen: false
      }">

    @php
        $categoriesList = $categories ?? $navCategories ?? collect();
        if ($categoriesList->isEmpty()) {
            $categoriesList = \App\Models\Category::where(function ($q) {
                    $q->whereNull('parent_id')->orWhere('parent_id', 0);
                })
                ->where('is_active', true)
                ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get();
        }
    @endphp

    <!-- Top Announcement Bar -->
    <div class="bg-[#0044A8] text-white px-3 sm:px-4 py-1.5 sm:py-2 text-xs font-semibold border-b border-blue-800/40">
        <div class="max-w-[1520px] 2xl:max-w-[1600px] mx-auto w-full flex items-center justify-between px-2 sm:px-4">
            <div class="flex items-center space-x-2 min-w-0">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-300 animate-pulse flex-shrink-0"></span>
                <span class="truncate text-[11px] sm:text-xs">
                    <span class="sm:hidden">⚡ <strong>OneStall:</strong> Genuine Electronics &amp; Appliances</span>
                    <span class="hidden sm:inline">⚡ <strong>OneStall Electronics:</strong> 100% Genuine Products • Brand Warranty • Express Doorstep Dispatch • Certified Installation</span>
                </span>
            </div>
            <div class="hidden sm:flex items-center space-x-6 text-xs font-medium text-blue-100">
                <span>Free delivery on orders over <strong class="text-white">{{ format_currency(setting('free_delivery_threshold', 499)) }}</strong></span>
                <a href="{{ route('seller.dashboard') }}" class="text-white font-bold hover:underline transition">Sell on {{ setting('name', 'OneStall') }}</a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm" x-data="{ searchType: 'all', searchFocused: false, query: '', suggestions: { products: [], stores: [], brands: [] }, loading: false,
        async fetchSuggestions() {
            if (this.query.length < 2) {
                this.suggestions = { products: [], stores: [], brands: [] };
                return;
            }
            this.loading = true;
            try {
                const targetUrl = window.apiUrl ? window.apiUrl(`/api/storefront/search/suggestions?q=${encodeURIComponent(this.query)}&type=${this.searchType}`) : `/api/storefront/search/suggestions?q=${encodeURIComponent(this.query)}&type=${this.searchType}`;
                const res = await fetch(targetUrl);
                const data = await res.json();
                this.suggestions = data.results || { products: [], stores: [], brands: [] };
            } catch (e) {
                console.error('Fetch suggestions error:', e);
            } finally {
                this.loading = false;
            }
        }
    }">
        <div class="max-w-[1520px] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-10">
            <div class="flex items-center justify-between h-14 sm:h-20 gap-2 sm:gap-4">

                <!-- Logo, Location Selector & Mobile Drawer Trigger -->
                <div class="flex items-center space-x-1.5 sm:space-x-2.5 lg:space-x-3 min-w-0 shrink-0">
                    <button type="button"
                            @click="mobileCategoryOpen = true"
                            class="sm:hidden p-1.5 rounded-xl text-slate-700 hover:text-[#0056D2] hover:bg-slate-100 active:scale-95 transition flex-shrink-0 cursor-pointer"
                            aria-label="Open All Categories">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group shrink-0">
                        <img src="{{ asset('images/onestall-logo.jpg') }}" 
                             alt="{{ setting('name', 'OneStall') }}" 
                             class="h-8 sm:h-11 w-auto rounded-lg sm:rounded-xl object-contain shadow-sm group-hover:scale-105 transition-transform shrink-0 border border-slate-200/90 bg-white px-1.5 py-0.5 sm:px-2 sm:py-1">
                    </a>

                    <!-- Desktop Delivery Location Trigger -->
                    <button type="button"
                            @click="$store.location.modalOpen = true"
                            class="hidden md:flex items-center space-x-2 px-2.5 py-1.5 rounded-xl bg-slate-50 hover:bg-blue-50/70 border border-slate-200/90 hover:border-blue-300 text-left transition cursor-pointer shrink-0 max-w-[175px]"
                            title="Change Delivery Location">
                        <svg class="w-4 h-4 text-[#0056D2] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="min-w-0 leading-tight">
                            <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-400">Deliver to</span>
                            <span class="block text-[11px] font-extrabold text-slate-800 truncate" x-text="$store.location.current.address_label || $store.location.current.city || 'Lucknow 226023'">Lucknow 226023</span>
                        </div>
                    </button>
                </div>

                <!-- Big Omnisearch Bar with Tabs -->
                <form action="{{ route('search') }}" method="GET" class="flex-1 max-w-2xl relative hidden sm:block" @click.outside="searchFocused = false">
                    <div class="relative flex items-center bg-slate-100 rounded-2xl border-2 border-transparent focus-within:border-blue-600 focus-within:bg-white focus-within:shadow-lg transition-all duration-200">
                        <!-- Search Type Switcher Pill -->
                        <div class="pl-2">
                            <select name="tab" x-model="searchType" @change="fetchSuggestions()" class="bg-transparent text-xs font-bold text-slate-600 border-none rounded-lg focus:ring-0 py-1.5 pl-2 pr-6 cursor-pointer hover:text-blue-600">
                                <option value="products">Products</option>
                                <option value="stores">Stores</option>
                                <option value="brands">Brands</option>
                            </select>
                        </div>

                        <span class="h-6 w-px bg-slate-300 mx-1"></span>

                        <input type="text"
                               name="q"
                               x-model="query"
                               @focus="searchFocused = true"
                               @input.debounce.300ms="fetchSuggestions()"
                               placeholder="Search electronics, fashion, groceries, appliances, brands..."
                               class="w-full bg-transparent border-0 focus:ring-0 text-sm py-2.5 px-3 text-slate-800 placeholder-slate-400" />

                        <!-- Clear Button -->
                        <button x-show="query.length > 0" @click="query = ''; suggestions = { products: [], stores: [], brands: [] }" type="button" class="text-slate-400 hover:text-slate-600 pr-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <!-- Search Submit Button -->
                        <div class="pr-1.5">
                            <button type="submit" class="w-10 h-10 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition shadow-sm cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Live Autocomplete Suggestions Box -->
                    <div x-show="searchFocused && (suggestions.products.length > 0 || suggestions.stores.length > 0 || suggestions.brands.length > 0 || loading)"
                         x-transition
                         class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50 max-h-[480px] overflow-y-auto divide-y divide-slate-100">

                        <!-- Loading State -->
                        <div x-show="loading" class="p-4 text-center text-xs text-slate-400 flex items-center justify-center space-x-2">
                            <svg class="animate-spin h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span>Searching catalog & nearby stores...</span>
                        </div>

                        <!-- Products Match -->
                        <template x-if="suggestions.products.length > 0">
                            <div class="p-3">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-2 block mb-1">Products</span>
                                <div class="space-y-1">
                                    <template x-for="item in suggestions.products" :key="item.id">
                                        <a :href="item.url" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 transition">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                                    <template x-if="item.image">
                                                        <img :src="item.image" class="w-full h-full object-contain p-0.5" />
                                                    </template>
                                                    <template x-if="!item.image">
                                                        <span class="text-[10px] text-slate-400 font-bold">1S</span>
                                                    </template>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-semibold text-slate-900 line-clamp-1" x-text="item.title"></div>
                                                    <div class="text-[11px] text-slate-500">
                                                        <span x-text="item.brand || item.category || 'Product'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right flex-shrink-0">
                                                <div class="text-xs font-bold text-slate-900" x-text="item.formatted_price"></div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Stores Match -->
                        <template x-if="suggestions.stores.length > 0">
                            <div class="p-3 bg-slate-50/50">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-2 block mb-1">Stores & Outlets</span>
                                <div class="space-y-1">
                                    <template x-for="store in suggestions.stores" :key="store.id">
                                        <a :href="store.url" class="flex items-center justify-between p-2 rounded-xl hover:bg-white transition shadow-xs">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                                    🏪
                                                </div>
                                                <div>
                                                    <div class="text-xs font-bold text-slate-900" x-text="store.name"></div>
                                                    <div class="text-[10px] text-slate-500">
                                                        <span x-text="store.city"></span> &bull;
                                                        <span :class="store.is_open ? 'text-emerald-600 font-semibold' : 'text-slate-400'" x-text="store.is_open ? 'Open Now' : 'Closed'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="text-xs text-indigo-600 font-semibold">Visit &rarr;</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Brands Match -->
                        <template x-if="suggestions.brands.length > 0">
                            <div class="p-3">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-2 block mb-1">Brands</span>
                                <div class="flex flex-wrap gap-2 px-2">
                                    <template x-for="brand in suggestions.brands" :key="brand.id">
                                        <a :href="brand.url" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                            <span x-text="brand.name"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </form>

                <!-- Right Action Bar: Wishlist, Cart Drawer, User Dropdown -->
                <div class="flex items-center space-x-1.5 sm:space-x-3 flex-shrink-0">

                    <!-- Wishlist Button -->
                    <a href="{{ route('wishlist.index') }}"
                       class="relative p-2 sm:p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-rose-500 transition flex items-center justify-center"
                       title="View Wishlist">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span x-show="$store.wishlist.count > 0"
                              x-text="$store.wishlist.count"
                              class="absolute -top-1 -right-1 px-1.5 py-0.2 rounded-full text-[9px] sm:text-[10px] font-black bg-rose-500 text-white shadow-sm">
                        </span>
                    </a>

                    <!-- Mini-Cart Drawer Trigger -->
                    <button type="button"
                            @click="$store.cart.toggleDrawer()"
                            class="relative flex items-center justify-center p-2 sm:px-3.5 sm:py-2 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] text-white font-bold text-xs shadow-md shadow-blue-600/20 active:scale-95 transition">
                        <div class="relative flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span x-show="$store.cart.itemCount > 0"
                                  x-text="$store.cart.itemCount"
                                  class="absolute -top-2 -right-2 px-1.5 py-0.2 rounded-full text-[9px] sm:text-[10px] font-black bg-amber-400 text-slate-950 shadow-sm">
                            </span>
                        </div>
                        <div class="hidden md:block text-left pl-1.5">
                            <div class="text-[10px] text-blue-100 font-medium">My Cart</div>
                            <div class="text-xs font-black tracking-tight" x-text="$store.cart.formattedSubtotal || '₹0.00'">₹0.00</div>
                        </div>
                    </button>

                    <!-- Account Menu -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        @auth
                            <button @click="open = !open" type="button" class="flex items-center space-x-1 sm:space-x-2 p-1 sm:p-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition cursor-pointer select-none" title="Account" :aria-expanded="open.toString()">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shadow-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden lg:inline text-xs font-bold text-slate-800 max-w-[110px] truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <svg class="hidden sm:block w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-60 rounded-2xl bg-white shadow-xl border border-slate-200/90 py-2 z-50 text-xs divide-y divide-slate-100"
                                 style="display: none;">
                                <div class="px-4 py-2.5 flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 font-black text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? auth()->user()->phone }}</p>
                                    </div>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('customer.profile') }}" class="flex items-center space-x-2.5 px-4 py-2 text-slate-700 hover:text-blue-600 hover:bg-blue-50/50 font-bold transition">
                                        <span>👤</span>
                                        <span>My Profile &amp; Addresses</span>
                                    </a>
                                    <a href="{{ route('orders.index') }}" class="flex items-center space-x-2.5 px-4 py-2 text-slate-700 hover:text-blue-600 hover:bg-blue-50/50 font-bold transition">
                                        <span>📦</span>
                                        <span>My Orders</span>
                                    </a>
                                    <a href="{{ route('customer.profile', ['tab' => 'referrals']) }}" class="flex items-center space-x-2.5 px-4 py-2 text-slate-700 hover:text-blue-600 hover:bg-blue-50/50 font-bold transition">
                                        <span>🎁</span>
                                        <span>Refer &amp; Earn</span>
                                    </a>
                                    <a href="{{ route('wishlist.index') }}" class="flex items-center space-x-2.5 px-4 py-2 text-slate-700 hover:text-blue-600 hover:bg-blue-50/50 font-bold transition">
                                        <span>❤️</span>
                                        <span>My Wishlist</span>
                                    </a>
                                    <a href="{{ route('notifications.index') }}" class="flex items-center space-x-2.5 px-4 py-2 text-slate-700 hover:text-blue-600 hover:bg-blue-50/50 font-bold transition">
                                        <span>🔔</span>
                                        <span>Notifications</span>
                                    </a>
                                </div>
                                @if(auth()->user()->hasRole('seller_owner') || auth()->user()->seller)
                                    <div class="py-1">
                                        <a href="{{ route('seller.dashboard') }}" class="flex items-center space-x-2 px-4 py-2 text-amber-600 hover:bg-amber-50 font-bold">
                                            <span>🏪</span>
                                            <span>Seller Central &rarr;</span>
                                        </a>
                                    </div>
                                @endif
                                @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))
                                    <div class="py-1">
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2 text-blue-600 hover:bg-blue-50 font-bold">
                                            <span>⚙️</span>
                                            <span>Admin Panel &rarr;</span>
                                        </a>
                                    </div>
                                @endif
                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center space-x-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 font-bold transition cursor-pointer">
                                            <span>🚪</span>
                                            <span>Sign Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="p-2 sm:px-3.5 sm:py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 font-bold text-xs shadow-sm transition flex items-center justify-center space-x-1.5" title="Sign In">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                <span class="hidden sm:inline">Sign In</span>
                            </a>
                        @endauth
                    </div>

                </div>

            </div>

            <!-- Mobile Omnisearch Row with Suggestions (sm:hidden) -->
            <div class="pb-2 sm:hidden relative" @click.outside="searchFocused = false">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <div class="flex items-center bg-slate-100 rounded-xl border border-slate-200 focus-within:border-blue-600 focus-within:bg-white focus-within:shadow-md transition">
                        <div class="pl-2.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text"
                               name="q"
                               x-model="query"
                               @focus="searchFocused = true"
                               @input.debounce.300ms="fetchSuggestions()"
                               placeholder="Search smartphones, laptops, appliances, brands..."
                               class="w-full bg-transparent border-0 focus:ring-0 text-xs py-2 px-2 text-slate-800 placeholder-slate-400" />
                        <button x-show="query.length > 0" @click="query = ''; suggestions = { products: [], stores: [], brands: [] }" type="button" class="text-slate-400 hover:text-slate-600 pr-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <div class="pr-1">
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white font-bold text-xs shadow-xs">
                                Search
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Mobile Autocomplete Suggestions Box -->
                <div x-show="searchFocused && (suggestions.products.length > 0 || suggestions.stores.length > 0 || suggestions.brands.length > 0 || loading)"
                     x-cloak
                     class="absolute top-full left-0 right-0 mt-1 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50 max-h-[350px] overflow-y-auto divide-y divide-slate-100">
                    <template x-if="suggestions.products.length > 0">
                        <div class="p-2 space-y-1">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 px-2 block">Products</span>
                            <template x-for="item in suggestions.products.slice(0, 5)" :key="item.id">
                                <a :href="item.url" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 text-xs">
                                    <span class="truncate text-slate-800 font-semibold" x-text="item.title"></span>
                                    <span class="font-bold text-indigo-600 flex-shrink-0 ml-2" x-text="item.formatted_price"></span>
                                </a>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Mobile Horizontal Menu & Categories Strip (sm:hidden) -->
        <div class="sm:hidden border-t border-slate-100 bg-slate-50/95 px-3 py-1.5 flex items-center space-x-1.5 overflow-x-auto no-scrollbar text-[11px] font-bold">
            <button type="button"
                    @click="mobileCategoryOpen = true"
                    class="px-2.5 py-1 rounded-lg bg-[#0056D2] text-white shrink-0 flex items-center space-x-1 shadow-2xs cursor-pointer">
                <span>☰</span>
                <span>All Menu</span>
            </button>
            <button type="button"
                    @click="$store.location.modalOpen = true"
                    class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 shrink-0 whitespace-nowrap flex items-center space-x-1 cursor-pointer">
                <span>📍</span>
                <span x-text="$store.location.current.city || 'Lucknow'">Lucknow</span>
            </button>
            <a href="{{ route('quick.index') }}" class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 shrink-0 whitespace-nowrap">
                ⚡ Express 15m
            </a>
            <a href="{{ route('search', ['sort' => 'discount_desc']) }}" class="px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 shrink-0 whitespace-nowrap">
                🔥 Top Deals
            </a>
            <a href="{{ route('search', ['tab' => 'brands']) }}" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 shrink-0 whitespace-nowrap">
                Brands
            </a>
            @if($categoriesList->isNotEmpty())
                @foreach($categoriesList as $mobCat)
                    <a href="{{ route('category.show', $mobCat->slug) }}" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:text-[#0056D2] shrink-0 whitespace-nowrap">
                        {{ $mobCat->name }}
                    </a>
                @endforeach
            @endif
        </div>

        <!-- Mega-Menu & Single-Row Clean Navigation Ribbon (Tablet / Laptop / Desktop) -->
        <nav class="border-t border-slate-100 bg-white hidden sm:block relative z-30 shadow-xs">
            <div class="max-w-[1520px] 2xl:max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-8 xl:px-10">
                <div class="flex items-center justify-between gap-2 text-xs font-semibold text-slate-700 h-11">

                    <!-- Left: ALL CATEGORIES Mega-Menu + Priority Links + Top Categories -->
                    <div class="flex items-center space-x-1 lg:space-x-1.5 min-w-0 flex-1">
                        <!-- ALL CATEGORIES Mega-Menu Trigger & Panel -->
                        <div class="relative group mega-hover-group py-2 shrink-0"
                             x-data="{ open: false }"
                             @mouseenter="open = true"
                             @mouseleave="open = false">
                            <button type="button"
                                    @click="open = !open"
                                    class="inline-flex items-center space-x-1.5 font-black text-[#0056D2] hover:text-[#0044A8] pr-3 border-r border-slate-200 cursor-pointer whitespace-nowrap">
                                <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <span>ALL CATEGORIES</span>
                                <svg class="w-3.5 h-3.5 text-[#0056D2] group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>

                            <!-- Mega Menu Panel (All 17 Categories & Subcategories) -->
                            <div class="mega-hover-panel absolute left-0 top-full pt-1 hidden group-hover:block z-50 pointer-events-auto"
                                 :class="{ '!block': open }">
                                <div class="w-[min(1120px,calc(100vw-3rem))] bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5 max-h-[540px] overflow-y-auto">
                                    @if($categoriesList->isNotEmpty())
                                        @foreach($categoriesList as $cat)
                                            <div class="space-y-1.5">
                                                <a href="{{ route('category.show', $cat->slug) }}" class="font-black text-slate-900 hover:text-[#0056D2] flex items-center justify-between text-xs pb-1 border-b border-slate-100 group/cat">
                                                    <span class="truncate pr-1">{{ $cat->name }}</span>
                                                    <span class="text-slate-300 group-hover/cat:text-[#0056D2] group-hover/cat:translate-x-0.5 transition-transform text-[11px] shrink-0">&rarr;</span>
                                                </a>
                                                @if($cat->children && $cat->children->isNotEmpty())
                                                    <ul class="space-y-0.5 pl-0.5 text-slate-600 text-[11px]">
                                                        @foreach($cat->children->take(5) as $sub)
                                                            <li>
                                                                <a href="{{ route('category.show', $sub->slug) }}" class="hover:text-[#0056D2] hover:underline block py-0.5 truncate transition">
                                                                    {{ $sub->name }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                        @if($cat->children->count() > 5)
                                                            <li>
                                                                <a href="{{ route('category.show', $cat->slug) }}" class="text-[10px] font-bold text-[#0056D2] hover:underline block pt-0.5">
                                                                    +{{ $cat->children->count() - 5 }} more &rarr;
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Priority Storefront Links (Always Visible on Single Row) -->
                        <a href="{{ route('quick.index') }}" class="px-2.5 py-1 rounded-lg text-[11px] xl:text-xs bg-amber-50 hover:bg-amber-100 border border-amber-200/80 text-amber-800 shrink-0 whitespace-nowrap font-extrabold transition flex items-center space-x-1">
                            <span>⚡</span>
                            <span>Express 15m</span>
                        </a>
                        <a href="{{ route('search', ['sort' => 'discount_desc']) }}" class="px-2 py-1 rounded-lg text-[11px] xl:text-xs hover:text-rose-600 hover:bg-rose-50 shrink-0 whitespace-nowrap font-bold text-rose-600 transition">
                            🔥 Top Deals
                        </a>
                        <a href="{{ route('search', ['tab' => 'brands']) }}" class="px-2 py-1 rounded-lg text-[11px] xl:text-xs hover:text-[#0056D2] hover:bg-blue-50/70 shrink-0 whitespace-nowrap transition">
                            Brands
                        </a>

                        @if($categoriesList->isNotEmpty())
                            @foreach($categoriesList->take(4) as $navCat)
                                <div class="relative group cat-hover-group py-2 {{ $loop->index >= 2 ? 'hidden xl:block' : 'hidden md:block' }}"
                                     x-data="{ open: false }"
                                     @mouseenter="open = true"
                                     @mouseleave="open = false">
                                    <a href="{{ route('category.show', $navCat->slug) }}"
                                       class="px-2 py-1 rounded-lg text-[11px] xl:text-xs text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/70 font-semibold transition flex items-center space-x-1 whitespace-nowrap">
                                        <span>{{ $navCat->name }}</span>
                                        @if($navCat->children && $navCat->children->isNotEmpty())
                                            <svg class="w-3 h-3 text-slate-400 group-hover:text-[#0056D2] group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        @endif
                                    </a>

                                    @if($navCat->children && $navCat->children->isNotEmpty())
                                        <div class="cat-hover-panel absolute left-0 top-full pt-1 hidden group-hover:block z-50 pointer-events-auto"
                                             :class="{ '!block': open }">
                                            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 p-4 min-w-[280px] sm:min-w-[320px] max-w-[400px]">
                                                <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
                                                    <span class="text-xs font-black text-slate-900">{{ $navCat->name }}</span>
                                                    <a href="{{ route('category.show', $navCat->slug) }}" class="text-[11px] font-bold text-[#0056D2] hover:underline">
                                                        View All &rarr;
                                                    </a>
                                                </div>
                                                <div class="grid grid-cols-1 gap-1 max-h-[300px] overflow-y-auto pr-1">
                                                    @foreach($navCat->children as $subCat)
                                                        <a href="{{ route('category.show', $subCat->slug) }}"
                                                           class="flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-[11px] font-medium text-slate-700 hover:text-[#0056D2] hover:bg-blue-50 transition truncate">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shrink-0"></span>
                                                            <span class="truncate">{{ $subCat->name }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            @if($categoriesList->count() > 4)
                                <!-- More Categories Hover Dropdown (Cleanly exposes all remaining categories without wrapping rows) -->
                                <div class="relative group cat-hover-group py-2 shrink-0"
                                     x-data="{ open: false }"
                                     @mouseenter="open = true"
                                     @mouseleave="open = false">
                                    <button type="button"
                                            @click="open = !open"
                                            class="px-2 py-1 rounded-lg text-[11px] xl:text-xs text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/70 font-bold transition flex items-center space-x-1 whitespace-nowrap cursor-pointer">
                                        <span>More Categories</span>
                                        <svg class="w-3 h-3 text-slate-400 group-hover:text-[#0056D2] group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div class="cat-hover-panel absolute left-0 xl:right-0 xl:left-auto top-full pt-1 hidden group-hover:block z-50 pointer-events-auto"
                                         :class="{ '!block': open }">
                                        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 p-4 w-[min(560px,calc(100vw-2rem))]">
                                            <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-slate-100">
                                                <span class="text-xs font-black text-slate-900">All Marketplace Categories ({{ $categoriesList->count() }})</span>
                                                <a href="{{ route('search') }}" class="text-[11px] font-bold text-[#0056D2] hover:underline">Full Catalog &rarr;</a>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5 max-h-[380px] overflow-y-auto pr-1">
                                                @foreach($categoriesList->slice(2) as $moreCat)
                                                    <a href="{{ route('category.show', $moreCat->slug) }}"
                                                       class="flex items-center justify-between px-2.5 py-2 rounded-xl text-[11px] font-semibold text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/80 transition">
                                                        <span class="truncate pr-2">{{ $moreCat->name }}</span>
                                                        @if($moreCat->children && $moreCat->children->isNotEmpty())
                                                            <span class="text-[10px] text-slate-400 font-bold shrink-0">{{ $moreCat->children->count() }}</span>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Customer Support Hotline -->
                    <div class="hidden xl:flex items-center space-x-1.5 text-slate-500 font-medium py-2 shrink-0 pl-3 border-l border-slate-200 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="text-[11px]">Support: <strong class="text-slate-800">{{ setting('support_phone', '+91 73764 90981') }}</strong></span>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-1 w-full max-w-full min-w-0">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Mini-Cart Slideout Drawer (Alpine.js) -->
    <div x-show="$store.cart.open"
         x-cloak
         class="fixed inset-0 z-50 overflow-hidden"
         aria-labelledby="slide-over-title" role="dialog" aria-modal="true">

        <!-- Background Backdrop -->
        <div x-show="$store.cart.open"
             x-transition:enter="ease-in-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in-out duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="$store.cart.open = false"
             class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-0 sm:pl-10 pointer-events-none w-full sm:w-auto justify-end">
            <div x-show="$store.cart.open"
                 x-transition:enter="transform transition ease-in-out duration-300 sm:duration-400"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300 sm:duration-400"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="pointer-events-auto w-full sm:w-[420px] max-w-full sm:max-w-md bg-white shadow-2xl flex flex-col h-full h-[100dvh] overflow-hidden">

                <!-- Drawer Header (Fixed at top) -->
                <div class="flex-shrink-0 p-3.5 sm:p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold flex-shrink-0 shadow-sm shadow-emerald-500/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-black text-slate-900 truncate" id="slide-over-title">Your Cart</h2>
                            <p class="text-[11px] text-slate-500 font-medium truncate"><span x-text="$store.cart.itemCount">0</span> items selected</p>
                        </div>
                    </div>
                    <button type="button"
                            @click="$store.cart.open = false"
                            class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-slate-700 active:text-slate-900 rounded-xl hover:bg-slate-200/60 active:bg-slate-300/60 transition flex-shrink-0"
                            aria-label="Close cart drawer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Free Shipping Progress Indicator (Fixed below header) -->
                <div class="flex-shrink-0 p-3 bg-emerald-50/90 border-b border-emerald-100">
                    <div class="flex items-center justify-between text-xs font-semibold text-emerald-950 mb-1.5 gap-2">
                        <template x-if="$store.cart.freeQualified">
                            <span class="flex items-center space-x-1.5 truncate">
                                <span>🎉</span>
                                <span class="truncate font-bold">You unlocked <strong>FREE Delivery!</strong></span>
                            </span>
                        </template>
                        <template x-if="!$store.cart.freeQualified">
                            <span class="truncate">Add <strong class="text-emerald-700" x-text="$store.cart.freeRemaining ? '₹' + $store.cart.freeRemaining : ''"></strong> more for <strong>FREE Delivery</strong></span>
                        </template>
                        <span class="text-[10px] font-black text-emerald-800 flex-shrink-0" x-text="$store.cart.progressPercent + '%'"></span>
                    </div>
                    <div class="w-full bg-emerald-200/70 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-emerald-600 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + $store.cart.progressPercent + '%'"></div>
                    </div>
                </div>

                <!-- Cart Items List / Independently Scrollable Container -->
                <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain p-3 sm:p-4 divide-y divide-slate-100">
                    <!-- Empty State -->
                    <template x-if="$store.cart.items.length === 0">
                        <div class="h-full flex flex-col items-center justify-center text-center py-12 px-4">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-500 mb-3 shadow-inner">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <h3 class="text-sm font-black text-slate-900">Your cart is empty</h3>
                            <p class="text-xs text-slate-500 max-w-xs mt-1">Explore exclusive electronics, smartphones, and top tech deals.</p>
                            <a href="{{ route('search') }}"
                               @click="$store.cart.open = false"
                               class="mt-5 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold text-xs shadow-md shadow-indigo-600/20 transition inline-block">
                                Explore Electronics
                            </a>
                        </div>
                    </template>

                    <!-- Items List -->
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="py-3 sm:py-3.5 flex items-center justify-between gap-2.5 sm:gap-3">
                            <!-- Product Image -->
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-center overflow-hidden flex-shrink-0 relative">
                                <img :src="item.image_url || 'data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' width=\'100\' height=\'100\'><rect width=\'100\' height=\'100\' rx=\'12\' fill=\'%23f1f5f9\'/><text x=\'50\' y=\'55\' font-family=\'sans-serif\' font-size=\'10\' font-weight=\'800\' fill=\'%232563eb\' text-anchor=\'middle\'>OneStall</text></svg>'"
                                     :alt="item.title || 'Product'"
                                     class="w-full h-full object-contain p-1"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' width=\'100\' height=\'100\'><rect width=\'100\' height=\'100\' rx=\'12\' fill=\'%23f1f5f9\'/><text x=\'50\' y=\'55\' font-family=\'sans-serif\' font-size=\'10\' font-weight=\'800\' fill=\'%232563eb\' text-anchor=\'middle\'>OneStall</text></svg>';" />
                            </div>

                            <!-- Product Information with controlled text wrapping -->
                            <div class="flex-1 min-w-0 pr-1">
                                <h4 class="text-xs font-bold text-slate-900 line-clamp-2 leading-snug break-words" x-text="item.title"></h4>
                                <div class="text-[11px] text-slate-500 font-medium truncate mt-0.5" x-show="item.variant_name && item.variant_name !== 'Standard'" x-text="item.variant_name"></div>
                                <div class="flex items-baseline space-x-1.5 mt-1 flex-wrap">
                                    <span class="text-xs font-black text-slate-900" x-text="item.formatted_price"></span>
                                    <template x-if="item.mrp > item.price">
                                        <span class="text-[10px] text-slate-400 line-through" x-text="item.formatted_mrp"></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Stepper & Remove Button -->
                            <div class="flex flex-col items-end justify-between flex-shrink-0 space-y-1.5">
                                <div class="inline-flex items-center rounded-lg bg-indigo-50 border border-indigo-200 overflow-hidden text-indigo-700 shadow-xs">
                                    <button type="button"
                                            @click="$store.cart.updateQuantity(item.id, item.quantity - 1)"
                                            class="w-7 h-7 flex items-center justify-center hover:bg-indigo-100 active:bg-indigo-200 font-black text-xs transition"
                                            aria-label="Decrease quantity">-</button>
                                    <span class="w-6 text-center text-xs font-black text-slate-900" x-text="item.quantity"></span>
                                    <button type="button"
                                            @click="$store.cart.updateQuantity(item.id, item.quantity + 1)"
                                            class="w-7 h-7 flex items-center justify-center hover:bg-indigo-100 active:bg-indigo-200 font-black text-xs transition"
                                            aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button"
                                        @click="$store.cart.removeItem(item.id)"
                                        class="text-[11px] font-semibold text-rose-500 hover:text-rose-700 active:text-rose-800 transition py-0.5 px-1 rounded flex items-center space-x-0.5">
                                    <span>Remove</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Drawer Footer Summary (Sticky/Fixed at bottom, safe-area padded) -->
                <div x-show="$store.cart.items.length > 0"
                     class="flex-shrink-0 p-3.5 sm:p-5 border-t border-slate-200 bg-white sm:bg-slate-50 space-y-3 pb-[calc(1rem+env(safe-area-inset-bottom,0px))]">
                    <div class="space-y-1.5 text-xs">
                        <!-- Subtotal -->
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="font-medium">Subtotal</span>
                            <span class="font-extrabold text-slate-900" x-text="$store.cart.formattedSubtotal">₹0.00</span>
                        </div>

                        <!-- Discount (if applicable) -->
                        <template x-if="($store.cart.couponDiscount && $store.cart.couponDiscount > 0) || ($store.cart.productDiscount && $store.cart.productDiscount > 0)">
                            <div class="flex items-center justify-between text-emerald-600 font-medium">
                                <span class="flex items-center space-x-1">
                                    <span>Discount</span>
                                    <template x-if="$store.cart.couponCode">
                                        <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800" x-text="'(' + $store.cart.couponCode + ')'"></span>
                                    </template>
                                </span>
                                <span class="font-extrabold" x-text="'-' + ($store.cart.formattedCouponDiscount && $store.cart.formattedCouponDiscount !== '₹0.00' ? $store.cart.formattedCouponDiscount : $store.cart.formattedProductDiscount)"></span>
                            </div>
                        </template>

                        <!-- Delivery Fee -->
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="font-medium">Delivery Fee</span>
                            <span :class="$store.cart.freeQualified ? 'text-emerald-600 font-extrabold' : 'font-extrabold text-slate-900'"
                                  x-text="$store.cart.freeQualified ? 'FREE' : ($store.cart.formattedDeliveryFee || '{{ format_currency(setting('base_delivery_fee', 40)) }}')">
                            </span>
                        </div>

                        <!-- Grand Total -->
                        <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-sm">
                            <span class="font-black text-slate-900">Grand Total</span>
                            <span class="font-black text-indigo-700 text-base" x-text="$store.cart.formattedTotalPayable || $store.cart.formattedSubtotal">₹0.00</span>
                        </div>
                    </div>

                    <!-- Primary Checkout CTA Button -->
                    <a href="{{ route('cart.index') }}"
                       class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:from-emerald-800 active:to-teal-800 text-white font-extrabold text-sm flex items-center justify-between shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition min-h-[48px]">
                        <span class="tracking-tight">View Cart &amp; Checkout</span>
                        <span class="font-black text-base ml-2 flex-shrink-0" x-text="$store.cart.formattedTotalPayable || $store.cart.formattedSubtotal">₹0.00</span>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Location Selector Modal (Alpine.js) -->
    <div x-show="$store.location.modalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog" aria-modal="true">

        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <!-- Modal Backdrop -->
            <div x-show="$store.location.modalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="$store.location.modalOpen = false"
                 class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>

            <!-- Modal Content Panel -->
            <div x-show="$store.location.modalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block w-full max-w-lg p-6 my-8 text-left align-middle bg-white rounded-3xl shadow-2xl border border-slate-200 transform transition-all relative">

                <!-- Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Choose Delivery Location</h3>
                        <p class="text-xs text-slate-500">Find nearby hyper-local stores and instant delivery zones</p>
                    </div>
                    <button type="button" @click="$store.location.modalOpen = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- GPS Location Button -->
                <div class="mt-4">
                    <button type="button"
                            @click="$store.location.detectCurrentLocation()"
                            :disabled="$store.location.detecting"
                            class="w-full py-3 px-4 rounded-2xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 font-bold text-xs flex items-center justify-between transition">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 004 11m0 0a8 8 0 00.99 7.132"/></svg>
                            </div>
                            <span x-text="$store.location.detecting ? 'Detecting your GPS coordinates...' : 'Detect my current location (GPS)'">Detect my current location</span>
                        </div>
                        <span class="text-xs font-semibold">&rarr;</span>
                    </button>
                    <div x-show="$store.location.errorMessage" x-text="$store.location.errorMessage" class="text-xs text-rose-500 mt-2 font-medium"></div>
                </div>

                <!-- Search Input -->
                <div class="mt-4">
                    <div class="relative">
                        <input type="text"
                               x-model="$store.location.searchQuery"
                               @input.debounce.300ms="$store.location.search()"
                               placeholder="Enter pincode or city name..."
                               class="w-full pl-10 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 transition" />
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <!-- Saved Addresses (if logged in) -->
                <template x-if="$store.location.saved.length > 0">
                    <div class="mt-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Saved Addresses</span>
                        <div class="space-y-1.5 max-h-40 overflow-y-auto">
                            <template x-for="addr in $store.location.saved" :key="addr.id">
                                <button type="button"
                                        @click="$store.location.setLocation({
                                            city: addr.city,
                                            pincode: addr.pincode,
                                            state: addr.state,
                                            lat: addr.lat,
                                            lng: addr.lng,
                                            address_label: addr.name + ' (' + addr.city + ' ' + addr.pincode + ')'
                                        })"
                                        class="w-full text-left p-2.5 rounded-xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 transition flex items-center justify-between text-xs">
                                    <div>
                                        <div class="font-bold text-slate-900" x-text="addr.name + ' - ' + addr.type"></div>
                                        <div class="text-[11px] text-slate-500" x-text="addr.line1 + ', ' + addr.city + ' ' + addr.pincode"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-indigo-600">Select</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Popular Indian Cities -->
                <div class="mt-4">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Popular Cities</span>
                    <div class="grid grid-cols-2 gap-2 max-h-56 overflow-y-auto">
                        <template x-for="c in $store.location.searchResults" :key="c.pincode + c.city">
                            <button type="button"
                                    @click="$store.location.setLocation({
                                        city: c.city,
                                        pincode: c.pincode,
                                        state: c.state,
                                        lat: c.lat,
                                        lng: c.lng,
                                        address_label: c.city + ' ' + c.pincode
                                    })"
                                    class="p-2.5 rounded-xl border border-slate-100 hover:border-indigo-300 hover:bg-slate-50 text-left transition flex items-center space-x-2">
                                <span class="text-base">📍</span>
                                <div>
                                    <div class="text-xs font-bold text-slate-900" x-text="c.city"></div>
                                    <div class="text-[10px] text-slate-500" x-text="c.pincode"></div>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Mobile Categories Offcanvas Drawer -->
    <div x-show="mobileCategoryOpen"
         x-cloak
         class="fixed inset-0 z-[100] overflow-hidden sm:hidden"
         role="dialog" aria-modal="true"
         x-data="{ activeCat: null }">
        
        <!-- Backdrop -->
        <div x-show="mobileCategoryOpen"
             x-transition:enter="ease-in-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in-out duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileCategoryOpen = false"
             class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs"></div>

        <div class="fixed inset-y-0 left-0 max-w-full flex pr-8">
            <div x-show="mobileCategoryOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="w-[88vw] max-w-[340px] bg-white shadow-2xl flex flex-col h-full">

                <!-- Drawer Header: User Profile / Welcome -->
                <div class="p-4 bg-[#0044A8] text-white flex items-center justify-between flex-shrink-0 shadow-md border-b border-blue-900/40">
                    <div class="flex items-center space-x-3 min-w-0">
                        @auth
                            <div class="w-10 h-10 rounded-xl bg-white text-[#0056D2] font-black text-base flex items-center justify-center shadow-md flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] text-blue-200 font-semibold uppercase tracking-wider block leading-tight">Hello,</span>
                                <h3 class="font-black text-sm text-white truncate leading-tight mt-0.5">{{ auth()->user()->name }}</h3>
                            </div>
                        @else
                            <img src="{{ asset('images/onestall-logo.jpg') }}" alt="{{ setting('name', 'OneStall') }}" class="h-10 w-auto rounded-xl object-contain bg-white px-2 py-1 shadow-md flex-shrink-0">
                            <div class="min-w-0">
                                <a href="{{ route('login') }}" class="text-[11px] text-amber-300 font-bold hover:underline flex items-center space-x-1">
                                    <span>Sign in for best deals</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endauth
                    </div>
                    <button type="button"
                            @click="mobileCategoryOpen = false"
                            class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition active:scale-95 flex-shrink-0 cursor-pointer shadow-xs"
                            aria-label="Close Navigation">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Quick Navigation Strip (Clean 4x2 Action Grid) -->
                <div class="p-3 bg-slate-50 border-b border-slate-200 grid grid-cols-4 gap-1.5 text-center text-xs flex-shrink-0">
                    <a href="{{ route('home') }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">🏠</span>
                        <span class="text-[9px] font-bold text-slate-800">Home</span>
                    </a>
                    <a href="{{ route('quick.index') }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-amber-50/80 border border-amber-200/90 hover:border-amber-400 text-amber-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">⚡</span>
                        <span class="text-[9px] font-extrabold text-amber-800">Express</span>
                    </a>
                    <a href="{{ route('search', ['sort' => 'discount_desc']) }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-rose-300 hover:bg-rose-50/50 text-rose-600 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">🔥</span>
                        <span class="text-[9px] font-bold text-rose-600">Deals</span>
                    </a>
                    <a href="{{ route('search', ['tab' => 'brands']) }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">🏷️</span>
                        <span class="text-[9px] font-bold text-slate-800">Brands</span>
                    </a>
                    <a href="{{ route('search') }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">🛍️</span>
                        <span class="text-[9px] font-bold text-slate-800">Catalog</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">❤️</span>
                        <span class="text-[9px] font-bold text-slate-800">Wishlist</span>
                    </a>
                    <a href="{{ route('orders.index') }}" @click="mobileCategoryOpen = false" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center">
                        <span class="text-sm mb-0.5">📦</span>
                        <span class="text-[9px] font-bold text-slate-800">Orders</span>
                    </a>
                    <button type="button" @click="mobileCategoryOpen = false; $store.location.modalOpen = true" class="p-2 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/50 text-slate-700 transition flex flex-col items-center cursor-pointer">
                        <span class="text-sm mb-0.5">📍</span>
                        <span class="text-[9px] font-bold text-slate-800">Location</span>
                    </button>
                </div>

                <!-- Section Title -->
                <div class="px-4 py-2 bg-slate-100/70 border-b border-slate-200/60 flex items-center justify-between text-[11px] font-black uppercase tracking-wider text-slate-600 flex-shrink-0">
                    <span>Shop By Category</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-[#0056D2] border border-blue-200">
                        {{ $categoriesList->count() }} Categories
                    </span>
                </div>

                <!-- Scrollable Category List with Accordions -->
                <div class="flex-1 overflow-y-auto p-3 space-y-2">
                    @php
                        $categoryIcons = [
                            'refrigerator' => '❄️',
                            'freezer' => '❄️',
                            'cooling' => '❄️',
                            'mobile' => '📱',
                            'smartphone' => '📱',
                            'phone' => '📱',
                            'television' => '📺',
                            'tv' => '📺',
                            'air-conditioner' => '💨',
                            'ac' => '💨',
                            'conditioner' => '💨',
                            'laptop' => '💻',
                            'computer' => '💻',
                            'audio' => '🎧',
                            'headphone' => '🎧',
                            'earphone' => '🎧',
                            'speaker' => '🔊',
                            'appliance' => '🔌',
                            'home' => '🏠',
                            'accessory' => '🖱️',
                            'gadget' => '⚡',
                            'watch' => '⌚',
                        ];
                    @endphp

                    @foreach($categoriesList as $cat)
                        @php
                            $catIcon = '🛍️';
                            $haystack = strtolower($cat->slug . ' ' . $cat->name);
                            foreach($categoryIcons as $term => $emoji) {
                                if (str_contains($haystack, $term)) {
                                    $catIcon = $emoji;
                                    break;
                                }
                            }
                            $hasChildren = $cat->children && $cat->children->isNotEmpty();
                        @endphp

                        <div class="rounded-2xl border border-slate-200/90 overflow-hidden bg-white shadow-xs transition hover:border-slate-300">
                            <!-- Category Header Button -->
                            @if($hasChildren)
                                <button type="button"
                                        @click="activeCat = (activeCat === {{ $cat->id }} ? null : {{ $cat->id }})"
                                        class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50/80 transition"
                                        :class="activeCat === {{ $cat->id }} ? 'bg-blue-50/50' : ''">
                                    <div class="flex items-center space-x-2.5 min-w-0 pr-2">
                                        <div class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-base flex-shrink-0 shadow-2xs overflow-hidden">
                                            @if($cat->image_url)
                                                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-full h-full object-cover rounded-xl" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';" />
                                                <span style="display:none;" class="w-full h-full flex items-center justify-center">{{ $catIcon }}</span>
                                            @else
                                                <span>{{ $catIcon }}</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <span class="font-extrabold text-xs text-slate-900 block leading-tight">{{ $cat->name }}</span>
                                            <span class="text-[10px] text-slate-400 font-medium">{{ $cat->children->count() }} Subcategories</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-1.5 flex-shrink-0">
                                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200"
                                             :class="activeCat === {{ $cat->id }} ? 'rotate-180 text-[#0056D2]' : ''"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </button>
                            @else
                                <a href="{{ route('category.show', $cat->slug) }}"
                                   @click="mobileCategoryOpen = false"
                                   class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 transition">
                                    <div class="flex items-center space-x-2.5 min-w-0 pr-2">
                                        <div class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-base flex-shrink-0 shadow-2xs overflow-hidden">
                                            @if($cat->image_url)
                                                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-full h-full object-cover rounded-xl" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';" />
                                                <span style="display:none;" class="w-full h-full flex items-center justify-center">{{ $catIcon }}</span>
                                            @else
                                                <span>{{ $catIcon }}</span>
                                            @endif
                                        </div>
                                        <span class="font-extrabold text-xs text-slate-900 block leading-tight">{{ $cat->name }}</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5 flex-shrink-0">
                                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            @endif

                            <!-- Accordion Expanded Subcategories (Full text, clean list, no truncation!) -->
                            @if($hasChildren)
                                <div x-show="activeCat === {{ $cat->id }}"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 -translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="p-2.5 bg-slate-50/80 border-t border-slate-100 space-y-1">

                                    <!-- View All in Parent Category Link -->
                                    <a href="{{ route('category.show', $cat->slug) }}"
                                       @click="mobileCategoryOpen = false"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl bg-blue-50 text-[#0056D2] font-bold text-xs hover:bg-blue-100 transition">
                                        <span>All {{ $cat->name }} Products</span>
                                        <span class="text-xs">&rarr;</span>
                                    </a>

                                    <div class="space-y-0.5 pt-1">
                                        @foreach($cat->children as $sub)
                                            <a href="{{ route('category.show', $sub->slug) }}"
                                               @click="mobileCategoryOpen = false"
                                               class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:text-[#0056D2] hover:bg-white transition group">
                                                <span class="leading-snug pr-2">{{ $sub->name }}</span>
                                                <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#0056D2] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Drawer Footer: Quick Profile / Support Links -->
                <div class="p-3 pb-20 sm:pb-3 bg-slate-100/95 border-t border-slate-200 flex-shrink-0 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between px-2 py-1 text-slate-600">
                        <a href="{{ route('pages.show', 'help-support') }}" @click="mobileCategoryOpen = false" class="hover:text-[#0056D2] font-semibold flex items-center space-x-1.5">
                            <span>💬</span>
                            <span>Help & Support</span>
                        </a>
                        <a href="{{ route('seller.dashboard') }}" @click="mobileCategoryOpen = false" class="text-[#0056D2] font-extrabold hover:underline flex items-center space-x-1">
                            <span>Sell with us &rarr;</span>
                        </a>
                    </div>
                    @auth
                        <div class="pt-1.5 border-t border-slate-200/90 flex items-center justify-between px-2">
                            <a href="{{ route('customer.profile') }}" @click="mobileCategoryOpen = false" class="text-[#0056D2] font-bold hover:underline">
                                My Account &amp; Orders
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-rose-600 font-bold hover:underline cursor-pointer">Sign Out</button>
                            </form>
                        </div>
                    @endauth
                </div>

            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (sm:hidden) -->
    @sectionMissing('hideBottomNav')
    <nav class="sm:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 py-1.5 px-3 shadow-lg">
        <div class="grid grid-cols-5 gap-1 text-center">
            <!-- Home -->
            <a href="{{ route('home') }}" class="flex flex-col items-center py-1 text-indigo-600 font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="text-[10px] mt-0.5">Home</span>
            </a>

            <!-- Categories -->
            <button type="button" @click="mobileCategoryOpen = true" class="flex flex-col items-center py-1 text-slate-600 hover:text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span class="text-[10px] mt-0.5">Categories</span>
            </button>

            <!-- Explore -->
            <a href="{{ route('search') }}" class="flex flex-col items-center py-1 text-slate-600 hover:text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="text-[10px] mt-0.5">Explore</span>
            </a>

            <!-- Cart Trigger -->
            <button type="button" @click="$store.cart.toggleDrawer()" class="flex flex-col items-center py-1 text-slate-600 hover:text-indigo-600 relative">
                <div class="relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span x-show="$store.cart.itemCount > 0"
                          x-text="$store.cart.itemCount"
                          class="absolute -top-1.5 -right-2 px-1 py-0.2 rounded-full text-[9px] font-black bg-emerald-600 text-white">
                    </span>
                </div>
                <span class="text-[10px] mt-0.5">Cart</span>
            </button>

            <!-- Account -->
            @auth
                <a href="{{ route('customer.profile') }}" class="flex flex-col items-center py-1 text-slate-600 hover:text-blue-600">
                    <div class="w-5 h-5 rounded-full bg-blue-600 text-white text-[10px] font-black flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="text-[10px] mt-0.5 font-bold">Account</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="flex flex-col items-center py-1 text-slate-600 hover:text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="text-[10px] mt-0.5 font-medium">Sign In</span>
                </a>
            @endauth
        </div>
    </nav>
    @endif

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-10 sm:py-14 border-t border-slate-800 mt-10 sm:mt-14 text-xs w-full">
        <div class="w-full max-w-[1520px] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-10">

            <!-- Trust Badges Strip -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 pb-8 sm:pb-10 border-b border-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-lg flex-shrink-0">
                        ⚡
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-xs">Express Dispatch</h4>
                        <p class="text-[11px] text-slate-400">Tracked courier via {{ active_logistics_name() }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-lg flex-shrink-0">
                        🛡️
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-xs">100% Genuine</h4>
                        <p class="text-[11px] text-slate-400">Official manufacturer warranty</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center text-lg flex-shrink-0">
                        🔒
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-xs">Secure Payments</h4>
                        <p class="text-[11px] text-slate-400">Cashfree UPI, Cards &amp; COD</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center text-lg flex-shrink-0">
                        🔄
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-xs">7-Day Replacement</h4>
                        <p class="text-[11px] text-slate-400">Easy replacement & refunds</p>
                    </div>
                </div>
            </div>

            <!-- Footer Columns -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-6 sm:gap-8 py-8 sm:py-10">
                <!-- Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center space-x-3 text-white">
                        <img src="{{ asset('images/onestall-logo.jpg') }}" alt="{{ setting('name', 'OneStall') }}" class="h-12 w-auto rounded-xl object-contain bg-white px-2.5 py-1 shadow-md shrink-0">
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        Smart Multi-Vendor Marketplace unifying top brand electronics, cooling solutions, certified appliances, and reliable doorstep delivery.
                    </p>
                    <div class="text-[11px] text-slate-400 space-y-1">
                        <div><strong>Registered Entity:</strong> {{ setting('company_name', 'ANYURVA AYURVEDA PRIVATE LIMITED') }} &bull; <strong>CIN:</strong> U21003UP2024PTC205462</div>
                        <div><strong>Main Center &amp; Registered Office:</strong> {{ setting('office_address', '569/153 KHA, Barigawan, KP Road, 32 BN PAC, Lucknow - 226023, Uttar Pradesh, India') }}</div>
                        @if(setting('platform_gstin'))
                            <div><strong>GSTIN:</strong> {{ setting('platform_gstin') }}</div>
                        @endif
                    </div>
                    <div class="pt-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300 block mb-2">Subscribe to OneStall Weekly Deals</span>
                        <div class="flex max-w-xs">
                            <input type="email" placeholder="Enter your email" class="w-full bg-slate-800 border-0 rounded-l-xl text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-blue-500 py-2 px-3" />
                            <button type="button" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-3 text-xs rounded-r-xl transition">Join</button>
                        </div>
                    </div>
                </div>

                <!-- Platform Pillars -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Platform Modes</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('search') }}" class="hover:text-white transition">🛍️ Browse All Products</a></li>
                        <li><a href="{{ route('search', ['sort' => 'discount_desc']) }}" class="hover:text-white transition">🔥 Marketplace Deals</a></li>
                        <li><a href="{{ route('search', ['tab' => 'brands']) }}" class="hover:text-white transition">✓ Verified Brand Stores</a></li>
                        <li><a href="{{ route('seller.dashboard') }}" class="hover:text-white transition">📦 OneStall Cargo Logistics</a></li>
                    </ul>
                </div>

                <!-- Sellers & Merchants -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Sell With Us</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('seller.dashboard') }}" class="hover:text-white transition">Seller Hub & Portal</a></li>
                        <li><a href="{{ route('seller.store.edit') }}" class="hover:text-white transition">Launch Digital Storefront</a></li>
                        <li><a href="{{ route('seller.inventory.index') }}" class="hover:text-white transition">Store Inventory</a></li>
                    </ul>
                </div>

                <!-- Customer Care & Security -->
                <div>
                    <h5 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Customer Care</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us &amp; Support</a></li>
                        <li><a href="{{ route('pages.show', 'about-us') }}" class="hover:text-white transition">About {{ setting('name', 'OneStall') }}</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Track Your Order</a></li>
                        <li><a href="{{ route('pages.show', 'returns-and-cancellation') }}" class="hover:text-white transition">Returns &amp; Cancellation</a></li>
                        <li><a href="{{ route('pages.show', 'shipping-policy') }}" class="hover:text-white transition">Shipping Policy</a></li>
                        <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.show', 'terms-of-service') }}" class="hover:text-white transition">Terms of Service</a></li>
                        <li><a href="{{ route('pages.show', 'security') }}" class="hover:text-white transition">Security &amp; Trust Center</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Payment Badges -->
            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-500">
                <div>
                    &copy; {{ date('Y') }} {{ setting('name', 'OneStall') }}. All rights reserved. &bull; Helpline: <a href="tel:{{ setting('support_phone', '+91 73764 90981') }}" class="text-slate-300 font-semibold hover:text-white">{{ setting('support_phone', '+91 73764 90981') }}</a> &bull; Email: <a href="mailto:{{ setting('support_email', 'support@onestallcargo.com') }}" class="text-slate-300 font-semibold hover:text-white">{{ setting('support_email', 'support@onestallcargo.com') }}</a>
                </div>
                <div class="flex items-center space-x-3 text-slate-400">
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">UPI</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">RuPay</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">Visa</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">Mastercard</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">NetBanking</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-mono">COD</span>
                </div>
            </div>

        </div>
    </footer>

</body>
</html>
