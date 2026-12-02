@extends('layouts.dashboard', ['portal' => 'admin', 'title' => 'Merchant Ad Campaigns'])

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <x-page-header 
        title="Merchant Ad Campaigns (Seller Ads)" 
        subtitle="Monitor, review, and control sponsored product ads run by marketplace sellers (Meesho / Amazon style)."
        :breadcrumbs="['Admin Central' => route('admin.dashboard'), 'Merchant Ads' => '#']"
    >
        <x-slot name="badge">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#0056D2] border border-blue-200">
                {{ $metrics['active'] }} Live Ads
            </span>
        </x-slot>
    </x-page-header>

    <!-- Metrics Cards Strip -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
            <div class="text-xs font-bold text-slate-500">Total Campaigns</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $metrics['total'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
            <div class="text-xs font-bold text-emerald-600">Active Live</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['active'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
            <div class="text-xs font-bold text-[#0056D2]">Total Merchant Spend</div>
            <div class="text-2xl font-black text-[#0056D2] mt-1">₹{{ number_format($metrics['total_spend'], 2) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
            <div class="text-xs font-bold text-amber-600">Total Clicks / Impressions</div>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($metrics['total_clicks']) }} / {{ number_format($metrics['total_views']) }}</div>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs flex flex-col md:flex-row gap-4 justify-between items-center">
        <div class="flex flex-wrap items-center gap-2">
            @php $currentStatus = request('status', 'all'); @endphp
            <a href="{{ request()->fullUrlWithQuery(['status' => 'all', 'page' => 1]) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $currentStatus === 'all' ? 'bg-[#0056D2] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All ({{ $metrics['total'] }})
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'active', 'page' => 1]) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $currentStatus === 'active' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Active Live ({{ $metrics['active'] }})
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'paused', 'page' => 1]) }}" 
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $currentStatus === 'paused' ? 'bg-amber-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Paused ({{ $metrics['paused'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.seller_campaigns.index') }}" class="w-full md:w-72">
            <div class="relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by store or campaign..." 
                    class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-[#0056D2] focus:ring-1 focus:ring-[#0056D2]"
                />
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
            </div>
        </form>
    </div>

    <!-- Campaigns Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[10px] font-extrabold tracking-wider">
                        <th class="py-3 px-4">Merchant / Store</th>
                        <th class="py-3 px-4">Campaign Name</th>
                        <th class="py-3 px-4">Promoted Products</th>
                        <th class="py-3 px-4">Bidding &amp; Budget</th>
                        <th class="py-3 px-4">Views / Clicks</th>
                        <th class="py-3 px-4">Spend</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($campaigns as $c)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $c->seller?->store_name ?? 'Unknown Seller' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">ID: {{ $c->seller_id }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-extrabold text-slate-800">{{ $c->name }}</div>
                                <div class="text-[10px] text-slate-500">
                                    {{ $c->start_date ? $c->start_date->format('M d, Y') : 'Immediate' }} 
                                    &rarr; 
                                    {{ $c->end_date ? $c->end_date->format('M d, Y') : 'Continuous' }}
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#0056D2] font-black text-[11px] border border-blue-100">
                                    {{ $c->products->count() }} Products
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-800">
                                    Daily: ₹{{ number_format((float) $c->daily_budget, 2) }}
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    {{ ucfirst($c->bidding_type) }} {{ $c->cpc_bid ? '(@ ₹'.$c->cpc_bid.'/clk)' : '' }}
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-mono text-slate-800 font-bold">
                                    {{ number_format($c->views_count) }} <span class="text-slate-400 font-normal">views</span> / 
                                    <span class="text-blue-600 font-bold">{{ number_format($c->clicks_count) }}</span> <span class="text-slate-400 font-normal">clicks</span>
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    CTR: {{ $c->views_count > 0 ? round(($c->clicks_count / $c->views_count) * 100, 2) : 0 }}%
                                </div>
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                ₹{{ number_format((float) $c->spend, 2) }}
                            </td>
                            <td class="py-3 px-4">
                                @if($c->status === 'active')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        ● Live
                                    </span>
                                @elseif($c->status === 'paused')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                        Paused
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ ucfirst($c->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('admin.seller_campaigns.toggle', $c->id) }}" class="inline">
                                    @csrf
                                    @if($c->status === 'active')
                                        <button 
                                            type="submit" 
                                            onclick="return confirm('Pause this merchant ad campaign?');"
                                            class="px-2.5 py-1 text-[11px] font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200 transition cursor-pointer"
                                        >
                                            Pause Ad
                                        </button>
                                    @else
                                        <button 
                                            type="submit" 
                                            class="px-2.5 py-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg border border-emerald-200 transition cursor-pointer"
                                        >
                                            Resume Ad
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                No merchant advertisement campaigns found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
