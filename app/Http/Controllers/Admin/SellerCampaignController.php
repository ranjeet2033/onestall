<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerCampaign;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SellerCampaignController extends Controller
{
    /**
     * Display listing of all merchant advertisement campaigns.
     */
    public function index(Request $request): View
    {
        $query = SellerCampaign::with(['seller', 'products'])->latest('id');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('seller', function ($sq) use ($search) {
                      $sq->where('store_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $campaigns = $query->paginate(15)->withQueryString();

        $metrics = [
            'total' => SellerCampaign::count(),
            'active' => SellerCampaign::where('status', 'active')->count(),
            'paused' => SellerCampaign::where('status', 'paused')->count(),
            'total_spend' => (float) SellerCampaign::sum('spend'),
            'total_clicks' => (int) SellerCampaign::sum('clicks_count'),
            'total_views' => (int) SellerCampaign::sum('views_count'),
        ];

        return view('admin.seller_campaigns.index', [
            'campaigns' => $campaigns,
            'metrics' => $metrics,
        ]);
    }

    /**
     * Toggle or pause/resume a merchant campaign.
     */
    public function toggle(SellerCampaign $campaign): RedirectResponse
    {
        $newStatus = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->update(['status' => $newStatus]);

        return back()->with('success', "Campaign '{$campaign->name}' status changed to {$newStatus}.");
    }
}
