@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Apply for Brand Approval'])

@section('content')
<div class="space-y-6" x-data="{ 
    requestType: '{{ old('request_type', 'existing_brand') }}',
    fileName: '',
    handleFileSelect(e) {
        const file = e.target.files[0];
        if (file) {
            this.fileName = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        }
    }
}">
    <!-- Breadcrumb & Back Action -->
    <div class="flex items-center justify-between">
        <a href="{{ route('seller.brands.index') }}" class="inline-flex items-center text-xs font-bold text-[#0056D2] hover:underline gap-1.5 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Brand Registry
        </a>
        <span class="text-xs text-slate-400">Step 1 of 1 • Brand Verification</span>
    </div>

    <!-- Hero Header Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0044A8] via-[#0056D2] to-[#1D74F5] p-5 sm:p-6 text-white shadow-md shadow-blue-700/15 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white flex items-center gap-2">
                    Apply for Brand Approval
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-blue-400/30 border border-blue-200/40 text-blue-50 tracking-normal uppercase">Brand Gating</span>
                </h1>
                <p class="text-xs sm:text-sm text-blue-100 font-medium mt-0.5">
                    Submit your authorization proof to list and sell products under registered brands on OneStall.
                </p>
            </div>
        </div>
    </div>

    <!-- Error Summary Alerts -->
    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-rose-800 shadow-xs">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="text-xs font-semibold leading-relaxed">
                    <p class="font-bold text-sm">Please correct the following issues:</p>
                    <ul class="list-disc pl-5 mt-1 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Layout (Form on Left, Guidelines on Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Application Form Column (8 Cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-7">
            <form action="{{ route('seller.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 1: Brand Request Type -->
                <div class="space-y-3 pb-5 border-b border-slate-100">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-800">
                            1. Select Brand Request Type <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] text-slate-400">Choose how you are associated with the brand</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label 
                            class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition shadow-2xs"
                            :class="requestType === 'existing_brand' ? 'border-[#0056D2] bg-blue-50/70 text-[#0056D2] ring-2 ring-[#0056D2]/20 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700'"
                        >
                            <input type="radio" name="request_type" value="existing_brand" x-model="requestType" class="sr-only">
                            <div class="flex items-center justify-between">
                                <div class="font-black text-sm">Existing Marketplace Brand</div>
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="requestType === 'existing_brand' ? 'border-[#0056D2] bg-[#0056D2]' : 'border-slate-300'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="requestType === 'existing_brand'"></div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 font-normal mt-1">
                                Sell under brands like Apple, Samsung, Sony, boAt, OnePlus, Philips, etc.
                            </p>
                        </label>

                        <label 
                            class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition shadow-2xs"
                            :class="requestType === 'new_brand' ? 'border-[#0056D2] bg-blue-50/70 text-[#0056D2] ring-2 ring-[#0056D2]/20 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700'"
                        >
                            <input type="radio" name="request_type" value="new_brand" x-model="requestType" class="sr-only">
                            <div class="flex items-center justify-between">
                                <div class="font-black text-sm">Register New Brand</div>
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="requestType === 'new_brand' ? 'border-[#0056D2] bg-[#0056D2]' : 'border-slate-300'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="requestType === 'new_brand'"></div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 font-normal mt-1">
                                Register your own brand name or private label trademark in OneStall.
                            </p>
                        </label>
                    </div>
                </div>

                <!-- Section 2: Brand Selection / Input -->
                <div class="space-y-4 pb-5 border-b border-slate-100">
                    <!-- Existing Brand Dropdown -->
                    <div x-show="requestType === 'existing_brand'">
                        <label for="brand_id" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Select Marketplace Brand <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="brand_id" 
                            id="brand_id" 
                            class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 bg-slate-50 font-medium"
                        >
                            <option value="">-- Choose Brand to Request Approval --</option>
                            @foreach($availableBrands as $ab)
                                <option value="{{ $ab->id }}" {{ (old('brand_id', $preselectedBrandId) == $ab->id) ? 'selected' : '' }}>
                                    {{ $ab->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Can't find your brand? Switch to <strong>"Register New Brand"</strong> above.
                        </p>
                    </div>

                    <!-- New Brand Name Input -->
                    <div x-show="requestType === 'new_brand'" style="display: none;">
                        <label for="brand_name" class="block text-xs font-bold text-slate-800 mb-1.5">
                            New Brand Name <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="brand_name" 
                            id="brand_name" 
                            value="{{ old('brand_name') }}"
                            placeholder="e.g. ZenPower, UltraGlow, NextWave"
                            class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 font-medium"
                        >
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Enter the exact name as registered on your Trademark certificate or packaging label.
                        </p>
                    </div>
                </div>

                <!-- Section 3: Document Type Selection -->
                <div class="space-y-3 pb-5 border-b border-slate-100">
                    <label for="document_type" class="block text-xs font-bold text-slate-800 mb-1.5">
                        Authorization Document Type <span class="text-rose-500">*</span>
                    </label>
                    <select 
                        name="document_type" 
                        id="document_type" 
                        required 
                        class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 bg-slate-50 font-medium"
                    >
                        <option value="trademark_certificate" {{ old('document_type') == 'trademark_certificate' ? 'selected' : '' }}>
                            1. Trademark Certificate (TM / ®) — For Brand Owners & Manufacturers
                        </option>
                        <option value="brand_authorization_letter" {{ old('document_type') == 'brand_authorization_letter' ? 'selected' : '' }}>
                            2. Brand Authorization Letter (NOC) — Official letter from Brand Owner
                        </option>
                        <option value="distributor_tax_invoice" {{ old('document_type', 'distributor_tax_invoice') == 'distributor_tax_invoice' ? 'selected' : '' }}>
                            3. Distributor Tax Invoice — Valid GST Invoice (< 180 days old)
                        </option>
                        <option value="packaging_label" {{ old('document_type') == 'packaging_label' ? 'selected' : '' }}>
                            4. MRP / Product Packaging Label with Brand & Manufacturer Details
                        </option>
                        <option value="other" {{ old('document_type') == 'other' ? 'selected' : '' }}>
                            5. Other Official Proof Document
                        </option>
                    </select>
                </div>

                <!-- Section 4: File Upload -->
                <div class="space-y-3 pb-5 border-b border-slate-100">
                    <label class="block text-xs font-bold text-slate-800">
                        Upload Document File <span class="text-rose-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-slate-300 hover:border-[#0056D2] rounded-2xl p-6 text-center bg-slate-50/50 transition">
                        <svg class="w-10 h-10 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        <p class="text-xs font-bold text-slate-700">Drag & drop your document here, or browse from device</p>
                        <p class="text-[11px] text-slate-400 mt-1">Accepted formats: PDF, JPG, JPEG, PNG, WEBP (Maximum file size: 5 MB)</p>
                        
                        <div class="mt-4">
                            <input 
                                type="file" 
                                name="document" 
                                id="document" 
                                required 
                                accept=".pdf,.jpg,.jpeg,.png,.webp"
                                @change="handleFileSelect($event)"
                                class="hidden"
                            >
                            <label 
                                for="document" 
                                class="inline-flex items-center px-4 py-2 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] text-white font-bold text-xs cursor-pointer shadow-xs transition"
                            >
                                Choose File
                            </label>
                        </div>

                        <div x-show="fileName" style="display: none;" class="mt-3 text-xs font-bold text-emerald-700 bg-emerald-50 py-1.5 px-3 rounded-lg border border-emerald-200 inline-block">
                            Selected: <span x-text="fileName"></span>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Optional Metadata -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <label for="trademark_number" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Trademark / Reg. Number (Optional)
                        </label>
                        <input 
                            type="text" 
                            name="trademark_number" 
                            id="trademark_number" 
                            value="{{ old('trademark_number') }}"
                            placeholder="e.g. 5432198"
                            class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 font-medium"
                        >
                    </div>

                    <div>
                        <label for="website_url" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Brand Website / Catalogue URL (Optional)
                        </label>
                        <input 
                            type="url" 
                            name="website_url" 
                            id="website_url" 
                            value="{{ old('website_url') }}"
                            placeholder="https://brandname.com"
                            class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 font-medium"
                        >
                    </div>
                </div>

                <!-- Section 6: Seller Notes -->
                <div class="space-y-2 pb-5 border-b border-slate-100">
                    <label for="seller_notes" class="block text-xs font-bold text-slate-800 mb-1">
                        Additional Notes for Verification Team (Optional)
                    </label>
                    <textarea 
                        name="seller_notes" 
                        id="seller_notes" 
                        rows="3"
                        placeholder="e.g. Authorized distributor for North India region. Attached invoice is directly from Ingram Micro / Redington."
                        class="w-full text-xs rounded-xl border-slate-300 focus:border-[#0056D2] focus:ring-[#0056D2] p-3 font-medium"
                    >{{ old('seller_notes') }}</textarea>
                </div>

                <!-- Form Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a 
                        href="{{ route('seller.brands.index') }}" 
                        class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs transition"
                    >
                        Cancel
                    </a>
                    <button 
                        type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] text-white font-bold text-xs shadow-md shadow-blue-600/20 transition flex items-center gap-2 transform active:scale-95"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Submit Brand Application
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Side Guidance & Compliance Checklist (4 Cols) -->
        <div class="lg:col-span-4 space-y-4">
            <!-- Guidelines Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center gap-2 text-slate-900 font-black text-sm pb-3 border-b border-slate-100">
                    <svg class="w-5 h-5 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Acceptable Documents
                </div>

                <div class="mt-4 space-y-3.5 text-xs text-slate-600">
                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0056D2] font-black text-[10px] flex items-center justify-center shrink-0 mt-0.5">1</div>
                        <div>
                            <span class="font-bold text-slate-800">Trademark Certificate:</span>
                            <p class="text-[11px] text-slate-500 mt-0.5">Copy of government trademark registration (TM / ®) in your legal business name.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0056D2] font-black text-[10px] flex items-center justify-center shrink-0 mt-0.5">2</div>
                        <div>
                            <span class="font-bold text-slate-800">Brand Authorization Letter:</span>
                            <p class="text-[11px] text-slate-500 mt-0.5">Formal NOC on the brand owner's official letterhead with stamp and signature authorizing you to sell.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0056D2] font-black text-[10px] flex items-center justify-center shrink-0 mt-0.5">3</div>
                        <div>
                            <span class="font-bold text-slate-800">Distributor Tax Invoice:</span>
                            <p class="text-[11px] text-slate-500 mt-0.5">Original GST Tax Invoice issued within the last 180 days showing your GSTIN and matching brand name.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review Turnaround Time Card -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50/60 rounded-2xl border border-blue-100 p-5 shadow-2xs">
                <div class="flex items-center gap-2 text-[#0056D2] font-black text-xs uppercase tracking-wider">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Verification SLA
                </div>
                <div class="text-xl font-black text-slate-900 mt-1">24 to 48 Hours</div>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    Our compliance team reviews brand authorization requests on business days. Once approved, the brand will immediately appear in your product listing form.
                </p>
            </div>

            <!-- Strict Brand Gating Tip -->
            <div class="bg-blue-50/60 rounded-2xl border border-blue-200 p-5 shadow-2xs">
                <div class="font-bold text-xs text-[#0056D2] mb-1 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#0056D2]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Strict Brand Gating Policy
                </div>
                <p class="text-[11px] text-slate-600 leading-relaxed">
                    OneStall protects consumers and brand owners by requiring verified authorization for all listings. No product can be published without an approved brand.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
