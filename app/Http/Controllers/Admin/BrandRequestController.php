<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandAuthorization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BrandRequestController extends Controller
{
    /**
     * Display listing of seller brand authorization requests.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', BrandAuthorization::STATUS_PENDING);
        $search = $request->query('search');

        $query = BrandAuthorization::with(['seller.user', 'brand', 'reviewer'])->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('brand_name', 'like', "%{$search}%")
                  ->orWhere('trademark_number', 'like', "%{$search}%")
                  ->orWhereHas('seller', function ($sq) use ($search) {
                      $sq->where('business_name', 'like', "%{$search}%")
                         ->orWhere('seller_code', 'like', "%{$search}%");
                  });
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => BrandAuthorization::count(),
            'pending' => BrandAuthorization::where('status', BrandAuthorization::STATUS_PENDING)->count(),
            'approved' => BrandAuthorization::where('status', BrandAuthorization::STATUS_APPROVED)->count(),
            'rejected' => BrandAuthorization::where('status', BrandAuthorization::STATUS_REJECTED)->count(),
        ];

        return view('admin.catalogue.brand_requests.index', [
            'requests' => $requests,
            'stats' => $stats,
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }

    /**
     * Approve seller brand authorization request.
     */
    public function approve(Request $request, BrandAuthorization $authorization): RedirectResponse
    {
        $adminNotes = $request->input('admin_notes', 'Documents verified and approved for product listing.');

        // If this was a request for a new brand not yet in brands table, create or find it
        if (!$authorization->brand_id) {
            $slug = Str::slug($authorization->brand_name);
            $brand = Brand::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $authorization->brand_name,
                    'is_verified' => true,
                ]
            );
            $authorization->brand_id = $brand->id;
        } else {
            // Also ensure the existing brand is verified
            $authorization->brand?->update(['is_verified' => true]);
        }

        $authorization->update([
            'status' => BrandAuthorization::STATUS_APPROVED,
            'admin_notes' => $adminNotes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Invalidate seller brand cache
        Cache::forget("seller_approved_brands_{$authorization->seller_id}");
        Cache::forget("seller_filter_brands_{$authorization->seller_id}");

        return redirect()->back()->with(
            'success',
            "Brand authorization for '{$authorization->brand_name}' has been approved successfully. The seller can now list products under this brand."
        );
    }

    /**
     * Reject seller brand authorization request.
     */
    public function reject(Request $request, BrandAuthorization $authorization): RedirectResponse
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ], [
            'admin_notes.required' => 'Please provide a clear reason for rejecting this authorization request.',
        ]);

        $authorization->update([
            'status' => BrandAuthorization::STATUS_REJECTED,
            'admin_notes' => $request->input('admin_notes'),
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Invalidate seller brand cache
        Cache::forget("seller_approved_brands_{$authorization->seller_id}");
        Cache::forget("seller_filter_brands_{$authorization->seller_id}");

        return redirect()->back()->with(
            'success',
            "Brand authorization for '{$authorization->brand_name}' was rejected with reason provided to the seller."
        );
    }
}
