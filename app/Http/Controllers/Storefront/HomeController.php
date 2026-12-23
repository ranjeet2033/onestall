<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Storefront\CartService;
use App\Services\Storefront\LocationService;
use App\Services\Storefront\StorefrontService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        protected StorefrontService $storefrontService,
        protected LocationService $locationService
    ) {}

    /**
     * Render OneStall omnichannel storefront homepage.
     */
    public function index(Request $request): View
    {
        $location = $this->locationService->getCurrentLocation($request);
        $heroBanners = $this->storefrontService->getHeroBanners();
        $promoBanners = $this->storefrontService->getPromoBanners();
        $featuredCampaigns = $this->storefrontService->getActiveCampaigns(3);
        $availableCoupons = $this->storefrontService->getActivePublicCoupons(4);
        $quickCommerce = $this->storefrontService->getQuickCommerceStatus($location['lat'], $location['lng']);
        $categories = $this->storefrontService->getCategories();
        $nearbyStores = $this->storefrontService->getNearbyStores($location['lat'], $location['lng']);
        $dealsProducts = $this->storefrontService->getDealsProducts(8);
        $bestSellers = $this->storefrontService->getBestSellers(8);
        $brands = $this->storefrontService->getBrands(12);
        $onestallStores = $this->storefrontService->getOnestallStores(6);
        $recommendedProducts = $this->storefrontService->getRecommendedProducts(12);

        return view('storefront.home', [
            'appName' => setting('name', 'OneStall'),
            'location' => $location,
            'heroBanners' => $heroBanners,
            'promoBanners' => $promoBanners,
            'featuredCampaigns' => $featuredCampaigns,
            'availableCoupons' => $availableCoupons,
            'quickCommerce' => $quickCommerce,
            'categories' => $categories,
            'nearbyStores' => $nearbyStores,
            'dealsProducts' => $dealsProducts,
            'bestSellers' => $bestSellers,
            'brands' => $brands,
            'onestallStores' => $onestallStores,
            'recommendedProducts' => $recommendedProducts,
            'deliveryRadius' => setting('default_delivery_radius_km', 8.00),
            'currencySymbol' => setting('currency_symbol', '₹'),
            'freeDeliveryThreshold' => setting('free_delivery_threshold', 499.00),
        ]);
    }

    /**
     * Infinite-scroll JSON endpoint for homepage products.
     */
    public function loadMoreProducts(Request $request): JsonResponse
    {
        $perPage = 12;
        $excludeIds = array_values(array_filter(
            array_map('intval', explode(',', (string) $request->input('exclude', ''))),
            fn (int $id) => $id > 0
        ));

        $query = Product::active()
            ->ecommerceEligible()
            ->with(['media', 'defaultVariant', 'variants', 'brand', 'seller', 'category'])
            ->latest('id');

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $paginator = $query->paginate($perPage);
        $html = view('storefront.partials.home-product-cards', [
            'products' => $paginator->items(),
        ])->render();

        return response()->json([
            'html' => $html,
            'has_more' => $paginator->hasMorePages(),
            'next_page' => $paginator->currentPage() + 1,
            'total' => $paginator->total(),
        ]);
    }
}
