@extends('layouts.dashboard', ['portal' => 'admin', 'title' => 'Brand Requests Moderation'])

@section('content')
<div class="space-y-6" x-data="brandRequestsManager()">
    <x-page-header 
        title="Brand Requests & Authorizations" 
        subtitle="Review merchant brand selling applications, verify trademark certificates, authorization letters, and tax invoices."
        :breadcrumbs="['Command Central' => route('admin.dashboard'), 'Catalogue' => '#', 'Brand Requests' => '#']"
    >
        <x-slot name="badge">
            <x-badge variant="primary" size="sm">
                {{ $stats['pending'] }} Pending Review
            </x-badge>
        </x-slot>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/90 p-4 text-emerald-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-xs font-semibold leading-relaxed">{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50/90 p-4 text-rose-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-xs font-semibold leading-relaxed">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Metric Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total -->
        <a href="{{ route('admin.catalogue.brand_requests.index', ['status' => 'all']) }}" class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs hover:border-indigo-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Requests</span>
                <span class="p-2 rounded-xl bg-slate-100 text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-black text-slate-900 font-mono">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">All-time applications</div>
        </a>

        <!-- Pending Review -->
        <a href="{{ route('admin.catalogue.brand_requests.index', ['status' => 'pending']) }}" class="p-4 rounded-2xl bg-white border {{ $currentStatus === 'pending' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:border-amber-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Pending Review</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-black text-amber-600 font-mono">{{ $stats['pending'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Requires compliance action</div>
        </a>

        <!-- Approved -->
        <a href="{{ route('admin.catalogue.brand_requests.index', ['status' => 'approved']) }}" class="p-4 rounded-2xl bg-white border {{ $currentStatus === 'approved' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:border-emerald-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Approved</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-black text-emerald-600 font-mono">{{ $stats['approved'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Authorizations granted</div>
        </a>

        <!-- Rejected -->
        <a href="{{ route('admin.catalogue.brand_requests.index', ['status' => 'rejected']) }}" class="p-4 rounded-2xl bg-white border {{ $currentStatus === 'rejected' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:border-rose-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600">Rejected</span>
                <span class="p-2 rounded-xl bg-rose-50 text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-black text-rose-600 font-mono">{{ $stats['rejected'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Insufficient documentation</div>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.catalogue.brand_requests.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <input type="hidden" name="status" value="{{ $currentStatus }}">

            <div class="relative w-full sm:w-96">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search }}"
                    placeholder="Search by brand name, seller, TM no..." 
                    class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2]"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0056D2] text-white font-bold text-xs hover:bg-[#0044A8] transition">
                    Filter Requests
                </button>
                @if($search || $currentStatus !== 'pending')
                    <a href="{{ route('admin.catalogue.brand_requests.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4">Seller Information</th>
                        <th class="py-3.5 px-4">Requested Brand</th>
                        <th class="py-3.5 px-4">Compliance Document</th>
                        <th class="py-3.5 px-4">Submitted At</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($requests as $req)
                        <tr class="hover:bg-slate-50/60 transition">
                            <!-- Seller Info -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $req->seller?->business_name ?? 'Unknown Seller' }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $req->seller?->seller_code ?? 'ID: #' . $req->seller_id }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $req->seller?->user?->email }}</div>
                            </td>

                            <!-- Brand Name -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                                    {{ $req->brand_name }}
                                    @if($req->brand)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            Existing #{{ $req->brand_id }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                            New Brand
                                        </span>
                                    @endif
                                </div>

                                @if($req->trademark_number)
                                    <div class="text-[11px] font-mono text-slate-600 mt-0.5">TM Reg No: {{ $req->trademark_number }}</div>
                                @endif

                                @if($req->website_url)
                                    <a href="{{ $req->website_url }}" target="_blank" class="text-[11px] text-blue-600 hover:underline block truncate max-w-xs mt-0.5">
                                        {{ $req->website_url }} ↗
                                    </a>
                                @endif

                                @if($req->seller_notes)
                                    <div class="text-[11px] text-slate-500 italic mt-1 bg-slate-50 p-1.5 rounded border border-slate-200">
                                        "{{ $req->seller_notes }}"
                                    </div>
                                @endif
                            </td>

                            <!-- Document -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $req->document_type_label }}</div>
                                @if($req->document_path)
                                    <a 
                                        href="{{ asset('storage/' . $req->document_path) }}" 
                                        target="_blank" 
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-[#0056D2] font-bold text-[11px] hover:bg-blue-100 transition mt-1.5 border border-blue-200"
                                    >
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Open Proof Document ↗
                                    </a>
                                @endif
                            </td>

                            <!-- Submitted Date -->
                            <td class="py-3.5 px-4 text-slate-500">
                                <div>{{ $req->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $req->created_at->format('h:i A') }}</div>
                            </td>

                            <!-- Status & Admin Notes -->
                            <td class="py-3.5 px-4">
                                @if($req->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        ✓ Approved
                                    </span>
                                @elseif($req->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        ⏳ Pending Review
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        ✕ Rejected
                                    </span>
                                @endif

                                @if($req->admin_notes)
                                    <div class="text-[11px] text-slate-700 bg-slate-100 p-1.5 rounded border border-slate-200 mt-1 max-w-xs">
                                        {{ $req->admin_notes }}
                                    </div>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-3.5 px-4 text-right">
                                @if($req->status === 'pending')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button 
                                            type="button" 
                                            @click="openApproveModal({{ $req->id }}, '{{ addslashes($req->brand_name) }}')"
                                            class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                        >
                                            Approve
                                        </button>
                                        <button 
                                            type="button" 
                                            @click="openRejectModal({{ $req->id }}, '{{ addslashes($req->brand_name) }}')"
                                            class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200 transition cursor-pointer"
                                        >
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">
                                        Reviewed by {{ $req->reviewer?->name ?? 'Admin' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm font-semibold text-slate-600">No brand authorization requests found</p>
                                <p class="text-xs text-slate-400 mt-0.5">Requests submitted by sellers will show up here for compliance review.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

    <!-- Approve Modal using standard x-modal -->
    <x-modal name="approve-modal" size="md">
        <x-slot name="header">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-black text-slate-900">Approve Brand Authorization</h3>
                    <p class="text-xs text-slate-500">Allow seller to list products under <strong x-text="approveBrandName" class="text-slate-800"></strong></p>
                </div>
            </div>
        </x-slot>

        <form id="approveForm" :action="approveAction" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Approval Notes (Optional)</label>
                <textarea 
                    name="admin_notes" 
                    rows="3" 
                    class="w-full text-xs rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 p-2.5 text-slate-900"
                    placeholder="e.g. Valid GST tax invoice verified against manufacturer catalog."
                >Documents verified and approved for product listing.</textarea>
            </div>
        </form>

        <x-slot name="footer">
            <button type="button" @click="$dispatch('close-modal', 'approve-modal')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition">Cancel</button>
            <button form="approveForm" type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs cursor-pointer">Confirm Approval</button>
        </x-slot>
    </x-modal>

    <!-- Reject Modal using standard x-modal -->
    <x-modal name="reject-modal" size="md">
        <x-slot name="header">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-black text-slate-900">Reject Brand Request</h3>
                    <p class="text-xs text-slate-500">Provide rejection reason for <strong x-text="rejectBrandName" class="text-slate-800"></strong></p>
                </div>
            </div>
        </x-slot>

        <form id="rejectForm" :action="rejectAction" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rejection Reason (Visible to Seller) <span class="text-rose-500">*</span></label>
                <textarea 
                    name="admin_notes" 
                    required 
                    rows="3" 
                    class="w-full text-xs rounded-xl border border-slate-300 focus:border-rose-500 focus:ring-rose-500 p-2.5 text-slate-900"
                    placeholder="e.g. Uploaded invoice date exceeds 180 days limit. Please submit an invoice dated within the last 6 months or official brand NOC."
                ></textarea>
            </div>
        </form>

        <x-slot name="footer">
            <button type="button" @click="$dispatch('close-modal', 'reject-modal')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition">Cancel</button>
            <button form="rejectForm" type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer">Confirm Rejection</button>
        </x-slot>
    </x-modal>
</div>

<script>
    function brandRequestsManager() {
        return {
            approveAuthId: null,
            approveBrandName: '',
            approveAction: '',
            rejectAuthId: null,
            rejectBrandName: '',
            rejectAction: '',

            openApproveModal(id, brandName) {
                this.approveAuthId = id;
                this.approveBrandName = brandName;
                this.approveAction = '{{ url("/admin/catalogue/brand-requests") }}/' + id + '/approve';
                this.$dispatch('open-modal', 'approve-modal');
            },

            openRejectModal(id, brandName) {
                this.rejectAuthId = id;
                this.rejectBrandName = brandName;
                this.rejectAction = '{{ url("/admin/catalogue/brand-requests") }}/' + id + '/reject';
                this.$dispatch('open-modal', 'reject-modal');
            }
        };
    }
</script>
@endsection
