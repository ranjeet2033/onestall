<?php

declare(strict_types=1);

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SellerCampaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CampaignController extends Controller
{
    /**
     * Display seller advertisements and campaigns dashboard (Meesho-style Ads console).
     */
    public function index(Request $request): View
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller, 403, 'Merchant profile not found.');

        $tab = $request->query('tab', 'all');
        $search = $request->query('search');

        $query = $seller->campaigns()->with('products')->latest('id');

        if ($tab === 'active') {
            $query->active();
        } elseif ($tab === 'paused') {
            $query->paused();
        } elseif ($tab === 'completed') {
            $query->completed();
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $campaigns = $query->paginate(12)->withQueryString();

        // Meesho-style High-Level Telemetry
        $allCampaigns = $seller->campaigns()->get();
        $totalSpend = (float) $allCampaigns->sum('spend');
        $totalRevenue = (float) $allCampaigns->sum('revenue');
        $totalViews = (int) $allCampaigns->sum('views_count');
        $totalClicks = (int) $allCampaigns->sum('clicks_count');
        $totalOrders = (int) $allCampaigns->sum('orders_count');
        $overallRoas = $totalSpend > 0 ? round($totalRevenue / $totalSpend, 1) : 0.0;
        $overallCtr = $totalViews > 0 ? round(($totalClicks / $totalViews) * 100, 2) : 0.0;

        $metrics = [
            'total_spend' => $totalSpend,
            'total_revenue' => $totalRevenue,
            'roas' => $overallRoas,
            'views' => $totalViews,
            'clicks' => $totalClicks,
            'orders' => $totalOrders,
            'ctr' => $overallCtr,
            'all_count' => $allCampaigns->count(),
            'active_count' => $allCampaigns->where('status', 'active')->count(),
            'paused_count' => $allCampaigns->where('status', 'paused')->count(),
            'completed_count' => $allCampaigns->where('status', 'completed')->count(),
        ];

        // Seller's available products for campaign catalog selector
        $availableProducts = Product::where('seller_id', $seller->id)
            ->with(['media', 'variants:id,product_id,sku,selling_price,is_default'])
            ->latest('id')
            ->get();

        return view('seller.campaigns.index', compact('campaigns', 'metrics', 'availableProducts', 'tab', 'search'));
    }

    /**
     * Store and launch a new seller ad campaign.
     */
    public function store(Request $request): RedirectResponse
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bidding_type' => ['required', 'in:auto,cpc'],
            'cpc_bid' => ['nullable', 'numeric', 'min:0.5', 'max:100'],
            'daily_budget' => ['required', 'numeric', 'min:100', 'max:50000'],
            'duration_type' => ['required', 'in:continuous,custom'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', 'exists:products,id'],
        ]);

        // Verify products belong to seller
        $validProductCount = Product::where('seller_id', $seller->id)
            ->whereIn('id', $validated['product_ids'])
            ->count();

        if ($validProductCount !== count($validated['product_ids'])) {
            return back()->with('error', 'One or more selected products are invalid or do not belong to your store.');
        }

        $startDate = $validated['duration_type'] === 'custom' && !empty($validated['start_date'])
            ? $validated['start_date']
            : now()->toDateString();

        $endDate = $validated['duration_type'] === 'custom' && !empty($validated['end_date'])
            ? $validated['end_date']
            : null;

        $campaign = $seller->campaigns()->create([
            'name' => $validated['name'],
            'bidding_type' => $validated['bidding_type'],
            'cpc_bid' => $validated['bidding_type'] === 'cpc' ? $validated['cpc_bid'] : null,
            'daily_budget' => $validated['daily_budget'],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'views_count' => 0,
            'clicks_count' => 0,
            'orders_count' => 0,
            'spend' => 0.00,
            'revenue' => 0.00,
        ]);

        $campaign->products()->sync($validated['product_ids']);

        return redirect()->route('seller.campaigns.index')
            ->with('success', "Campaign '{$campaign->name}' launched successfully! Your product ads are now live across OneStall.");
    }

    /**
     * Pause or resume a campaign.
     */
    public function toggle(SellerCampaign $campaign): RedirectResponse
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller || $campaign->seller_id !== $seller->id, 403);

        $newStatus = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->update(['status' => $newStatus]);

        $actionText = $newStatus === 'active' ? 'resumed' : 'paused';

        return back()->with('success', "Campaign '{$campaign->name}' has been {$actionText}.");
    }

    /**
     * Delete a campaign.
     */
    public function destroy(SellerCampaign $campaign): RedirectResponse
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller || $campaign->seller_id !== $seller->id, 403);

        $name = $campaign->name;
        $campaign->products()->detach();
        $campaign->delete();

        return back()->with('success', "Campaign '{$name}' has been removed.");
    }
}
