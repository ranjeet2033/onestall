<?php

declare(strict_types=1);

namespace App\Http\Controllers\Seller;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Seller\SellerProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function __construct(
        protected SellerProductService $productService
    ) {}

    /**
     * Display seller product list with search, filters, pagination, and bulk actions.
     */
    public function index(Request $request): View
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403, 'No seller profile attached.');

        $filters = $request->only(['search', 'category_id', 'brand_id', 'status', 'stock', 'quick_capable', 'selling_channel']);
        $products = $this->productService->listProducts($seller, $filters, 15);

        // Load categories and brands for filter dropdowns (cached)
        $categories = Cache::remember('seller_products_filter_categories', 600, fn () => Category::orderBy('name')->get(['id', 'name']));
        $brands = Cache::remember("seller_filter_brands_{$seller->id}", 300, fn () => $seller->getApprovedBrands());

        // Efficient single-query status counts
        $statusCounts = Product::where('seller_id', $seller->id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $counts = [
            'all' => (int) $statusCounts->sum(),
            'active' => (int) ($statusCounts[ProductStatus::ACTIVE->value] ?? 0),
            'pending' => (int) ($statusCounts[ProductStatus::PENDING_REVIEW->value] ?? 0),
            'draft' => (int) ($statusCounts[ProductStatus::DRAFT->value] ?? 0),
            'rejected' => (int) ($statusCounts[ProductStatus::REJECTED->value] ?? 0),
        ];

        return view('seller.products.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => $categories,
            'brands' => $brands,
            'counts' => $counts,
        ]);
    }

    /**
     * Show form to create a new product.
     */
    public function create(): View
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $categories = $this->getNestedCategories();
        $brands = Cache::remember("seller_approved_brands_{$seller->id}", 300, function () use ($seller) {
            return $seller->getApprovedBrands();
        });

        return view('seller.products.create', [
            'seller' => $seller,
            'categories' => $categories,
            'categoryTree' => $this->getCategoryTree(),
            'brands' => $brands,
        ]);
    }

    /**
     * Store new product in database.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $uploadedMedia = $request->file('media', []);
        $product = $this->productService->createProduct($seller, $request->validated(), is_array($uploadedMedia) ? $uploadedMedia : []);

        $msg = $product->status === ProductStatus::PENDING_REVIEW
            ? 'Product created and submitted for admin review successfully!'
            : 'Product saved as draft successfully!';

        return redirect()->route('seller.products.index')->with('success', $msg);
    }

    /**
     * Show edit form with sticky save bar and unsaved-changes warning.
     */
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        $product->load([
            'variants.inventories',
            'media' => fn ($q) => $q->orderBy('sort_order'),
            'specifications',
            'category',
            'brand',
        ]);

        $seller = Auth::user()->seller;
        $categories = $this->getNestedCategories();
        $brands = Cache::remember("seller_approved_brands_{$seller->id}", 300, function () use ($seller) {
            return $seller->getApprovedBrands();
        });

        // Ensure current product's brand is available in dropdown even if pending/legacy
        if ($product->brand && !$brands->contains('id', $product->brand_id)) {
            $brands->push($product->brand);
        }

        return view('seller.products.edit', [
            'product' => $product,
            'seller' => $seller,
            'categories' => $categories,
            'categoryTree' => $this->getCategoryTree(),
            'brands' => $brands,
        ]);
    }

    /**
     * Update product details, variants, media, and specifications.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $uploadedMedia = $request->file('media', []);
        $result = $this->productService->updateProduct(
            $product,
            $request->validated(),
            is_array($uploadedMedia) ? $uploadedMedia : []
        );

        $updatedProduct = $result['product'];
        $retriggered = $result['retriggered_review'];

        if ($retriggered) {
            $msg = 'Sensitive changes detected (pricing, taxes, or core details). Product has been resubmitted for admin review.';
        } elseif ($updatedProduct->status === ProductStatus::PENDING_REVIEW) {
            $msg = 'Product changes saved and submitted for admin review!';
        } else {
            $msg = 'Product details and inventory updated successfully!';
        }

        return redirect()->route('seller.products.edit', $updatedProduct)
            ->with($retriggered ? 'info' : 'success', $msg);
    }

    /**
     * Soft delete a product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', "Product '{$product->title}' has been deleted.");
    }

    /**
     * Inline price & stock quick-edit AJAX handler.
     */
    public function quickUpdateVariant(Request $request, ProductVariant $variant): JsonResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $validated = $request->validate([
            'mrp' => ['nullable', 'numeric', 'min:0.01'],
            'selling_price' => ['nullable', 'numeric', 'min:0.01'],
            'quantity_on_hand' => ['nullable', 'integer', 'min:0'],
        ]);

        $updated = $this->productService->quickUpdateVariant($seller, $variant, $validated);

        return response()->json([
            'success' => true,
            'message' => "Quick update applied for SKU: {$updated->sku}",
            'variant' => [
                'id' => $updated->id,
                'mrp' => number_format((float) $updated->mrp, 2),
                'selling_price' => number_format((float) $updated->selling_price, 2),
                'stock' => $updated->inventories->sum('quantity_on_hand'),
            ],
        ]);
    }

    /**
     * Submit a draft or rejected product directly for admin QC review.
     */
    public function submitForReview(Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        if (in_array($product->status, [ProductStatus::DRAFT, ProductStatus::REJECTED], true)) {
            $product->update(['status' => ProductStatus::PENDING_REVIEW]);
            return back()->with('success', "Product '{$product->title}' has been submitted for Admin QC Review!");
        }

        return back()->with('info', "Product is already in {$product->status->label()} status.");
    }

    /**
     * Bulk actions handler (activate, deactivate, delete).
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $request->validate([
            'action' => ['required', 'in:activate,deactivate,delete,submit_review'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ]);

        $count = $this->productService->bulkAction($seller, $request->action, $request->product_ids);

        return back()->with('success', "Successfully processed {$count} product(s).");
    }

    /**
     * Export filtered products catalogue as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $filters = $request->only(['category_id', 'brand_id', 'status']);
        return $this->productService->exportCsv($seller, $filters);
    }

    /**
     * AJAX live SKU unique check.
     */
    public function checkSku(Request $request): JsonResponse
    {
        $seller = Auth::user()?->seller;
        abort_if(!$seller, 403);

        $sku = (string) $request->input('sku', '');
        $excludeId = $request->input('exclude_variant_id') ? (int) $request->input('exclude_variant_id') : null;

        $result = $this->productService->checkSkuAvailability($sku, $excludeId);

        return response()->json($result);
    }

    /**
     * Helper to retrieve nested categories formatted with hierarchy path.
     *
     * @return array<int, array{id: int, name: string, path: string}>
     */
    protected function getNestedCategories(): array
    {
        return Cache::remember('seller_nested_categories_flattened_v3', 3600, function () {
            $rootCategories = Category::with('children.children')
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get();

            $flattened = [];

            foreach ($rootCategories as $root) {
                $rootImg = $root->image_url;
                $flattened[] = [
                    'id' => $root->id,
                    'name' => $root->name,
                    'path' => $root->name,
                    'image' => $root->image,
                    'image_url' => $rootImg,
                ];

                foreach ($root->children as $child) {
                    $childImg = $child->image_url;
                    $flattened[] = [
                        'id' => $child->id,
                        'name' => $child->name,
                        'path' => "{$root->name} &rarr; {$child->name}",
                        'image' => $child->image,
                        'image_url' => $childImg,
                    ];

                    foreach ($child->children as $subChild) {
                        $subChildImg = $subChild->image_url;
                        $flattened[] = [
                            'id' => $subChild->id,
                            'name' => $subChild->name,
                            'path' => "{$root->name} &rarr; {$child->name} &rarr; {$subChild->name}",
                            'image' => $subChild->image,
                            'image_url' => $subChildImg,
                        ];
                    }
                }
            }

            return $flattened;
        });
    }

    /**
     * Get multi-tier category tree for Flipkart-style cascading column selector.
     *
     * @return array<int, array{id: int, name: string, image_url: string, children: array}>
     */
    protected function getCategoryTree(): array
    {
        return Cache::remember('seller_category_tree_hierarchy_v3', 3600, function () {
            $rootCategories = Category::whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->with(['children' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order')->with(['children' => function ($sq) {
                        $sq->where('is_active', true)->orderBy('sort_order');
                    }]);
                }])
                ->get();

            return $rootCategories->map(function ($root) {
                return [
                    'id' => $root->id,
                    'name' => $root->name,
                    'image_url' => $root->image_url,
                    'commission_rate' => $root->commission_rate ?? 10.00,
                    'children' => $root->children->map(function ($child) use ($root) {
                        return [
                            'id' => $child->id,
                            'parent_id' => $root->id,
                            'name' => $child->name,
                            'image_url' => $child->image_url,
                            'commission_rate' => $child->commission_rate ?? $root->commission_rate ?? 10.00,
                            'path' => "{$root->name} > {$child->name}",
                            'children' => $child->children->map(function ($sub) use ($root, $child) {
                                return [
                                    'id' => $sub->id,
                                    'parent_id' => $child->id,
                                    'name' => $sub->name,
                                    'image_url' => $sub->image_url,
                                    'commission_rate' => $sub->commission_rate ?? $child->commission_rate ?? $root->commission_rate ?? 10.00,
                                    'path' => "{$root->name} > {$child->name} > {$sub->name}",
                                    'children' => [],
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ];
            })->values()->all();
        });
    }
}
