@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Brand Registry & Approvals'])

@section('content')
<div class="space-y-6">
    <!-- Hero Banner with OneStall Royal Blue Branding -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0044A8] via-[#0056D2] to-[#1D74F5] p-5 sm:p-6 text-white shadow-md shadow-blue-700/15 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white flex items-center gap-2">
                    Brand Registry & Authorizations
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-blue-400/30 border border-blue-200/40 text-blue-50 tracking-normal uppercase">Brand Gating</span>
                </h1>
                <p class="text-xs sm:text-sm text-blue-100 font-medium mt-0.5">
                    To maintain customer trust, selling under registered brands requires verified authorization (Trademark Certificate, Brand NOC, or Distributor Tax Invoice).
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a 
                href="{{ route('seller.brands.create') }}"
                class="inline-flex items-center px-4 py-2.5 rounded-xl bg-white text-[#0056D2] hover:bg-blue-50 font-bold text-xs shadow-md transition transform active:scale-95"
            >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Apply for Brand Approval
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/90 p-4 text-emerald-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-xs font-semibold leading-relaxed">{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50/90 p-4 text-rose-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-xs font-semibold leading-relaxed">
                <p class="font-bold">Please correct the following errors:</p>
                <ul class="list-disc pl-5 mt-1 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Applications</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Submitted requests</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Approved Brands</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['approved'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Ready for product listing</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Pending Review</div>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Verification in progress</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Rejected</div>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['rejected'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Requires re-submission</div>
        </div>
    </div>

    <!-- Currently Approved Brands (Ready to List Under) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Your Approved Brands ({{ $approvedBrands->count() }})
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">You can immediately select these brands in the "Add New Product" form.</p>
            </div>
            <a href="{{ route('seller.products.create') }}" class="text-xs font-bold text-[#0056D2] hover:underline flex items-center gap-1">
                + Create Product
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            @forelse($approvedBrands as $b)
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ $b->name }}
                </span>
            @empty
                <div class="text-xs text-slate-500 py-1 italic">
                    No approved brands yet. All products must be listed under an authorized brand. Click "Apply for Brand Approval" above to submit brand authorization.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Brand Authorization Requests History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-black text-slate-900">Brand Authorization Applications</h2>
                <p class="text-xs text-slate-500 mt-0.5">Track the status of your submitted brand requests.</p>
            </div>

            <!-- Status Filter Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto text-xs">
                <a href="{{ route('seller.brands.index') }}" class="px-3 py-1.5 rounded-lg font-bold transition {{ !$statusFilter ? 'bg-[#0056D2] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    All ({{ $stats['total'] }})
                </a>
                <a href="{{ route('seller.brands.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg font-bold transition {{ $statusFilter === 'pending' ? 'bg-[#0056D2] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Pending ({{ $stats['pending'] }})
                </a>
                <a href="{{ route('seller.brands.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-lg font-bold transition {{ $statusFilter === 'approved' ? 'bg-[#0056D2] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Approved ({{ $stats['approved'] }})
                </a>
                <a href="{{ route('seller.brands.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg font-bold transition {{ $statusFilter === 'rejected' ? 'bg-[#0056D2] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Rejected ({{ $stats['rejected'] }})
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4">Brand</th>
                        <th class="py-3.5 px-4">Proof Document</th>
                        <th class="py-3.5 px-4">Trademark / Details</th>
                        <th class="py-3.5 px-4">Submitted On</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($authorizations as $auth)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $auth->brand_name }}</div>
                                @if($auth->brand)
                                    <span class="text-[10px] text-slate-400">Marketplace Brand #{{ $auth->brand_id }}</span>
                                @else
                                    <span class="text-[10px] text-blue-600 font-semibold">New Brand Registration</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800">{{ $auth->document_type_label }}</div>
                                @if($auth->document_path)
                                    <a href="{{ asset('storage/' . $auth->document_path) }}" target="_blank" class="inline-flex items-center text-[11px] text-[#0056D2] hover:underline mt-1 font-bold">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        View Document ↗
                                    </a>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($auth->trademark_number)
                                    <div class="text-[11px] font-mono text-slate-600">TM: {{ $auth->trademark_number }}</div>
                                @endif
                                @if($auth->website_url)
                                    <a href="{{ $auth->website_url }}" target="_blank" class="text-[11px] text-slate-500 hover:text-blue-600 truncate block max-w-xs">
                                        {{ $auth->website_url }}
                                    </a>
                                @endif
                                @if(!$auth->trademark_number && !$auth->website_url)
                                    <span class="text-slate-400 italic">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-500">
                                <div>{{ $auth->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $auth->created_at->format('h:i A') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($auth->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <svg class="w-3 h-3 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Approved
                                    </span>
                                @elseif($auth->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        <svg class="w-3 h-3 mr-1 text-amber-600 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Pending Review
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        <svg class="w-3 h-3 mr-1 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                @if($auth->admin_notes)
                                    <div class="text-xs text-slate-800 bg-slate-100 p-2 rounded-lg border border-slate-200 font-medium">
                                        {{ $auth->admin_notes }}
                                    </div>
                                    @if($auth->reviewed_at)
                                        <div class="text-[10px] text-slate-400 mt-1">Reviewed {{ $auth->reviewed_at->diffForHumans() }}</div>
                                    @endif
                                @elseif($auth->status === 'pending')
                                    <span class="text-slate-400 text-[11px] italic">Expected review in 24-48 hrs</span>
                                @else
                                    <span class="text-slate-400 italic">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm font-semibold text-slate-600">No brand authorization requests found</p>
                                <p class="text-xs text-slate-400 mt-0.5">Click "Apply for Brand Approval" to start selling under registered brands.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($authorizations->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $authorizations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
