<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProductStatus;
use App\Enums\SellerStatus;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use App\Services\Admin\AdminDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminApiController extends ApiController
{
    public function __construct(
        protected AdminDashboardService $dashboardService
    ) {}

    /**
     * Admin login returning a Sanctum API token.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->error('Invalid admin credentials.', 401);
        }

        if (! $user->hasAnyRole(['super_admin', 'admin', 'staff'])) {
            return $this->error('Access denied. Admin privileges required.', 403);
        }

        $token = $user->createToken('onestall-admin-app')->plainTextToken;

        return $this->success([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
            ],
        ], 'Admin login successful');
    }

    /**
     * Admin dashboard KPIs and top sellers.
     */
    public function dashboard(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $range = (string) $request->query('range', '30d');
        if (! in_array($range, ['today', '7d', '30d', '90d'], true)) {
            $range = '30d';
        }

        return $this->success([
            'range' => $range,
            'stats' => $this->dashboardService->getTopStats($range),
            'widgets' => $this->dashboardService->getWidgetsData(),
            'top_sellers' => $this->dashboardService->getTopSellers($range),
        ]);
    }

    /**
     * List sellers for approval & management.
     */
    public function sellers(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $query = Seller::with(['user', 'store'])->latest();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $sellers = $query->paginate(20);
        $sellers->getCollection()->transform(fn (Seller $s) => [
            'id' => $s->id,
            'business_name' => $s->business_name,
            'gstin' => $s->gstin,
            'status' => $s->status instanceof SellerStatus ? $s->status->value : $s->status,
            'status_label' => $s->status instanceof SellerStatus ? $s->status->label() : (string) $s->status,
            'owner_name' => $s->user?->name,
            'owner_email' => $s->user?->email,
            'store_name' => $s->store?->name,
            'created_at' => $s->created_at?->toIso8601String(),
        ]);

        return $this->success($sellers);
    }

    /**
     * Update seller status (approve / suspend / reject).
     */
    public function updateSellerStatus(Request $request, Seller $seller): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:approved,rejected,suspended,pending'],
        ]);

        $seller->status = SellerStatus::from($validated['status']);
        $seller->save();

        return $this->success([
            'id' => $seller->id,
            'status' => $seller->status->value,
        ], 'Seller status updated.');
    }

    /**
     * List products for moderation.
     */
    public function products(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $query = Product::with(['seller', 'category', 'brand'])->latest();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $products = $query->paginate(20);
        $products->getCollection()->transform(fn (Product $p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'base_price' => (float) ($p->base_price ?? 0),
            'status' => $p->status instanceof ProductStatus ? $p->status->value : $p->status,
            'status_label' => $p->status instanceof ProductStatus ? $p->status->label() : (string) $p->status,
            'is_deal_approved' => (bool) $p->is_deal_approved,
            'seller_name' => $p->seller?->business_name,
            'category_name' => $p->category?->name,
            'brand_name' => $p->brand?->name,
        ]);

        return $this->success($products);
    }

    /**
     * Approve or reject a product.
     */
    public function updateProductStatus(Request $request, Product $product): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:active,rejected,inactive,pending_review'],
        ]);

        $product->status = ProductStatus::from($validated['status']);
        $product->save();

        return $this->success([
            'id' => $product->id,
            'status' => $product->status->value,
        ], 'Product moderation status updated.');
    }

    /**
     * Toggle Admin approval for Trending Deals & Top Offers section.
     */
    public function toggleDeal(Request $request, Product $product): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $product->is_deal_approved = ! (bool) $product->is_deal_approved;
        $product->save();

        \Illuminate\Support\Facades\Cache::forget('storefront.deals_8');
        \Illuminate\Support\Facades\Cache::forget('storefront.deals_12');

        return $this->success([
            'id' => $product->id,
            'is_deal_approved' => (bool) $product->is_deal_approved,
        ], $product->is_deal_approved ? 'Added to Deals section.' : 'Removed from Deals section.');
    }

    /**
     * List master orders for Admin.
     */
    public function orders(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $orders = Order::with(['customer.user'])
            ->latest()
            ->paginate(20);

        $orders->getCollection()->transform(fn (Order $o) => [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'customer_name' => $o->customer?->user?->name ?? 'Guest',
            'grand_total' => (float) ($o->grand_total ?? 0),
            'status' => is_object($o->status) ? $o->status->value : (string) $o->status,
            'payment_method' => $o->payment_method,
            'payment_status' => is_object($o->payment_status) ? $o->payment_status->value : (string) $o->payment_status,
            'created_at' => $o->created_at?->toIso8601String(),
        ]);

        return $this->success($orders);
    }

    /**
     * List customers directory for Admin.
     */
    public function customers(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $customers = Customer::with('user')
            ->withCount('orders')
            ->latest()
            ->paginate(20);

        $customers->getCollection()->transform(fn (Customer $c) => [
            'id' => $c->id,
            'name' => $c->user?->name,
            'email' => $c->user?->email,
            'phone' => $c->user?->phone,
            'orders_count' => (int) ($c->orders_count ?? 0),
        ]);

        return $this->success($customers);
    }

    /**
     * List promotional coupons.
     */
    public function coupons(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $coupons = Coupon::latest()->take(50)->get();

        return $this->success($coupons);
    }

    /**
     * List all banners configured in Admin Panel.
     */
    public function banners(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $banners = Banner::orderBy('position')->orderBy('sort')->get();

        return $this->success($banners);
    }

    /**
     * Create a new banner from Admin API.
     */
    public function storeBanner(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'in:hero,home_hero,deal_banner,home_sub,category_strip,sidebar'],
            'image_url' => ['required', 'string', 'max:500'],
            'link' => ['nullable', 'string', 'max:500'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $pos = match ($validated['position'] ?? 'home_hero') {
            'hero' => 'home_hero',
            'deal_banner' => 'home_sub',
            default => $validated['position'] ?? 'home_hero',
        };

        $banner = Banner::create([
            'title' => $validated['title'],
            'position' => $pos,
            'image' => $validated['image_url'],
            'link' => $validated['link'] ?? '#',
            'sort' => $validated['sort'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return $this->success($banner, 'Banner created successfully.', 201);
    }

    /**
     * Delete a banner from Admin API.
     */
    public function deleteBanner(Request $request, Banner $banner): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $banner->delete();

        return $this->success(null, 'Banner deleted.');
    }

    /**
     * List all categories for Admin API.
     */
    public function categories(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $categories = Category::with('parent:id,name')
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return $this->success($categories);
    }

    /**
     * Create a new category from Admin API.
     */
    public function storeCategory(Request $request): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'image' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => \Illuminate\Support\Str::slug($validated['name']) . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(4)),
            'parent_id' => $validated['parent_id'] ?? null,
            'image' => $validated['image'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return $this->success($category, 'Category created successfully.', 201);
    }

    /**
     * Delete a category from Admin API.
     */
    public function deleteCategory(Request $request, Category $category): JsonResponse
    {
        if (! $this->ensureAdmin($request)) {
            return $this->error('Forbidden.', 403);
        }

        $category->delete();

        return $this->success(null, 'Category deleted.');
    }

    private function ensureAdmin(Request $request): bool
    {
        $user = $request->user();

        return $user !== null && $user->hasAnyRole(['super_admin', 'admin', 'staff']);
    }
}
