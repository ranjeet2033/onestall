<?php

declare(strict_types=1);

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandAuthorization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display seller brand registry and authorization requests.
     */
    public function index(Request $request): View
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $statusFilter = $request->query('status');

        $query = BrandAuthorization::with(['brand', 'reviewer'])
            ->where('seller_id', $seller->id)
            ->latest();

        if ($statusFilter && in_array($statusFilter, [BrandAuthorization::STATUS_APPROVED, BrandAuthorization::STATUS_PENDING, BrandAuthorization::STATUS_REJECTED])) {
            $query->where('status', $statusFilter);
        }

        $authorizations = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => BrandAuthorization::where('seller_id', $seller->id)->count(),
            'approved' => BrandAuthorization::where('seller_id', $seller->id)->where('status', BrandAuthorization::STATUS_APPROVED)->count(),
            'pending' => BrandAuthorization::where('seller_id', $seller->id)->where('status', BrandAuthorization::STATUS_PENDING)->count(),
            'rejected' => BrandAuthorization::where('seller_id', $seller->id)->where('status', BrandAuthorization::STATUS_REJECTED)->count(),
        ];

        // Available marketplace brands for request dropdown
        $availableBrands = Brand::query()
            ->where(function ($q) use ($seller) {
                $q->whereNull('seller_id')->orWhere('seller_id', '!=', $seller->id);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        // Brands already approved or owned
        $approvedBrands = $seller->getApprovedBrands();

        return view('seller.brands.index', [
            'seller' => $seller,
            'authorizations' => $authorizations,
            'stats' => $stats,
            'availableBrands' => $availableBrands,
            'approvedBrands' => $approvedBrands,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Show dedicated form page to apply for brand approval.
     */
    public function create(Request $request): View
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $availableBrands = Brand::query()
            ->where(function ($q) use ($seller) {
                $q->whereNull('seller_id')->orWhere('seller_id', '!=', $seller->id);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        $preselectedBrandId = $request->query('brand_id');

        return view('seller.brands.create', [
            'seller' => $seller,
            'availableBrands' => $availableBrands,
            'preselectedBrandId' => $preselectedBrandId,
        ]);
    }

    /**
     * Submit a brand authorization request.
     */
    public function store(Request $request): RedirectResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $request->validate([
            'request_type' => ['required', 'in:existing_brand,new_brand'],
            'brand_id' => ['nullable', 'required_if:request_type,existing_brand', 'exists:brands,id'],
            'brand_name' => ['nullable', 'required_if:request_type,new_brand', 'string', 'max:100'],
            'document_type' => ['required', 'in:trademark_certificate,brand_authorization_letter,distributor_tax_invoice,packaging_label,other'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'], // 5MB max
            'trademark_number' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'seller_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'brand_id.required_if' => 'Please select an existing brand from the list.',
            'brand_name.required_if' => 'Please enter the name of the new brand you wish to register.',
            'document.required' => 'Please upload a proof document (Trademark, Authorization Letter, or Invoice).',
            'document.max' => 'The document must not exceed 5MB in size.',
        ]);

        $brandId = null;
        $brandName = '';

        if ($request->input('request_type') === 'existing_brand') {
            $brand = Brand::findOrFail($request->input('brand_id'));
            $brandId = $brand->id;
            $brandName = $brand->name;

            // Check if seller already has a pending or approved authorization for this brand
            $existing = BrandAuthorization::where('seller_id', $seller->id)
                ->where('brand_id', $brandId)
                ->whereIn('status', [BrandAuthorization::STATUS_APPROVED, BrandAuthorization::STATUS_PENDING])
                ->first();

            if ($existing) {
                $statusText = $existing->status === BrandAuthorization::STATUS_APPROVED ? 'already approved' : 'already pending review';
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['brand_id' => "You have an authorization request that is {$statusText} for {$brandName}."]);
            }
        } else {
            $brandName = trim((string) $request->input('brand_name'));

            // Check if brand name matches an existing brand in DB
            $matchedBrand = Brand::whereRaw('LOWER(name) = ?', [strtolower($brandName)])->first();
            if ($matchedBrand) {
                $brandId = $matchedBrand->id;
            }
        }

        // Handle document file upload
        $file = $request->file('document');
        $extension = $file->getClientOriginalExtension();
        $filename = 'brand_auth_' . $seller->id . '_' . Str::slug($brandName) . '_' . time() . '.' . $extension;
        $path = $file->storeAs('brand_authorizations', $filename, 'public');

        BrandAuthorization::create([
            'seller_id' => $seller->id,
            'brand_id' => $brandId,
            'brand_name' => $brandName,
            'document_type' => $request->input('document_type'),
            'document_path' => $path,
            'trademark_number' => $request->input('trademark_number'),
            'website_url' => $request->input('website_url'),
            'seller_notes' => $request->input('seller_notes'),
            'status' => BrandAuthorization::STATUS_PENDING,
        ]);

        // Invalidate cached brands for this seller
        Cache::forget("seller_approved_brands_{$seller->id}");
        Cache::forget("seller_filter_brands_{$seller->id}");

        return redirect()->route('seller.brands.index')->with(
            'success',
            "Brand Approval request for '{$brandName}' submitted successfully! Our catalog compliance team will verify your documents within 24-48 business hours."
        );
    }
}
