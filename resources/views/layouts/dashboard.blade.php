<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} - {{ setting('name', 'OneStall') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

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
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Global SVG Safety Dimensions -->
    <style>
        svg { display: inline-block; vertical-align: middle; }
        svg:not([width]) { max-width: 100%; }
        .w-3 { width: 0.75rem !important; height: 0.75rem !important; }
        .w-3\.5 { width: 0.875rem !important; height: 0.875rem !important; }
        .w-4 { width: 1rem !important; height: 1rem !important; }
        .w-5 { width: 1.25rem !important; height: 1.25rem !important; }
        .w-6 { width: 1.5rem !important; height: 1.5rem !important; }
        .w-7 { width: 1.75rem !important; height: 1.75rem !important; }
        .w-8 { width: 2rem !important; height: 2rem !important; }
        .w-10 { width: 2.5rem !important; height: 2.5rem !important; }
        .w-12 { width: 3rem !important; height: 3rem !important; }
        .w-14 { width: 3.5rem !important; height: 3.5rem !important; }
        .w-16 { width: 4rem !important; height: 4rem !important; }
    </style>

    <!-- Force Clean High-Contrast Blue & White Theme (Matching User Reference Design) -->
    <script>
        document.documentElement.classList.remove('dark');
        try { localStorage.setItem('theme', 'light'); } catch(e) {}
    </script>


@php
    $portal = $portal ?? (request()->is('seller*') ? 'seller' : 'admin');
    $menuSections = config("menu.{$portal}", []);
    $isSeller = $portal === 'seller';

    $user = auth()->user();
    $seller = ($isSeller && $user) ? $user->seller : null;
    $sellerStores = collect();
    $currentActiveStore = null;
    $effectiveStore = null;
    $isStoreOpen = true;
    $pendingOrdersCount = 0;
    $quickLiveCount = 0;
    $sellerProductCount = 0;
    $pendingReturnsCount = 0;
    $lowStockCount = 0;
    $storefrontUrl = route('home');
    $unreadNotificationsCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
    $recentNotifications = auth()->check() ? auth()->user()->unreadNotifications()->latest()->limit(5)->get() : collect();

    if ($isSeller && $user) {
        $sellerStores = $user->accessibleStores();
        $activeStoreSessionId = session('seller_active_store_id');
        $currentActiveStore = $activeStoreSessionId ? $sellerStores->firstWhere('id', $activeStoreSessionId) : null;
        $effectiveStore = $currentActiveStore ?: $sellerStores->first();
        $isStoreOpen = $effectiveStore ? ($effectiveStore->status === \App\Enums\StoreStatus::ACTIVE) : true;
        if ($effectiveStore?->slug) {
            $storefrontUrl = route('store.show', $effectiveStore->slug);
        }

        if ($seller) {
            $sellerHeaderCounts = \Illuminate\Support\Facades\Cache::remember("seller_header_counts_{$seller->id}", 20, function () use ($seller) {
                return [
                    'pending_orders' => \App\Models\FulfilmentOrder::where('seller_id', $seller->id)
                        ->whereIn('status', ['placed', 'store_accepted', 'packing'])
                        ->count(),
                    'quick_live' => \App\Models\FulfilmentOrder::where('seller_id', $seller->id)
                        ->where('fulfilment_type', \App\Enums\FulfilmentType::QUICK)
                        ->whereIn('status', ['placed', 'store_accepted', 'packing'])
                        ->count(),
                    'products' => \App\Models\Product::where('seller_id', $seller->id)->count(),
                    'pending_returns' => \App\Models\OrderReturn::forSeller($seller->id)
                        ->whereIn('status', ['requested', 'approved', 'in_transit'])
                        ->count(),
                    'low_stock' => \App\Models\Inventory::whereHas('location', fn($q) => $q->where('seller_id', $seller->id))
                        ->whereRaw('(quantity_on_hand - quantity_reserved) <= low_stock_threshold')
                        ->count(),
                ];
            });

            $pendingOrdersCount = $sellerHeaderCounts['pending_orders'];
            $quickLiveCount = $sellerHeaderCounts['quick_live'];
            $sellerProductCount = $sellerHeaderCounts['products'];
            $pendingReturnsCount = $sellerHeaderCounts['pending_returns'];
            $lowStockCount = $sellerHeaderCounts['low_stock'];
        }
    }
@endphp

<script>
    function dashboardLayout(config) {
        return {
            mobileSidebarOpen: false,
            sidebarCollapsed: localStorage.getItem('sidebar_collapsed') === 'true',
            darkMode: document.documentElement.classList.contains('dark'),
            isSeller: Boolean(config.isSeller),
            pendingOrdersCount: Number(config.pendingOrdersCount) || 0,
            quickLiveCount: Number(config.quickLiveCount) || 0,
            isStoreOpen: Boolean(config.isStoreOpen),
            isTogglingStore: false,
            pollInterval: null,
            audioCtx: null,
            soundMuted: localStorage.getItem('seller_sound_muted') === 'true',
            toasts: [],

            init() {
                if (config.successMessage) {
                    this.addToast(config.successMessage, 'success');
                }
                if (config.infoMessage) {
                    this.addToast(config.infoMessage, 'info');
                }
                if (config.errorMessage) {
                    this.addToast(config.errorMessage, 'danger');
                }
                window.addEventListener('click', () => {
                    if (this.isSeller) this.initAudio();
                }, { once: true });
                window.addEventListener('toast', (e) => {
                    this.addToast(e.detail.message, e.detail.type || 'success');
                });
                if (this.isSeller) {
                    this.pollInterval = setInterval(() => this.checkPendingOrders(), 20000);
                }
            },

            toggleDarkMode() {
                this.darkMode = !this.darkMode;
                if (this.darkMode) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }
            },

            toggleSidebar() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('sidebar_collapsed', this.sidebarCollapsed);
            },

            addToast(message, type = 'success') {
                const id = Date.now();
                this.toasts.push({ id, message, type });
                setTimeout(() => { this.removeToast(id); }, 4000);
            },

            removeToast(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            },

            toggleSound() {
                this.soundMuted = !this.soundMuted;
                localStorage.setItem('seller_sound_muted', this.soundMuted);
                this.addToast(this.soundMuted ? 'Order alerts muted' : 'Order alerts unmuted', 'info');
            },

            initAudio() {
                if (!this.audioCtx) {
                    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    if (AudioContextClass) {
                        this.audioCtx = new AudioContextClass();
                    }
                }
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
            },

            async toggleStoreStatus(storeId) {
                if (this.isTogglingStore) return;
                this.isTogglingStore = true;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const res = await fetch(config.toggleStoreUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ store_id: storeId })
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.isStoreOpen = data.is_open;
                        this.addToast(data.message, data.is_open ? 'success' : 'warning');
                    } else {
                        this.addToast(data.message || 'Error updating status', 'danger');
                    }
                } catch (e) {
                    this.addToast('Failed to toggle store status', 'danger');
                } finally {
                    this.isTogglingStore = false;
                }
            },

            async checkPendingOrders() {
                if (!this.isSeller || !config.pendingCountUrl) return;
                try {
                    const res = await fetch(config.pendingCountUrl, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.has_fresh && data.pending_count > this.pendingOrdersCount) {
                            this.playOrderChime();
                            this.addToast('🔔 New order received! Total pending: ' + data.pending_count, 'warning');
                        }
                        this.pendingOrdersCount = data.pending_count;
                    }
                } catch (e) {}
            },

            playOrderChime() {
                if (this.soundMuted) return;
                try {
                    this.initAudio();
                    if (!this.audioCtx) return;
                    const ctx = this.audioCtx;
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    const now = ctx.currentTime;
                    osc.frequency.setValueAtTime(587.33, now);
                    osc.frequency.setValueAtTime(880, now + 0.15);
                    gain.gain.setValueAtTime(0.25, now);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.45);
                    osc.start(now);
                    osc.stop(now + 0.45);
                } catch (e) {
                    console.warn('Order chime notice:', e);
                }
            }
        };
    }
</script>
    @stack('styles')
</head>

<body 
    class="h-full flex flex-col font-sans antialiased bg-[#F4F7FB] text-slate-800 transition-colors duration-200"
    x-data="dashboardLayout({
        isSeller: {{ $isSeller ? 'true' : 'false' }},
        pendingOrdersCount: {{ (int) $pendingOrdersCount }},
        quickLiveCount: {{ (int) $quickLiveCount }},
        isStoreOpen: {{ $isStoreOpen ? 'true' : 'false' }},
        toggleStoreUrl: '{{ route('seller.store.toggle_status') }}',
        pendingCountUrl: '{{ route('seller.orders.pending_count') }}',
        successMessage: @js(session('success')),
        infoMessage: @js(session('info')),
        errorMessage: @js(session('error') ?? ($errors->any() ? $errors->first() : null))
    })"
>
    <!-- Toast Notification Overlay (Top Right) -->
    <div class="fixed top-4 right-4 z-50 flex flex-col space-y-2 pointer-events-none max-w-sm w-full px-4 sm:px-0">
        <template x-for="t in toasts" :key="t.id">
            <div 
                class="pointer-events-auto p-4 rounded-2xl shadow-2xl border text-xs font-semibold flex items-center justify-between space-x-3 transition-all duration-300 animate-slide-in-right"
                :class="{
                    'bg-emerald-500 text-white border-emerald-400': t.type === 'success',
                    'bg-rose-500 text-white border-rose-400': t.type === 'danger',
                    'bg-indigo-600 text-white border-indigo-500': t.type === 'info',
                    'bg-amber-500 text-slate-950 border-amber-400 font-bold': t.type === 'warning'
                }"
            >
                <div class="flex items-center space-x-2.5">
                    <template x-if="t.type === 'success'">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </template>
                    <template x-if="t.type === 'danger'">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </template>
                    <span x-text="t.message"></span>
                </div>
                <button @click="removeToast(t.id)" class="opacity-70 hover:opacity-100 transition p-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>

    <!-- Mobile Drawer Sidebar Backdrop -->
    <div 
        x-show="mobileSidebarOpen" 
        x-cloak 
        @click="mobileSidebarOpen = false" 
        class="fixed inset-0 z-40 bg-slate-950/75 backdrop-blur-xs lg:hidden transition-opacity"
    ></div>

    <div class="flex h-full w-full overflow-hidden">
        <!-- Sidebar Shell (Responsive Drawer on Mobile + Collapsible on Desktop) -->
        <aside 
            :class="{
                'translate-x-0': mobileSidebarOpen,
                '-translate-x-full': !mobileSidebarOpen,
                'lg:w-20': sidebarCollapsed,
                'lg:w-72': !sidebarCollapsed
            }"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200/80 transition-all duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto flex flex-col shrink-0 select-none shadow-xs"
        >
            <!-- Sidebar Header / Logo -->
            <div class="h-16 flex items-center justify-between px-3.5 border-b border-slate-200/80 bg-white shrink-0">
                <a href="{{ $isSeller ? route('seller.dashboard') : route('admin.dashboard') }}" class="flex items-center space-x-2.5 overflow-hidden">
                    <img 
                        x-show="!sidebarCollapsed"
                        src="{{ asset('images/onestall-logo.jpg') }}" 
                        alt="{{ setting('name', 'OneStall') }}" 
                        class="h-10 w-auto rounded-xl object-contain border border-slate-200/80 shadow-xs shrink-0 bg-white px-2 py-1"
                    >
                    <img 
                        x-show="sidebarCollapsed"
                        x-cloak
                        src="{{ asset('images/onestall-icon.png') }}" 
                        alt="{{ setting('name', 'OneStall') }}" 
                        class="w-10 h-10 rounded-xl object-contain border border-slate-200/80 shadow-xs shrink-0 bg-white p-0.5"
                    >
                </a>

                <!-- Desktop Collapse Button -->
                <button 
                    @click="toggleSidebar()" 
                    class="hidden lg:flex p-1.5 rounded-lg text-slate-400 hover:text-[#0056D2] hover:bg-blue-50 transition"
                    title="Toggle Sidebar Collapse"
                >
                    <svg class="w-4 h-4 transform transition-transform" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Mobile Close Button -->
                <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            @if($isSeller)
                <!-- SELLER NAVIGATION: 100% Complete Modules with Bold, High-Contrast Typography & Expandable Submenus (Matching Reference eda79832.jpg) -->
                <nav 
                    class="flex-1 px-3 py-3 space-y-1 overflow-y-auto overflow-x-hidden text-sm"
                    x-data="{
                        productsOpen: {{ request()->routeIs('seller.products*', 'seller.inventory*', 'seller.brands*') ? 'true' : 'false' }},
                        ordersOpen: {{ request()->routeIs('seller.orders*', 'seller.quick*', 'seller.shipments*') ? 'true' : 'false' }},
                        returnsOpen: {{ request()->routeIs('seller.returns*') ? 'true' : 'false' }},
                        paymentsOpen: {{ request()->routeIs('seller.payments*', 'seller.settlements*', 'seller.wallet*') ? 'true' : 'false' }},
                        outletsOpen: {{ request()->routeIs('seller.stores*', 'seller.staff*', 'seller.connections*') ? 'true' : 'false' }},
                        supportOpen: {{ request()->routeIs('seller.support*') ? 'true' : 'false' }}
                    }"
                >
                    <!-- 1. Dashboard -->
                    @php $isDashActive = request()->routeIs('seller.dashboard'); @endphp
                    <a 
                        href="{{ route('seller.dashboard') }}" 
                        class="flex items-center px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isDashActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Dashboard"
                    >
                        <svg class="w-5 h-5 shrink-0 mr-3 {{ $isDashActive ? 'text-white' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                    </a>

                    <!-- 1b. Quick Commerce Live Shortcut (Direct Visibility) -->
                    @php $isQuickTopActive = request()->routeIs('seller.quick*'); @endphp
                    <a 
                        href="{{ route('seller.quick.live') }}" 
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isQuickTopActive ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/25 font-extrabold' : 'text-amber-800 bg-amber-50/70 hover:bg-amber-100/80 border border-amber-200/70' }}"
                        title="Quick Commerce Live Console"
                    >
                        <div class="flex items-center min-w-0">
                            <svg class="w-5 h-5 shrink-0 mr-3 {{ $isQuickTopActive ? 'text-white' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Quick Commerce Live</span>
                        </div>
                        @if($quickLiveCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-2 py-0.5 text-[10px] font-black rounded-full {{ $isQuickTopActive ? 'bg-white text-amber-600' : 'bg-amber-500 text-white' }}">
                                {{ $quickLiveCount }}
                            </span>
                        @endif
                    </a>

                    <!-- 2. My Products (Collapsible Accordion Group) -->
                    @php 
                        $isProductsGroupActive = request()->routeIs('seller.products*', 'seller.inventory*', 'seller.brands*');
                        $isAddProductActive = request()->routeIs('seller.products.create');
                        $isListingsActive = request()->routeIs('seller.products.index') && !request()->has('status');
                        $isDraftActive = request()->routeIs('seller.products.index') && request('status') === 'draft';
                        $isBulkActive = request()->routeIs('seller.inventory*');
                        $isBrandActive = request()->routeIs('seller.brands*');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="productsOpen = !productsOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ ($isProductsGroupActive && !$isDashActive) ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="My Products"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ ($isProductsGroupActive && !$isDashActive) ? 'text-[#0056D2]' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">My Products</span>
                            </div>
                            <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="productsOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Accordion Submenu Items -->
                        <div x-show="productsOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <!-- + Add New Product (Active Reference State: soft blue pill #EBF3FF, blue text, bold) -->
                            <a 
                                href="{{ route('seller.products.create') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isAddProductActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <div class="w-4 h-4 rounded-full flex items-center justify-center mr-2.5 {{ $isAddProductActive ? 'bg-[#0056D2] text-white' : 'text-slate-500' }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <span>Add New Product</span>
                            </a>

                            <!-- My Listings -->
                            <a 
                                href="{{ route('seller.products.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isListingsActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                                <span>My Listings</span>
                            </a>

                            <!-- Draft Products -->
                            <a 
                                href="{{ route('seller.products.index', ['status' => 'draft']) }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isDraftActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>Draft Products</span>
                            </a>

                            <!-- Bulk Upload Products (CSV/Excel) -->
                            <a 
                                href="{{ route('seller.connections.csv') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('seller.connections.csv*') ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Bulk Upload Products</span>
                            </a>

                            <!-- Inventory & Stock -->
                            <a 
                                href="{{ route('seller.inventory.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isBulkActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <span>Inventory &amp; Stock</span>
                            </a>

                            <!-- Brand Registry & Approvals -->
                            <a 
                                href="{{ route('seller.brands.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isBrandActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 {{ $isBrandActive ? 'text-[#0056D2]' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span>Brand Registry</span>
                            </a>
                        </div>
                    </div>

                    <!-- 3. Orders (Collapsible Accordion with Submenus + Red Badge) -->
                    @php 
                        $isOrdersGroupActive = request()->routeIs('seller.orders*', 'seller.quick*', 'seller.shipments*');
                        $isOrdersIndex = request()->routeIs('seller.orders.index');
                        $isQuickLive = request()->routeIs('seller.quick*');
                        $isShipments = request()->routeIs('seller.shipments*');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="ordersOpen = !ordersOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ ($isOrdersGroupActive && !$isDashActive) ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="Orders & Logistics"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ ($isOrdersGroupActive && !$isDashActive) ? 'text-[#0056D2]' : 'text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1.2"></circle><circle cx="20" cy="21" r="1.2"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">Orders</span>
                            </div>
                            <div x-show="!sidebarCollapsed" class="flex items-center space-x-2">
                                <span 
                                    x-show="pendingOrdersCount > 0"
                                    x-cloak
                                    class="px-2 py-0.5 text-[10px] font-black rounded-full bg-rose-500 text-white shadow-xs"
                                    x-text="pendingOrdersCount"
                                >
                                    @if($pendingOrdersCount > 0)
                                        {{ $pendingOrdersCount }}
                                    @endif
                                </span>
                                <svg class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="ordersOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>

                        <!-- Orders Submenus -->
                        <div x-show="ordersOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <a 
                                href="{{ route('seller.orders.index') }}" 
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isOrdersIndex ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>Orders Console</span>
                                </div>
                            </a>

                            <a 
                                href="{{ route('seller.quick.live') }}" 
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isQuickLive ? 'bg-amber-50 text-amber-800 font-black border border-amber-200 shadow-2xs' : 'text-slate-700 hover:text-amber-700 hover:bg-amber-50/70' }}"
                            >
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2.5 {{ $isQuickLive ? 'text-amber-600' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>Quick Live Console</span>
                                </div>
                                @if($quickLiveCount > 0)
                                    <span class="px-1.5 py-0.5 text-[10px] font-black rounded-full bg-amber-500 text-white">
                                        {{ $quickLiveCount }}
                                    </span>
                                @endif
                            </a>

                            <a 
                                href="{{ route('seller.shipments.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isShipments ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                <span>Shipments & Cargo</span>
                            </a>
                        </div>
                    </div>

                    <!-- 4. Returns & Refunds (Accordion Group) -->
                    @php 
                        $isReturnsActive = request()->routeIs('seller.returns*');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="returnsOpen = !returnsOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isReturnsActive ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="Returns & Refunds"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ $isReturnsActive ? 'text-[#0056D2]' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">Returns & Refunds</span>
                            </div>
                            <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="returnsOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <div x-show="returnsOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <a 
                                href="{{ route('seller.returns.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isReturnsActive ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                                <span>Returns & RMA Ledger</span>
                            </a>
                        </div>
                    </div>

                    <!-- 5. Payments (Collapsible Accordion with Payouts, Ledger, Wallet) -->
                    @php 
                        $isPaymentsGroupActive = request()->routeIs('seller.payments*', 'seller.settlements*', 'seller.wallet*');
                        $isSettlements = request()->routeIs('seller.settlements*');
                        $isLedger = request()->routeIs('seller.payments*');
                        $isWallet = request()->routeIs('seller.wallet*');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="paymentsOpen = !paymentsOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isPaymentsGroupActive ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="Payments & Settlements"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ $isPaymentsGroupActive ? 'text-[#0056D2]' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">Payments</span>
                            </div>
                            <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="paymentsOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Payments Submenus -->
                        <div x-show="paymentsOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <a 
                                href="{{ route('seller.settlements.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isSettlements ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Payouts & Settlements</span>
                            </a>
                            <a 
                                href="{{ route('seller.payments.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isLedger ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>Earnings Ledger</span>
                            </a>
                            <a 
                                href="{{ route('seller.wallet.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isWallet ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l5 6M9 4h6"/></svg>
                                <span>Wallet & Withdrawals</span>
                            </a>
                        </div>
                    </div>

                    <!-- 6. Advertisements & Campaigns (Meesho-Style Ads) -->
                    @php $isAdsActive = request()->routeIs('seller.campaigns*'); @endphp
                    <a 
                        href="{{ route('seller.campaigns.index') }}" 
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isAdsActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Advertisements & Promotions"
                    >
                        <div class="flex items-center min-w-0">
                            <svg class="w-5 h-5 shrink-0 mr-3 {{ $isAdsActive ? 'text-white' : 'text-[#0056D2]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Advertisements (Ads)</span>
                        </div>
                        <span x-show="!sidebarCollapsed" class="ml-2 px-1.5 py-0.5 text-[10px] font-black rounded-md {{ $isAdsActive ? 'bg-white/20 text-white' : 'bg-blue-100 text-[#0056D2]' }}">NEW</span>
                    </a>

                    <!-- 7. Performance & Reports -->
                    @php $isReportsActive = request()->routeIs('seller.stores.reports*'); @endphp
                    <a 
                        href="{{ route('seller.stores.reports') }}" 
                        class="flex items-center px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isReportsActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Performance & Store Analytics"
                    >
                        <svg class="w-5 h-5 shrink-0 mr-3 {{ $isReportsActive ? 'text-white' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Performance</span>
                    </a>

                    <!-- 7. Store Settings (Store Profile, Staff, Feeds) -->
                    @php 
                        $isStoresGroupActive = request()->routeIs('seller.stores*', 'seller.staff*', 'seller.connections*');
                        $isStores = request()->routeIs('seller.stores.index*');
                        $isStaff = request()->routeIs('seller.staff*');
                        $isConnections = request()->routeIs('seller.connections*');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="outletsOpen = !outletsOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isStoresGroupActive ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="Store & Settings"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ $isStoresGroupActive ? 'text-[#0056D2]' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">Store Settings</span>
                            </div>
                            <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="outletsOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Store Settings Submenus -->
                        <div x-show="outletsOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <a 
                                href="{{ route('seller.stores.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isStores ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Store Profile</span>
                            </a>
                            <a 
                                href="{{ route('seller.staff.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isStaff ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Store Staff & Roles</span>
                            </a>
                            <a 
                                href="{{ route('seller.connections.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isConnections ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 shrink-0 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                                <span>Sync Website (Shopify/Woo/API)</span>
                            </a>
                        </div>
                    </div>

                    <!-- 8. Profile -->
                    @php $isProfileActive = request()->routeIs('seller.profile*'); @endphp
                    <a 
                        href="{{ route('seller.profile') }}" 
                        class="flex items-center px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isProfileActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Profile"
                    >
                        <svg class="w-5 h-5 shrink-0 mr-3 {{ $isProfileActive ? 'text-white' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Profile</span>
                    </a>

                    <!-- 9. Support (Collapsible Accordion with Tickets, Help) -->
                    @php 
                        $isSupportGroupActive = request()->routeIs('seller.support*');
                        $isSupportIndex = request()->routeIs('seller.support.index');
                        $isSupportCreate = request()->routeIs('seller.support.create');
                    @endphp
                    <div class="space-y-1">
                        <button 
                            @click="supportOpen = !supportOpen" 
                            type="button" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isSupportGroupActive ? 'text-[#0056D2] bg-blue-50/80 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                            title="Support Desk"
                        >
                            <div class="flex items-center min-w-0">
                                <svg class="w-5 h-5 shrink-0 mr-3 {{ $isSupportGroupActive ? 'text-[#0056D2]' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 18v-6a9 9 0 0118 0v6M3 18a3 3 0 003 3h1a1 1 0 001-1v-4a1 1 0 00-1-1H4a1 1 0 00-1 1zm18 0a3 3 0 01-3 3h-1a1 1 0 01-1-1v-4a1 1 0 011-1h3a1 1 0 011 1z"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" class="truncate">Support</span>
                            </div>
                            <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-slate-500 transform transition-transform duration-200" :class="supportOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Support Submenus -->
                        <div x-show="supportOpen && !sidebarCollapsed" x-collapse class="pl-6 pr-1 py-1 space-y-1">
                            <a 
                                href="{{ route('seller.support.index') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isSupportIndex ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>Support Desk Tickets</span>
                            </a>
                            <a 
                                href="{{ route('seller.support.create') }}" 
                                class="flex items-center px-3 py-2 rounded-xl text-xs font-bold transition-all duration-150 {{ $isSupportCreate ? 'bg-[#EBF3FF] text-[#0056D2] font-black border border-blue-200 shadow-2xs' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/60' }}"
                            >
                                <svg class="w-4 h-4 mr-2.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Raise New Ticket</span>
                            </a>
                        </div>
                    </div>

                    <!-- 10. Notifications -->
                    @php $isNotifActive = request()->routeIs('seller.notifications*', 'notifications*'); @endphp
                    <a 
                        href="{{ route('seller.notifications.index') }}" 
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isNotifActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Notifications"
                    >
                        <div class="flex items-center min-w-0">
                            <svg class="w-5 h-5 shrink-0 mr-3 {{ $isNotifActive ? 'text-white' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Notifications</span>
                        </div>
                        @if($unreadNotificationsCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-2 py-0.5 text-[10px] font-black rounded-full {{ $isNotifActive ? 'bg-white text-[#0056D2]' : 'bg-rose-500 text-white' }}">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>
                        @endif
                    </a>

                    <!-- 11. Settings -->
                    @php $isSettingsActive = request()->routeIs('seller.store.edit'); @endphp
                    <a 
                        href="{{ route('seller.store.edit') }}" 
                        class="flex items-center px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition-all duration-150 {{ $isSettingsActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-800 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                        title="Storefront & Shop Settings"
                    >
                        <svg class="w-5 h-5 shrink-0 mr-3 {{ $isSettingsActive ? 'text-white' : 'text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Settings</span>
                    </a>

                    <!-- 12. Logout -->
                    <form method="POST" action="{{ route('seller.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-3.5 py-2.5 rounded-xl font-bold text-[13px] text-slate-800 hover:text-rose-600 hover:bg-rose-50/80 transition-all duration-150" title="Logout">
                            <svg class="w-5 h-5 shrink-0 mr-3 text-slate-600 group-hover:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">Logout</span>
                        </button>
                    </form>
                </nav>
            @else
                <!-- ADMIN NAVIGATION (Modern Clean Blue/White Theme) -->
                <nav class="flex-1 px-3 py-3 space-y-4 overflow-y-auto overflow-x-hidden text-sm">
                    @foreach($menuSections as $section)
                        <div class="space-y-1">
                            @if(!empty($section['section']))
                                <div x-show="!sidebarCollapsed" class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    {{ $section['section'] }}
                                </div>
                            @endif

                            @foreach($section['items'] as $item)
                                @php
                                    $hasPermission = true;
                                    if (!empty($item['can'])) {
                                        $hasPermission = auth()->check() && auth()->user()->can($item['can']);
                                    }
                                    $isActive = request()->routeIs($item['active'] ?? '');
                                    $badgeText = $item['badge'] ?? null;
                                @endphp

                                @if($hasPermission)
                                    <a 
                                        href="{{ \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#' }}"
                                        class="flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs transition-all duration-150 {{ $isActive ? 'bg-[#0056D2] text-white shadow-sm shadow-blue-600/25 font-extrabold' : 'text-slate-700 hover:text-[#0056D2] hover:bg-blue-50/70' }}"
                                        title="{{ $item['title'] }}"
                                    >
                                        <div class="flex items-center min-w-0">
                                            <div class="shrink-0 mr-3 {{ $isActive ? 'text-white' : 'text-slate-500' }}">
                                                @if($item['icon'] === 'home')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                                @elseif($item['icon'] === 'cube')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                @elseif($item['icon'] === 'truck')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                                @elseif($item['icon'] === 'users')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                                @elseif($item['icon'] === 'chart-bar')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                                @elseif($item['icon'] === 'store' || $item['icon'] === 'building-storefront')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                @elseif($item['icon'] === 'puzzle')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                                                @elseif($item['icon'] === 'tag')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                                @elseif($item['icon'] === 'cog')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                @elseif($item['icon'] === 'photograph')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                @elseif($item['icon'] === 'ticket')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                                @elseif($item['icon'] === 'sparkles')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                                @elseif($item['icon'] === 'bolt')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                                @elseif($item['icon'] === 'refresh')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                @elseif($item['icon'] === 'map-pin')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                @elseif($item['icon'] === 'credit-card')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                                @elseif($item['icon'] === 'currency-rupee')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-9h6"/></svg>
                                                @elseif($item['icon'] === 'chat-bubble')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                                @elseif($item['icon'] === 'document-text')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                @elseif($item['icon'] === 'shield-check')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                @elseif($item['icon'] === 'lock-closed')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                @elseif($item['icon'] === 'arrow-path')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                                @endif
                                            </div>
                                            <span x-show="!sidebarCollapsed" class="truncate">{{ $item['title'] }}</span>
                                        </div>
                                        @if($badgeText)
                                            <span x-show="!sidebarCollapsed" class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-white text-[#0056D2]' : 'bg-blue-100 text-[#0056D2]' }}">
                                                {{ $badgeText }}
                                            </span>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </nav>
            @endif

            <!-- Bottom Illustrated Promo Box (Matches Reference Design eda79832.jpg) -->
            <div x-show="!sidebarCollapsed" class="p-3 mx-3 mb-3 bg-[#F0F6FF] border border-blue-100 rounded-2xl text-center shrink-0">
                <div class="w-16 h-12 mx-auto mb-1 flex items-center justify-center">
                    <svg class="w-12 h-12" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Store Roof Awning with Blue & White stripes -->
                        <path d="M10 24L14 12H50L54 24H10Z" fill="#0056D2"/>
                        <path d="M14 12H20L18 24H10L14 12Z" fill="#0044A8"/>
                        <path d="M26 12H32L31 24H24L26 12Z" fill="#FFFFFF"/>
                        <path d="M38 12H44L44 24H37L38 12Z" fill="#FFFFFF"/>
                        <path d="M44 12H50L54 24H48L44 12Z" fill="#0044A8"/>
                        <!-- Scallop edges -->
                        <circle cx="14" cy="24" r="3.5" fill="#0044A8"/>
                        <circle cx="21" cy="24" r="3" fill="#0056D2"/>
                        <circle cx="28" cy="24" r="3" fill="#FFFFFF"/>
                        <circle cx="35" cy="24" r="3" fill="#0056D2"/>
                        <circle cx="42" cy="24" r="3" fill="#FFFFFF"/>
                        <circle cx="50" cy="24" r="3.5" fill="#0044A8"/>
                        <!-- Store Body -->
                        <rect x="14" y="27" width="36" height="23" rx="2" fill="#E2EDFD" stroke="#93C5FD" stroke-width="1.5"/>
                        <!-- Door -->
                        <rect x="26" y="34" width="12" height="16" rx="1.5" fill="#0056D2"/>
                        <circle cx="35" cy="42" r="1" fill="#FFFFFF"/>
                        <!-- Window -->
                        <rect x="41" y="34" width="7" height="8" rx="1" fill="#FFFFFF" stroke="#93C5FD"/>
                        <!-- Base Shadow -->
                        <ellipse cx="32" cy="53" rx="22" ry="3" fill="#BFDBFE" opacity="0.6"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-slate-800 leading-snug">
                    Grow Your Business<br><span class="text-[#0056D2]">with OneStall</span>
                </p>
                <a 
                    href="{{ $isSeller ? route('seller.products.create') : route('admin.reports.index') }}" 
                    class="mt-2 block w-full py-1.5 px-3 bg-[#0056D2] hover:bg-[#0044A8] text-white text-[11px] font-bold rounded-lg shadow-xs transition"
                >
                    {{ $isSeller ? 'Start Selling Now →' : 'View Reports →' }}
                </a>
            </div>
        </aside>

        <!-- Main Content Column -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F4F7FB]">
            <!-- Header (Solid Crisp White, Matches Reference Image eda79832.jpg) -->
            <header class="h-16 bg-white border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 shadow-2xs shrink-0">
                <!-- Left: Hamburger Menu Icon + Wide Rounded Search Bar -->
                <div class="flex items-center space-x-3 sm:space-x-4 flex-1 max-w-xl">
                    <button 
                        @click="mobileSidebarOpen = !mobileSidebarOpen" 
                        class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition lg:hidden"
                        title="Toggle Menu"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <!-- Wide Search Bar (Matching Reference Image eda79832.jpg) -->
                    <form 
                        method="GET" 
                        action="{{ $isSeller ? route('seller.orders.index') : route('admin.orders.index') }}" 
                        class="relative w-full max-w-md hidden sm:block"
                    >
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search products, orders..." 
                            class="w-full pl-9 pr-4 py-2 text-xs bg-[#F4F7FB] border border-slate-200/80 rounded-xl focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-blue-500/15 text-slate-800 placeholder-slate-400 transition"
                        />
                    </form>
                </div>

                <!-- Right: Status / Notifications Bell / User Profile -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    @if($isSeller)
                        <!-- Live Store Status Toggle Pill -->
                        <button 
                            type="button"
                            @click="toggleStoreStatus('{{ $effectiveStore?->id }}')"
                            :disabled="isTogglingStore"
                            class="hidden md:inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition shadow-2xs"
                            :class="isStoreOpen ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-slate-100 text-slate-600 border-slate-300'"
                            title="Click to toggle store open/close for incoming orders"
                        >
                            <span 
                                class="w-2 h-2 rounded-full" 
                                :class="isStoreOpen ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'"
                            ></span>
                            <span x-show="!isTogglingStore" x-text="isStoreOpen ? 'Store Open' : 'Store Closed'"></span>
                            <span x-show="isTogglingStore" class="text-[10px]">Updating...</span>
                        </button>
                    @endif

                    <!-- Notifications Bell with Red Badge Pill (Matches Reference Image eda79832.jpg) -->
                    @php
                        $unreadNotificationsCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
                        $recentNotifications = auth()->check() ? auth()->user()->unreadNotifications()->latest()->limit(5)->get() : collect();
                    @endphp
                    <x-dropdown align="right" width="80">
                        <x-slot name="trigger">
                            <button class="relative p-2 rounded-xl text-slate-600 hover:text-[#0056D2] hover:bg-blue-50 transition" title="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                @if($unreadNotificationsCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-rose-500 rounded-full flex items-center justify-center shadow-xs">
                                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-800">Alerts & Notifications</span>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $unreadNotificationsCount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $unreadNotificationsCount }} New
                                </span>
                            </div>
                            <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
                                @forelse($recentNotifications as $rn)
                                    <a href="{{ $rn->data['action_url'] ?? route('notifications.index') }}" class="p-3.5 block hover:bg-slate-50 transition">
                                        <div class="flex items-center justify-between text-xs font-bold text-slate-900">
                                            <span>{{ $rn->data['title'] ?? 'Notification' }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $rn->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $rn->data['message'] ?? '' }}</p>
                                    </a>
                                @empty
                                    <div class="p-4 text-center text-xs text-slate-400">
                                        No unread notifications.
                                    </div>
                                @endforelse
                            </div>
                            <div class="p-2 border-t border-slate-100 flex items-center justify-between text-xs">
                                @if($unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('notifications.mark_all_read') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="font-semibold text-blue-600 hover:underline">Mark all read</button>
                                    </form>
                                @else
                                    <span></span>
                                @endif
                                <a href="{{ $isSeller ? route('seller.notifications.index') : route('notifications.index') }}" class="font-bold text-[#0056D2] hover:underline">View All</a>
                            </div>
                        </x-slot>
                    </x-dropdown>

                    <!-- User Profile Dropdown (Matches Reference Image: Royal Blue S Avatar + Name + Subtitle) -->
                    @php
                        $userName = auth()->check() ? auth()->user()->name : ($isSeller ? 'Sanjeev Mishra' : 'Admin User');
                        $userInitial = strtoupper(substr($userName, 0, 1));
                        $userSubtitle = $isSeller ? ($seller?->seller_code ? 'Seller ID: ' . $seller->seller_code : 'Seller ID: SZ12345') : 'Super Admin';
                    @endphp
                    <x-dropdown align="right" width="60">
                        <x-slot name="trigger">
                            <button class="flex items-center space-x-2.5 px-2 py-1.5 rounded-xl hover:bg-blue-50/70 transition">
                                <div class="w-9 h-9 rounded-full bg-[#0056D2] text-white font-bold flex items-center justify-center text-sm shadow-xs shrink-0">
                                    {{ $userInitial }}
                                </div>
                                <div class="hidden md:block text-left leading-tight">
                                    <div class="text-xs font-bold text-slate-900 truncate max-w-[130px]">
                                        {{ $userName }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-medium">
                                        {{ $userSubtitle }}
                                    </div>
                                </div>
                                <svg class="w-3.5 h-3.5 text-slate-400 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $userName }}</p>
                                <p class="text-[11px] text-slate-400 truncate mb-1">
                                    {{ $isSeller ? ($seller?->business_name ?? auth()->user()?->email) : auth()->user()?->email }}
                                </p>
                                @if($isSeller)
                                    <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ● Active Seller
                                    </span>
                                @else
                                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">
                                        Super Admin
                                    </span>
                                @endif
                            </div>

                            <div class="py-1 text-xs font-medium">
                                @if($isSeller)
                                    <a href="{{ route('seller.profile') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-slate-700 transition">
                                        My Profile
                                    </a>
                                    <a href="{{ route('seller.profile') }}#security" class="flex items-center px-4 py-2 hover:bg-slate-50 text-slate-700 transition">
                                        Password &amp; Security
                                    </a>
                                    <a href="{{ route('seller.store.edit') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-slate-700 transition">
                                        Storefront Settings
                                    </a>
                                    <a href="{{ route('seller.settlements.index') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-slate-700 transition">
                                        Earnings & Payouts
                                    </a>
                                    <a href="{{ $storefrontUrl }}" target="_blank" class="flex items-center px-4 py-2 hover:bg-slate-50 text-[#0056D2] font-semibold transition">
                                        Public Storefront ↗
                                    </a>
                                @else
                                    <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-slate-700 transition">
                                        My Profile &amp; Password
                                    </a>
                                    <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-2 hover:bg-slate-50 text-[#0056D2] font-semibold transition">
                                        Customer Storefront ↗
                                    </a>
                                @endif

                                @if(auth()->check() && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin')))
                                    <div class="border-t border-slate-100 my-1"></div>
                                    @if($isSeller)
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-blue-600 font-bold transition">
                                            Switch to Admin Central
                                        </a>
                                    @else
                                        <a href="{{ route('seller.dashboard') }}" class="flex items-center px-4 py-2 hover:bg-slate-50 text-emerald-600 font-bold transition">
                                            Switch to Seller Studio
                                        </a>
                                    @endif
                                @endif

                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ $isSeller ? route('seller.logout') : route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center space-x-2 px-4 py-2 hover:bg-rose-50 text-rose-600 font-semibold transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <!-- Main Body View Container -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
