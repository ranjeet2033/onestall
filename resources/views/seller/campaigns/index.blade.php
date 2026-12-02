@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Advertisements & Campaigns'])

@section('content')
<div class="space-y-6" x-data="{
    createModalOpen: false,
    selectedProducts: [],
    budgetAmount: 500,
    biddingStrategy: 'auto',
    cpcBid: 1.50,
    durationType: 'continuous',
    productSearch: '',
    
    // Meesho Estimator dynamic values
    get estViews() {
        return Math.round(this.budgetAmount * 45).toLocaleString('en-IN');
    },
    get estClicks() {
        return Math.round(this.budgetAmount * 1.75).toLocaleString('en-IN');
    },
    get estOrders() {
        return Math.max(1, Math.round(this.budgetAmount * 0.055));
    },
    get estRevenue() {
        return Math.round(this.budgetAmount * 4.2).toLocaleString('en-IN');
    },
    
    toggleProduct(id) {
        if (this.selectedProducts.includes(id)) {
            this.selectedProducts = this.selectedProducts.filter(item => item !== id);
        } else {
            this.selectedProducts.push(id);
        }
    },
    selectAll(ids) {
        this.selectedProducts = [...ids];
    },
    deselectAll() {
        this.selectedProducts = [];
    }
}">

    <!-- 1. Header Banner (Meesho-Style Ads Console) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0056D2] via-[#0D62DD] to-[#1E75F5] p-6 sm:p-8 text-white shadow-lg shadow-blue-900/15">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-black tracking-wide uppercase text-blue-50">
                    <svg class="w-3.5 h-3.5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/>
                    </svg>
                    <span>Meesho-Style Growth Engine</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Advertisements & Catalog Promotions
                </h1>
                <p class="text-sm sm:text-base text-blue-100 font-medium">
                    Boost your catalog visibility across OneStall search, category pages, and high-converting recommendation carousels.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button 
                    type="button" 
                    @click="createModalOpen = true"
                    class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white text-[#0056D2] hover:bg-blue-50 font-black text-sm shadow-md transition-all duration-150 transform hover:-translate-y-0.5 active:translate-y-0"
                >
                    <svg class="w-5 h-5 mr-2 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>+ Create New Campaign</span>
                </button>
            </div>
        </div>

        <!-- Decorative background circles -->
        <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute right-1/3 -top-12 w-48 h-48 rounded-full bg-blue-400/20 blur-xl pointer-events-none"></div>
    </div>

    <!-- 2. Performance Metrics Telemetry (Meesho 6-Card Dashboard) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <!-- Total Spend -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Ad Spend</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">₹{{ number_format($metrics['total_spend'], 2) }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Total ad budget utilized</div>
            </div>
        </div>

        <!-- Total Ad Sales -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Ad Sales</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-emerald-600 tracking-tight">₹{{ number_format($metrics['total_revenue'], 2) }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Direct catalog sales</div>
            </div>
        </div>

        <!-- ROAS -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">ROAS</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $metrics['roas'] }}x</span>
                    @if($metrics['roas'] >= 3.0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-700">HIGH</span>
                    @endif
                </div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Return on Ad Spend</div>
            </div>
        </div>

        <!-- Impressions / Views -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Views</span>
                <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ number_format($metrics['views']) }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Catalog impressions</div>
            </div>
        </div>

        <!-- Clicks & CTR -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Clicks</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ number_format($metrics['clicks']) }}</div>
                <div class="text-[11px] font-semibold text-amber-600 mt-1">CTR: {{ $metrics['ctr'] }}%</div>
            </div>
        </div>

        <!-- Orders -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Ad Orders</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-indigo-600 tracking-tight">{{ number_format($metrics['orders']) }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Orders generated</div>
            </div>
        </div>
    </div>

    <!-- 3. Tabs Navigation & Search Toolbar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Tabs -->
            <div class="flex items-center space-x-1 border-b sm:border-b-0 border-slate-100 pb-2 sm:pb-0 overflow-x-auto">
                <a 
                    href="{{ route('seller.campaigns.index', ['tab' => 'all', 'search' => request('search')]) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-150 {{ $tab === 'all' ? 'bg-[#0056D2] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    All Campaigns ({{ $metrics['all_count'] }})
                </a>
                <a 
                    href="{{ route('seller.campaigns.index', ['tab' => 'active', 'search' => request('search')]) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-150 {{ $tab === 'active' ? 'bg-[#0056D2] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>
                    Live / Active ({{ $metrics['active_count'] }})
                </a>
                <a 
                    href="{{ route('seller.campaigns.index', ['tab' => 'paused', 'search' => request('search')]) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-150 {{ $tab === 'paused' ? 'bg-[#0056D2] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span>
                    Paused ({{ $metrics['paused_count'] }})
                </a>
                <a 
                    href="{{ route('seller.campaigns.index', ['tab' => 'completed', 'search' => request('search')]) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-150 {{ $tab === 'completed' ? 'bg-[#0056D2] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="inline-block w-2 h-2 rounded-full bg-slate-400 mr-1.5"></span>
                    Completed ({{ $metrics['completed_count'] }})
                </a>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('seller.campaigns.index') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="relative w-full sm:w-64">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Search campaign name..."
                        class="w-full pl-9 pr-3 py-2 text-xs font-medium rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#0056D2] focus:border-transparent"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Filter
                </button>
                @if(request('search'))
                    <a href="{{ route('seller.campaigns.index', ['tab' => $tab]) }}" class="px-2.5 py-2 text-xs font-bold text-slate-500 hover:text-slate-800">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- 4. Campaigns Table (Meesho Format) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-black uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3 px-4">Status & Switch</th>
                        <th class="py-3 px-4">Campaign Name</th>
                        <th class="py-3 px-4">Catalog Promoted</th>
                        <th class="py-3 px-4">Daily Budget</th>
                        <th class="py-3 px-4">Views / Clicks</th>
                        <th class="py-3 px-4">Spend</th>
                        <th class="py-3 px-4">Sales Generated</th>
                        <th class="py-3 px-4">ROAS</th>
                        <th class="py-3 px-4">Orders</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($campaigns as $camp)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <!-- Status / Toggle -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('seller.campaigns.toggle', $camp) }}" method="POST" class="inline">
                                        @csrf
                                        <button 
                                            type="submit" 
                                            title="{{ $camp->status === 'active' ? 'Click to Pause Campaign' : 'Click to Resume Campaign' }}"
                                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $camp->status === 'active' ? 'bg-[#0056D2]' : 'bg-slate-300' }}"
                                        >
                                            <span 
                                                class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out {{ $camp->status === 'active' ? 'translate-x-4' : 'translate-x-0' }}"
                                            ></span>
                                        </button>
                                    </form>

                                    @if($camp->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 animate-pulse"></span>
                                            Live
                                        </span>
                                    @elseif($camp->status === 'paused')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">
                                            Paused
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-700">
                                            Ended
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Campaign Name & Duration -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $camp->name }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1.5">
                                    <span>#CMP-{{ str_pad((string)$camp->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span>•</span>
                                    <span>{{ $camp->start_date?->format('d M') }} - {{ $camp->end_date ? $camp->end_date->format('d M Y') : 'Continuous' }}</span>
                                </div>
                            </td>

                            <!-- Promoted Products Stack -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center -space-x-2 overflow-hidden">
                                    @foreach($camp->products->take(3) as $prod)
                                        <img 
                                            class="inline-block h-8 w-8 rounded-lg object-cover ring-2 ring-white border border-slate-200" 
                                            src="{{ $prod->primary_image_url }}" 
                                            alt="{{ $prod->title }}"
                                            title="{{ $prod->title }}"
                                        >
                                    @endforeach
                                    @if($camp->products->count() > 3)
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-blue-100 text-[#0056D2] font-black text-[10px] ring-2 ring-white">
                                            +{{ $camp->products->count() - 3 }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[10px] font-bold text-slate-500 mt-1">
                                    {{ $camp->products->count() }} {{ Str::plural('catalog', $camp->products->count()) }} active
                                </div>
                            </td>

                            <!-- Daily Budget -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900">₹{{ number_format($camp->daily_budget, 0) }}/day</div>
                                <div class="text-[10px] font-bold text-slate-400">
                                    {{ $camp->bidding_type === 'auto' ? 'Auto Smart Bid' : 'CPC ₹' . number_format($camp->cpc_bid ?? 1.5, 2) }}
                                </div>
                            </td>

                            <!-- Views & Clicks -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ number_format($camp->views_count) }} views</div>
                                <div class="text-[11px] text-slate-500">{{ number_format($camp->clicks_count) }} clicks ({{ $camp->ctr }}%)</div>
                            </td>

                            <!-- Spend -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-slate-900">
                                ₹{{ number_format($camp->spend, 2) }}
                            </td>

                            <!-- Sales Generated -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-emerald-600">
                                ₹{{ number_format($camp->revenue, 2) }}
                            </td>

                            <!-- ROAS -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md text-xs font-black {{ $camp->roas >= 3 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $camp->roas }}x
                                </span>
                            </td>

                            <!-- Orders -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-extrabold text-indigo-600">
                                {{ $camp->orders_count }}
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                <form action="{{ route('seller.campaigns.destroy', $camp) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this campaign?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Delete Campaign">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-[#0056D2] mx-auto flex items-center justify-center">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-black text-slate-800">No Advertising Campaigns Found</h3>
                                    <p class="text-xs text-slate-500">
                                        Boost your catalog discoverability like top Meesho sellers and get up to 5x more orders!
                                    </p>
                                    <button 
                                        type="button" 
                                        @click="createModalOpen = true"
                                        class="inline-flex items-center px-4 py-2.5 rounded-xl bg-[#0056D2] hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/20 transition"
                                    >
                                        + Create Your First Campaign
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>

    <!-- 5. Meesho-Style "Create Campaign" Modal Dialog -->
    <div 
        x-show="createModalOpen" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true"
    >
        <!-- Backdrop -->
        <div 
            x-show="createModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
            @click="createModalOpen = false"
        ></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div 
                x-show="createModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl"
            >
                <form action="{{ route('seller.campaigns.store') }}" method="POST">
                    @csrf

                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-[#0056D2] to-[#1E75F5] px-6 py-5 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white font-black">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black tracking-tight" id="modal-title">Launch Meesho-Style Ad Campaign</h3>
                                <p class="text-xs text-blue-100 font-medium">Select catalogs, set daily budget, and OneStall AI optimizes reach</p>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            @click="createModalOpen = false" 
                            class="text-white/80 hover:text-white p-2 rounded-xl hover:bg-white/10 transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Body (Two-Column Layout: Form + Meesho Estimator Widget) -->
                    <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 max-h-[75vh] overflow-y-auto">
                        <!-- Left 2 Cols: Configuration Steps -->
                        <div class="lg:col-span-2 space-y-6">
                            
                            <!-- 1. Campaign Name -->
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                    1. Campaign Name <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    required
                                    value="Boost Catalog Promo - {{ now()->format('M Y') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0056D2]"
                                    placeholder="e.g. Festive Sale Booster, Top Catalogs Nov"
                                >
                            </div>

                            <!-- 2. Catalog / Product Selection -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700">
                                        2. Select Catalogs to Advertise <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <button 
                                            type="button" 
                                            @click="selectAll([{{ $availableProducts->pluck('id')->implode(',') }}])"
                                            class="text-[11px] font-bold text-[#0056D2] hover:underline"
                                        >
                                            Select All ({{ $availableProducts->count() }})
                                        </button>
                                        <span class="text-slate-300">|</span>
                                        <button 
                                            type="button" 
                                            @click="deselectAll()"
                                            class="text-[11px] font-bold text-slate-500 hover:underline"
                                        >
                                            Deselect
                                        </button>
                                    </div>
                                </div>

                                <div class="relative mb-2">
                                    <input 
                                        type="text" 
                                        x-model="productSearch"
                                        placeholder="Search catalog or product name..."
                                        class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#0056D2]"
                                    >
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>

                                <!-- Product Catalog Scrollable List -->
                                <div class="border border-slate-200 rounded-2xl p-2 max-h-56 overflow-y-auto space-y-1.5 divide-y divide-slate-100">
                                    @forelse($availableProducts as $prod)
                                        <label 
                                            x-show="!productSearch || '{{ strtolower(addslashes($prod->title)) }}'.includes(productSearch.toLowerCase())"
                                            class="flex items-center justify-between p-2 rounded-xl hover:bg-blue-50/50 cursor-pointer transition select-none"
                                            :class="selectedProducts.includes({{ $prod->id }}) ? 'bg-blue-50/70 border border-blue-200' : ''"
                                        >
                                            <div class="flex items-center gap-3 min-w-0">
                                                <input 
                                                    type="checkbox" 
                                                    name="product_ids[]" 
                                                    value="{{ $prod->id }}"
                                                    :checked="selectedProducts.includes({{ $prod->id }})"
                                                    @change="toggleProduct({{ $prod->id }})"
                                                    class="w-4 h-4 rounded text-[#0056D2] border-slate-300 focus:ring-[#0056D2]"
                                                >
                                                <img 
                                                    src="{{ $prod->primary_image_url }}" 
                                                    alt="{{ $prod->title }}"
                                                    class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0"
                                                >
                                                <div class="min-w-0">
                                                    <div class="text-xs font-bold text-slate-800 truncate max-w-xs">{{ $prod->title }}</div>
                                                    <div class="text-[11px] font-semibold text-slate-500">
                                                        ₹{{ number_format($prod->variants->first()?->selling_price ?? $prod->base_price ?? 0, 2) }}
                                                        @if($prod->variants->first()?->sku)
                                                            • SKU: {{ $prod->variants->first()->sku }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <span 
                                                class="shrink-0 text-[10px] font-black px-2 py-0.5 rounded-md"
                                                :class="selectedProducts.includes({{ $prod->id }}) ? 'bg-[#0056D2] text-white' : 'bg-slate-100 text-slate-600'"
                                                x-text="selectedProducts.includes({{ $prod->id }}) ? 'Selected' : '+ Select'"
                                            ></span>
                                        </label>
                                    @empty
                                        <div class="p-6 text-center text-xs text-slate-500">
                                            No products available in store. Please create or publish products first.
                                        </div>
                                    @endforelse
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mt-1.5 px-1">
                                    <span class="font-bold text-[#0056D2]" x-text="selectedProducts.length + ' catalogs selected'"></span>
                                    <span>Min 1 catalog required</span>
                                </div>
                            </div>

                            <!-- 3. Smart Bidding Strategy (Meesho CPC System) -->
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-2">
                                    3. Bidding Strategy <span class="text-rose-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- Auto Smart Bidding -->
                                    <label 
                                        class="p-3.5 rounded-2xl border cursor-pointer transition flex flex-col justify-between"
                                        :class="biddingStrategy === 'auto' ? 'border-[#0056D2] bg-blue-50/60 ring-2 ring-[#0056D2]/20' : 'border-slate-200 hover:border-slate-300'"
                                    >
                                        <div class="flex items-start gap-2.5">
                                            <input 
                                                type="radio" 
                                                name="bidding_type" 
                                                value="auto" 
                                                x-model="biddingStrategy"
                                                class="w-4 h-4 text-[#0056D2] border-slate-300 mt-0.5"
                                            >
                                            <div>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xs font-black text-slate-900">Smart Bidding</span>
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-black bg-emerald-100 text-emerald-800">RECOMMENDED</span>
                                                </div>
                                                <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                                                    AI automatically adjusts bid to maximize orders at the lowest Cost-Per-Click.
                                                </p>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- Manual CPC Bidding -->
                                    <label 
                                        class="p-3.5 rounded-2xl border cursor-pointer transition flex flex-col justify-between"
                                        :class="biddingStrategy === 'cpc' ? 'border-[#0056D2] bg-blue-50/60 ring-2 ring-[#0056D2]/20' : 'border-slate-200 hover:border-slate-300'"
                                    >
                                        <div class="flex items-start gap-2.5">
                                            <input 
                                                type="radio" 
                                                name="bidding_type" 
                                                value="cpc" 
                                                x-model="biddingStrategy"
                                                class="w-4 h-4 text-[#0056D2] border-slate-300 mt-0.5"
                                            >
                                            <div>
                                                <span class="text-xs font-black text-slate-900">Manual CPC Bid</span>
                                                <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                                                    Control the exact maximum amount you want to pay for every shopper click.
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Manual CPC Bid Input -->
                                <div x-show="biddingStrategy === 'cpc'" class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Set Max CPC Bid (₹)</label>
                                    <div class="flex items-center gap-3">
                                        <div class="relative w-36">
                                            <span class="absolute left-3 top-2 text-xs font-bold text-slate-400">₹</span>
                                            <input 
                                                type="number" 
                                                name="cpc_bid" 
                                                step="0.10" 
                                                min="0.50" 
                                                max="50.00" 
                                                x-model="cpcBid"
                                                class="w-full pl-7 pr-3 py-1.5 text-xs font-bold rounded-lg border border-slate-300 focus:ring-1 focus:ring-[#0056D2]"
                                            >
                                        </div>
                                        <span class="text-[11px] text-slate-500 font-medium">Suggested bid: ₹1.20 - ₹2.50 per click</span>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Daily Budget -->
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-2">
                                    4. Daily Budget (₹) <span class="text-rose-500">*</span>
                                </label>
                                <!-- Quick Select Pills -->
                                <div class="grid grid-cols-4 gap-2 mb-3">
                                    <button 
                                        type="button" 
                                        @click="budgetAmount = 300"
                                        class="py-2 px-3 rounded-xl border text-xs font-black transition text-center"
                                        :class="budgetAmount == 300 ? 'border-[#0056D2] bg-[#0056D2] text-white shadow-xs' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
                                    >
                                        ₹300
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="budgetAmount = 500"
                                        class="py-2 px-3 rounded-xl border text-xs font-black transition text-center relative"
                                        :class="budgetAmount == 500 ? 'border-[#0056D2] bg-[#0056D2] text-white shadow-xs' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
                                    >
                                        ₹500
                                        <span class="absolute -top-2 left-1/2 -translate-x-1/2 px-1.5 py-0.2 rounded-full text-[8px] font-black bg-emerald-500 text-white">POPULAR</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="budgetAmount = 1000"
                                        class="py-2 px-3 rounded-xl border text-xs font-black transition text-center"
                                        :class="budgetAmount == 1000 ? 'border-[#0056D2] bg-[#0056D2] text-white shadow-xs' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
                                    >
                                        ₹1,000
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="budgetAmount = 2500"
                                        class="py-2 px-3 rounded-xl border text-xs font-black transition text-center"
                                        :class="budgetAmount == 2500 ? 'border-[#0056D2] bg-[#0056D2] text-white shadow-xs' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
                                    >
                                        ₹2,500
                                    </button>
                                </div>

                                <div class="relative">
                                    <span class="absolute left-3.5 top-2.5 text-xs font-black text-slate-400">₹</span>
                                    <input 
                                        type="number" 
                                        name="daily_budget" 
                                        required 
                                        min="100" 
                                        max="50000" 
                                        x-model="budgetAmount"
                                        class="w-full pl-8 pr-4 py-2 text-xs font-black rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#0056D2]"
                                        placeholder="Enter custom daily budget (min ₹100)"
                                    >
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">You will only be charged when customers view or click on your products.</p>
                            </div>

                            <!-- 5. Duration -->
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-2">
                                    5. Campaign Duration
                                </label>
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="duration_type" 
                                            value="continuous" 
                                            x-model="durationType"
                                            class="w-4 h-4 text-[#0056D2] border-slate-300"
                                        >
                                        <span class="text-xs font-bold text-slate-800">Run continuously starting today</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input 
                                            type="radio" 
                                            name="duration_type" 
                                            value="custom" 
                                            x-model="durationType"
                                            class="w-4 h-4 text-[#0056D2] border-slate-300"
                                        >
                                        <span class="text-xs font-bold text-slate-800">Set end date</span>
                                    </label>
                                </div>

                                <div x-show="durationType === 'custom'" class="grid grid-cols-2 gap-3 mt-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Start Date</label>
                                        <input 
                                            type="date" 
                                            name="start_date" 
                                            value="{{ now()->toDateString() }}"
                                            class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">End Date</label>
                                        <input 
                                            type="date" 
                                            name="end_date" 
                                            value="{{ now()->addDays(14)->toDateString() }}"
                                            class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right 1 Col: Live Meesho Performance Estimator Widget -->
                        <div class="lg:col-span-1">
                            <div class="sticky top-0 bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-black text-slate-900 uppercase tracking-wider">Estimated Impact</div>
                                        <div class="text-[10px] text-slate-500">Based on OneStall seller data</div>
                                    </div>
                                </div>

                                <div class="space-y-3 pt-2">
                                    <div class="p-3 bg-white rounded-xl border border-slate-100 shadow-2xs">
                                        <div class="text-[10px] font-bold text-slate-400 uppercase">Est. Views / Impressions</div>
                                        <div class="text-lg font-black text-slate-800" x-text="estViews + ' views'"></div>
                                    </div>

                                    <div class="p-3 bg-white rounded-xl border border-slate-100 shadow-2xs">
                                        <div class="text-[10px] font-bold text-slate-400 uppercase">Est. Product Clicks</div>
                                        <div class="text-lg font-black text-slate-800" x-text="estClicks + ' clicks'"></div>
                                    </div>

                                    <div class="p-3 bg-emerald-50/70 border border-emerald-200/60 rounded-xl shadow-2xs">
                                        <div class="text-[10px] font-bold text-emerald-700 uppercase">Est. Orders Generated</div>
                                        <div class="text-xl font-black text-emerald-700" x-text="estOrders + ' orders'"></div>
                                    </div>

                                    <div class="p-3 bg-purple-50/70 border border-purple-200/60 rounded-xl shadow-2xs">
                                        <div class="text-[10px] font-bold text-purple-700 uppercase">Est. Catalog Sales</div>
                                        <div class="text-xl font-black text-purple-700" x-text="'₹' + estRevenue"></div>
                                        <div class="text-[10px] font-bold text-purple-600 mt-0.5">Expected ROAS: ~4.2x</div>
                                    </div>
                                </div>

                                <div class="text-[11px] text-slate-500 font-medium leading-relaxed bg-blue-50/50 p-2.5 rounded-xl border border-blue-100">
                                    💡 <strong>Meesho Tip:</strong> Campaigns running for at least 7 days with 5+ catalogs generate 300% more organic orders.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-between border-t border-slate-100">
                        <button 
                            type="button" 
                            @click="createModalOpen = false" 
                            class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-200 transition"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="selectedProducts.length === 0"
                            class="inline-flex items-center px-6 py-2.5 rounded-xl bg-[#0056D2] hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-black shadow-md shadow-blue-600/25 transition transform active:scale-95"
                        >
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>🚀 Launch Campaign Now</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
