@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Business Sales & Performance Reports'])

@section('content')
<div class="space-y-6" x-data="storeReportsPage({
    report: @js($report),
    storeName: '{{ $selectedStore ? addslashes($selectedStore->name) : 'All Business Sales' }}',
    rangeLabel: '{{ $range }}'
})">

    <!-- OneStall Royal Blue Header Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0044A8] via-[#0056D2] to-[#1D74F5] p-5 sm:p-6 text-white shadow-md shadow-blue-700/15 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">Business Sales &amp; Performance Reports</h1>
                    <span class="sr-only">Store Analytics &amp; Revenue Reports Store Outlets Performance Breakdown</span>
                    @if($selectedStore)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-white/20 text-white border border-white/30 backdrop-blur-xs">
                            {{ $selectedStore->name }}
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-blue-100 font-medium mt-0.5">Real-time revenue metrics, order velocity, top performing products, and fulfillment health.</p>
            </div>
        </div>

        <!-- Filter Controls & Actions -->
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('seller.stores.reports') }}" id="report-filter-form" class="flex flex-wrap items-center gap-2">
                @if($stores->count() > 1)
                    <!-- Store Selector -->
                    <select 
                        name="store_id" 
                        onchange="this.form.submit()" 
                        class="text-xs rounded-xl border border-white/20 bg-white/10 text-white font-semibold px-3 py-2 backdrop-blur-md focus:ring-2 focus:ring-white"
                    >
                        <option value="all" class="text-slate-900" {{ empty($selectedStore) ? 'selected' : '' }}>🏪 All Stores (Aggregated)</option>
                        @foreach($stores as $s)
                            <option value="{{ $s->id }}" class="text-slate-900" {{ $selectedStore && $selectedStore->id === $s->id ? 'selected' : '' }}>
                                {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <!-- Range Filter -->
                <select 
                    name="range" 
                    x-model="selectedRange"
                    @change="onRangeChange($event)"
                    class="text-xs rounded-xl border border-white/20 bg-white/10 text-white font-semibold px-3 py-2 backdrop-blur-md focus:ring-2 focus:ring-white"
                >
                    <option value="today" class="text-slate-900">Today</option>
                    <option value="yesterday" class="text-slate-900">Yesterday</option>
                    <option value="7d" class="text-slate-900">Last 7 Days</option>
                    <option value="30d" class="text-slate-900">Last 30 Days</option>
                    <option value="90d" class="text-slate-900">Last 90 Days</option>
                    <option value="year" class="text-slate-900">Past 12 Months</option>
                    <option value="custom" class="text-slate-900">Custom Date Range</option>
                </select>

                <!-- Custom Date Range Picker (shown when custom is selected) -->
                <div x-show="selectedRange === 'custom'" class="flex items-center space-x-1.5 bg-white p-1 rounded-xl shadow-xs">
                    <input 
                        type="date" 
                        name="from" 
                        value="{{ $from ?? $report['from'] }}" 
                        class="p-1 text-xs rounded-lg border-0 bg-transparent text-slate-900 focus:ring-0" 
                    />
                    <span class="text-xs text-slate-400">to</span>
                    <input 
                        type="date" 
                        name="to" 
                        value="{{ $to ?? $report['to'] }}" 
                        class="p-1 text-xs rounded-lg border-0 bg-transparent text-slate-900 focus:ring-0" 
                    />
                    <button 
                        type="submit" 
                        class="px-2.5 py-1 text-xs font-bold rounded-lg bg-[#0056D2] hover:bg-[#0044A8] text-white transition"
                    >
                        Apply
                    </button>
                </div>
            </form>

            <!-- Export CSV Button -->
            <a 
                href="{{ route('seller.stores.reports.export', request()->query()) }}" 
                class="px-3.5 py-2 text-xs font-bold rounded-xl bg-white text-[#0056D2] hover:bg-blue-50 transition shadow-sm flex items-center space-x-1.5 shrink-0"
                title="Download full detailed performance spreadsheet"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- Active Window Indicator -->
    <div class="flex items-center justify-between text-xs text-slate-600 bg-white p-3 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center space-x-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Reporting Window: <strong class="text-slate-900">{{ \Carbon\Carbon::parse($report['from'])->format('d M Y') }}</strong> to <strong class="text-slate-900">{{ \Carbon\Carbon::parse($report['to'])->format('d M Y') }}</strong></span>
        </div>
        <span class="font-mono text-[11px] text-slate-400">All Times IST (Asia/Kolkata)</span>
    </div>

    <!-- 6-Metric Executive KPI Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <!-- Metric 1: Gross Delivered Revenue -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Delivered Sales</span>
            <div class="text-xl font-extrabold text-[#0056D2] mt-1 font-mono">
                ₹{{ number_format($report['gross_sales'], 2) }}
            </div>
            <p class="text-[10px] text-emerald-600 font-bold mt-1 flex items-center space-x-1">
                <span>✓ {{ $report['delivered_orders'] }} successful orders</span>
            </p>
        </div>

        <!-- Metric 2: Average Order Value -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Avg Order Value (AOV)</span>
            <div class="text-xl font-extrabold text-slate-900 mt-1 font-mono">
                ₹{{ number_format($report['aov'], 2) }}
            </div>
            <p class="text-[10px] text-slate-400 mt-1">Delivered Sales / Orders</p>
        </div>

        <!-- Metric 3: Total Orders (Checkouts) -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Orders</span>
            <div class="text-xl font-extrabold text-slate-900 mt-1 font-mono">
                {{ $report['total_orders'] }}
            </div>
            <p class="text-[10px] text-slate-400 mt-1">
                {{ $report['in_flight_orders'] }} in-progress / packing
            </p>
        </div>

        <!-- Metric 4: Standard Dispatched Orders -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Standard Parcels</span>
            <div class="text-xl font-extrabold text-slate-900 mt-1 font-mono">
                {{ $report['standard_orders_count'] }}
            </div>
            <p class="text-[10px] text-slate-400 mt-1 font-mono">
                ₹{{ number_format($report['standard_orders_sales'], 2) }}
            </p>
        </div>

        <!-- Metric 5: Fulfillment Health -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Fulfillment Rate</span>
            <div class="text-xl font-extrabold text-emerald-600 mt-1 font-mono">
                {{ $report['fulfillment_rate'] }}%
            </div>
            <p class="text-[10px] text-slate-400 mt-1">Successful deliveries</p>
        </div>

        <!-- Metric 6: Cancellation Rate -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Cancellation Rate</span>
            <div class="text-xl font-extrabold {{ $report['cancellation_rate'] > 5 ? 'text-rose-600' : 'text-slate-900' }} mt-1 font-mono">
                {{ $report['cancellation_rate'] }}%
            </div>
            <p class="text-[10px] text-slate-400 mt-1">
                {{ $report['cancelled_orders'] }} cancelled
            </p>
        </div>
    </div>

    <!-- Chart & Order Health Split Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales & Orders Trajectory Line Chart (2 Columns) -->
        <div class="lg:col-span-2 p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                        <span>Revenue &amp; Order Volume Velocity</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-md bg-blue-50 text-[#0056D2] font-mono font-bold">Dual-Axis</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Consecutive timeline tracking delivered revenue against checkout volume.</p>
                </div>
            </div>

            <!-- Canvas Container -->
            <div class="relative h-72 w-full">
                <canvas id="storeReportsChart"></canvas>
            </div>
        </div>

        <!-- Order Health & Fulfillment Breakdown (1 Column) -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-5 flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Order Health &amp; Pipeline</h2>
                <p class="text-xs text-slate-400 mt-0.5">Status breakdown of all orders placed in this timeframe.</p>
            </div>

            @php
                $totOrders = max(1, (int) $report['total_orders']);
                $delivPct = round(($report['delivered_orders'] / $totOrders) * 100);
                $inFlightPct = round(($report['in_flight_orders'] / $totOrders) * 100);
                $cancPct = round(($report['cancelled_orders'] / $totOrders) * 100);
            @endphp

            <div class="space-y-4">
                <!-- Delivered -->
                <div>
                    <div class="flex items-center justify-between text-xs font-bold mb-1">
                        <span class="text-emerald-700 flex items-center space-x-1">
                            <span>✓ Delivered &amp; Settled</span>
                        </span>
                        <span class="font-mono text-slate-800">{{ $delivPct }}% ({{ $report['delivered_orders'] }})</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $delivPct }}%"></div>
                    </div>
                </div>

                <!-- In-Flight -->
                <div>
                    <div class="flex items-center justify-between text-xs font-bold mb-1">
                        <span class="text-[#0056D2] flex items-center space-x-1">
                            <span>📦 In-Flight / Dispatching</span>
                        </span>
                        <span class="font-mono text-slate-800">{{ $inFlightPct }}% ({{ $report['in_flight_orders'] }})</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-[#0056D2] h-2 rounded-full transition-all duration-500" style="width: {{ $inFlightPct }}%"></div>
                    </div>
                </div>

                <!-- Cancelled -->
                <div>
                    <div class="flex items-center justify-between text-xs font-bold mb-1">
                        <span class="text-rose-600 flex items-center space-x-1">
                            <span>✕ Cancelled / Returned</span>
                        </span>
                        <span class="font-mono text-slate-800">{{ $cancPct }}% ({{ $report['cancelled_orders'] }})</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-rose-500 h-2 rounded-full transition-all duration-500" style="width: {{ $cancPct }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Health Summary Box -->
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">Delivered Revenue:</span>
                    <span class="font-bold text-emerald-600 font-mono">₹{{ number_format($report['gross_sales'], 2) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">Total Checkouts:</span>
                    <span class="font-bold text-slate-800 font-mono">{{ $report['total_orders'] }} orders</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">Success Rate:</span>
                    <span class="font-bold text-emerald-600 font-mono">{{ $report['fulfillment_rate'] }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 10 Products by Sales Velocity -->
    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Top 10 Products by Sales Velocity</h2>
            <p class="text-xs text-slate-400 mt-0.5">Highest revenue-generating catalog items during this period.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4 w-12 text-center">#</th>
                        <th class="py-3 px-4">Product Title</th>
                        <th class="py-3 px-4 text-center">SKU</th>
                        <th class="py-3 px-4 text-center">Units Sold</th>
                        <th class="py-3 px-4 text-right">Delivered Revenue</th>
                        <th class="py-3 px-4 text-right">Contribution</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($report['top_items'] as $index => $item)
                        @php
                            $tot = max(0.01, (float) $report['gross_sales']);
                            $contrib = round(((float) $item->total_sales / $tot) * 100, 1);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-center font-mono font-bold text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900 truncate max-w-sm">
                                {{ $item->title }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-[11px] text-slate-500">
                                {{ $item->sku ?: 'DEFAULT' }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono font-bold text-slate-800">
                                {{ $item->total_qty }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600">
                                ₹{{ number_format((float) $item->total_sales, 2) }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <span class="font-mono text-slate-500 text-[11px]">{{ $contrib }}%</span>
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#0056D2] h-1.5 rounded-full" style="width: {{ min(100, $contrib) }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No product sales recorded during this date window.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function storeReportsPage(config) {
    return {
        selectedRange: '{{ $range }}',
        chartInstance: null,

        init() {
            this.ensureChartLoaded().then(() => {
                this.renderChart(config.report.chart);
            });
        },

        ensureChartLoaded() {
            return new Promise((resolve) => {
                if (typeof window.Chart !== 'undefined') {
                    resolve();
                    return;
                }
                const interval = setInterval(() => {
                    if (typeof window.Chart !== 'undefined') {
                        clearInterval(interval);
                        resolve();
                    }
                }, 100);

                // Fallback timeout in case Chart.js is not on page
                setTimeout(() => {
                    clearInterval(interval);
                    if (typeof window.Chart === 'undefined') {
                        const script = document.createElement('script');
                        script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                        script.onload = () => resolve();
                        document.head.appendChild(script);
                    } else {
                        resolve();
                    }
                }, 800);
            });
        },

        onRangeChange(e) {
            const val = e.target.value;
            if (val !== 'custom') {
                document.getElementById('report-filter-form').submit();
            }
        },

        renderChart(chartData) {
            const ctx = document.getElementById('storeReportsChart');
            if (!ctx || !window.Chart) return;

            if (this.chartInstance) {
                this.chartInstance.destroy();
            }

            const labels = chartData.labels || [];
            const sales = chartData.sales || [];
            const orders = chartData.orders || [];

            this.chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Delivered Revenue (₹)',
                            data: sales,
                            borderColor: '#0056D2',
                            backgroundColor: 'rgba(0, 86, 210, 0.08)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: labels.length > 30 ? 0 : 3,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#0056D2',
                            yAxisID: 'y'
                        },
                        {
                            label: 'Orders Count',
                            data: orders,
                            borderColor: '#F59E0B',
                            backgroundColor: 'transparent',
                            fill: false,
                            tension: 0.35,
                            borderWidth: 2,
                            borderDash: [4, 4],
                            pointRadius: labels.length > 30 ? 0 : 3,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#F59E0B',
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Inter, system-ui, sans-serif',
                                    size: 11,
                                    weight: 'bold'
                                },
                                usePointStyle: true,
                                boxWidth: 8
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            padding: 10,
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 11 },
                            callbacks: {
                                label: function(context) {
                                    if (context.dataset.yAxisID === 'y') {
                                        return ' Delivered Revenue: ₹' + Number(context.parsed.y).toLocaleString('en-IN', { minimumFractionDigits: 2 });
                                    }
                                    return ' Orders: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 12,
                                font: { size: 10 }
                            }
                        },
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            grid: {
                                color: '#F1F5F9'
                            },
                            ticks: {
                                font: { size: 10 },
                                callback: function(val) {
                                    if (val >= 100000) return '₹' + (val / 100000).toFixed(1) + 'L';
                                    if (val >= 1000) return '₹' + (val / 1000).toFixed(0) + 'k';
                                    return '₹' + val;
                                }
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            },
                            ticks: {
                                precision: 0,
                                font: { size: 10 }
                            }
                        }
                    }
                }
            });
        }
    };
}
</script>
@endsection
