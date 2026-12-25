<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProductStatus;
use App\Enums\StoreStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Campaign;
use App\Models\CmsPage;
use App\Models\Product;
use App\Models\Store;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicPageApiController extends ApiController
{
    /**
     * List active CMS policy & informational pages.
     */
    public function pages(): JsonResponse
    {
        $pages = CmsPage::active()
            ->orderBy('title')
            ->get(['id', 'title', 'slug', 'meta_title', 'meta_description', 'updated_at']);

        return $this->success($pages);
    }

    /**
     * Get single CMS page by slug (about-us, privacy-policy, terms-of-service, etc.).
     */
    public function pageDetail(string $slug): JsonResponse
    {
        $page = CmsPage::active()->where('slug', $slug)->first();
        if (! $page) {
            return $this->error('Page not found.', 404);
        }

        return $this->success([
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'content' => $page->content,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
            'updated_at' => $page->updated_at?->toIso8601String(),
        ]);
    }

    /**
     * Public Stores Directory with optional search & quick-commerce filter.
     */
    public function stores(Request $request): JsonResponse
    {
        $query = Store::where('status', StoreStatus::ACTIVE)
            ->with('seller')
            ->withCount(['products' => fn ($q) => $q->where('status', ProductStatus::ACTIVE)]);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('quick_only')) {
            $query->where('accepts_quick_commerce', true);
        }

        $stores = $query->orderByDesc('rating_avg')
            ->orderBy('name')
            ->paginate((int) $request->query('per_page', 20));

        $stores->getCollection()->transform(fn (Store $s) => [
            'id' => $s->id,
            'name' => $s->name,
            'slug' => $s->slug,
            'description' => $s->description,
            'logo_url' => $s->logo ? asset('storage/' . $s->logo) : null,
            'banner_url' => $s->banner ? asset('storage/' . $s->banner) : null,
            'rating_avg' => (float) ($s->rating_avg ?? 0),
            'rating_count' => (int) ($s->rating_count ?? 0),
            'accepts_quick_commerce' => (bool) $s->accepts_quick_commerce,
            'accepts_pickup' => (bool) $s->accepts_pickup,
            'delivery_radius_km' => $s->effectiveDeliveryRadius(),
            'quick_prep_time_minutes' => (int) ($s->quick_prep_time_minutes ?? 20),
            'products_count' => (int) ($s->products_count ?? 0),
        ]);

        return $this->success($stores);
    }

    /**
     * Public Store profile & its active products.
     */
    public function storeDetail(string $slug): JsonResponse
    {
        $store = Store::where('slug', $slug)
            ->where('status', StoreStatus::ACTIVE)
            ->with('timings')
            ->first();

        if (! $store) {
            return $this->error('Store not found.', 404);
        }

        $products = Product::active()
            ->where('store_id', $store->id)
            ->with(['defaultVariant.inventories', 'media', 'brand', 'category'])
            ->latest()
            ->take(24)
            ->get()
            ->map(function (Product $p) {
                $variant = $p->defaultVariant;
                $primaryMedia = $p->media->firstWhere('is_primary', true) ?? $p->media->first();
                $stock = $variant ? $variant->inventories->sum('stock_on_hand') : 0;

                return [
                    'id' => $p->id,
                    'title' => $p->title,
                    'slug' => $p->slug,
                    'price' => (float) ($variant?->price ?? $p->base_price ?? 0),
                    'mrp' => (float) ($variant?->mrp ?? $p->mrp ?? 0),
                    'rating_avg' => (float) ($p->rating_avg ?? 0),
                    'in_stock' => $stock > 0,
                    'brand' => $p->brand?->name,
                    'category' => $p->category?->name,
                    'image_url' => $primaryMedia?->url,
                ];
            });

        return $this->success([
            'store' => [
                'id' => $store->id,
                'name' => $store->name,
                'slug' => $store->slug,
                'description' => $store->description,
                'logo_url' => $store->logo ? asset('storage/' . $store->logo) : null,
                'banner_url' => $store->banner ? asset('storage/' . $store->banner) : null,
                'phone' => $store->phone,
                'email' => $store->email,
                'rating_avg' => (float) ($store->rating_avg ?? 0),
                'rating_count' => (int) ($store->rating_count ?? 0),
                'accepts_quick_commerce' => (bool) $store->accepts_quick_commerce,
                'accepts_pickup' => (bool) $store->accepts_pickup,
                'delivery_radius_km' => $store->effectiveDeliveryRadius(),
                'timings' => $store->timings,
            ],
            'products' => $products,
        ]);
    }

    /**
     * Active promotional campaigns & deals.
     */
    public function campaigns(): JsonResponse
    {
        $campaigns = Campaign::active()
            ->orderBy('ends_at')
            ->get()
            ->map(fn (Campaign $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'type' => $c->type,
                'type_label' => $c->type_label,
                'starts_at' => $c->starts_at?->toIso8601String(),
                'ends_at' => $c->ends_at?->toIso8601String(),
            ]);

        return $this->success($campaigns);
    }

    /**
     * Public Contact Us metadata.
     */
    public function contactInfo(): JsonResponse
    {
        return $this->success([
            'app_name' => setting('name', 'OneStall'),
            'company_name' => setting('company_name', 'OneStall (ANYURVA AYURVEDA PRIVATE LIMITED)'),
            'support_email' => setting('support_email', 'support@onestall.in'),
            'support_phone' => setting('support_phone', '+91 98399 91773'),
            'office_address' => setting('office_address', 'Plot No 5326 Street no 1 Preet Nagar Tajpur Road Ludhiana Punjab 141010'),
            'business_hours' => setting('business_hours', 'Monday - Sunday: 8:00 AM - 11:00 PM IST'),
        ]);
    }

    /**
     * Submit a public Contact Us inquiry.
     */
    public function submitContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:15'],
            'subject' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:order,refund,product,account,logistics,general'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $user = $request->user() ?? User::where('email', $validated['email'])->first() ?? User::first();
        $ticketNumber = 'AZ-TCK-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        if ($user) {
            $ticket = SupportTicket::create([
                'ticket_number' => $ticketNumber,
                'user_id' => $user->id,
                'subject' => $validated['subject'],
                'category' => $validated['category'],
                'priority' => TicketPriority::MEDIUM,
                'status' => TicketStatus::OPEN,
            ]);

            TicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'sender_type' => get_class($user),
                'sender_id' => $user->id,
                'message' => "Contact Inquiry from {$validated['name']} ({$validated['email']}"
                    . (! empty($validated['phone']) ? ', Phone: ' . $validated['phone'] : '')
                    . "):\n\n{$validated['message']}",
            ]);
        }

        return $this->success([
            'ticket_number' => $ticketNumber,
        ], "Thank you, {$validated['name']}! Ticket #{$ticketNumber} has been created.");
    }

    /**
     * Submit a Sell on OneStall partner onboarding inquiry (saved to SupportTicket queue).
     */
    public function sellOnOneStallInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:150'],
            'contact_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => ['required', 'email', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:100'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $user = $request->user() ?? User::where('email', $validated['email'])->first() ?? User::first();
        $reference = 'AZ-SLR-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        if ($user) {
            $ticket = SupportTicket::create([
                'ticket_number' => $reference,
                'user_id' => $user->id,
                'subject' => "Seller Onboarding: {$validated['business_name']} ({$validated['city']})",
                'category' => 'general',
                'priority' => TicketPriority::MEDIUM,
                'status' => TicketStatus::OPEN,
            ]);

            TicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'sender_type' => get_class($user),
                'sender_id' => $user->id,
                'message' => "Sell on OneStall Inquiry:\nBusiness: {$validated['business_name']}\nOwner: {$validated['contact_name']}\nPhone: {$validated['phone']}\nEmail: {$validated['email']}\nCity: {$validated['city']}",
            ]);
        }

        return $this->success([
            'reference_id' => $reference,
            'business_name' => $validated['business_name'],
        ], "Seller inquiry #{$reference} received! Our onboarding team will contact you shortly.");
    }

    /**
     * Check pincode delivery serviceability (with optional product_id for quick-commerce & COD).
     */
    public function checkPincode(Request $request, string $pincode): JsonResponse
    {
        $pincode = trim($pincode);
        if (! preg_match('/^[1-9][0-9]{5}$/', $pincode)) {
            return $this->error('Please enter a valid 6-digit Indian pincode.', 422);
        }

        $productId = $request->query('product_id');
        $product = $productId ? Product::with('seller.stores.location')->find((int) $productId) : null;
        $storeLoc = \App\Models\StoreLocation::where('pincode', $pincode)->first();

        $nearbyStore = null;
        if ($product && $product->is_quick_capable && $product->seller) {
            $nearbyStore = $product->seller->stores()
                ->where('status', StoreStatus::ACTIVE)
                ->where('accepts_quick_commerce', true)
                ->whereHas('location', fn ($l) => $l->where('pincode', $pincode))
                ->first();
        } elseif (! $product) {
            $nearbyStore = Store::where('status', StoreStatus::ACTIVE)
                ->where('accepts_quick_commerce', true)
                ->whereHas('location', fn ($l) => $l->where('pincode', $pincode))
                ->first();
        }

        $freeThreshold = (float) setting('free_delivery_threshold', 499.00);
        $baseDeliveryFee = (float) setting('base_delivery_fee', 40.00);
        $codAvailable = $product ? (bool) $product->is_cod_allowed : true;

        if ($nearbyStore) {
            return $this->success([
                'pincode' => $pincode,
                'city' => $nearbyStore->location?->city ?? $storeLoc?->city,
                'state' => $nearbyStore->location?->state ?? $storeLoc?->state,
                'serviceable' => true,
                'is_deliverable' => true,
                'is_quick_commerce' => true,
                'estimated_days' => '15-30 Minutes Express Delivery',
                'estimated_delivery' => '⚡ 15-30 Minutes Express Delivery',
                'delivery_fee' => 0,
                'free_delivery_threshold' => $freeThreshold,
                'fulfilled_by' => $nearbyStore->name,
                'cod_available' => $codAvailable,
                'quick_commerce_available' => true,
            ]);
        }

        if ($storeLoc) {
            return $this->success([
                'pincode' => $pincode,
                'city' => $storeLoc->city,
                'state' => $storeLoc->state,
                'serviceable' => true,
                'is_deliverable' => true,
                'serviceability_status' => 'confirmed',
                'is_quick_commerce' => false,
                'estimated_days' => '2-3 business days',
                'estimated_delivery' => '📦 Delivery in 2 - 3 business days',
                'delivery_fee' => $baseDeliveryFee,
                'free_delivery_threshold' => $freeThreshold,
                'fulfilled_by' => setting('name', 'OneStall') . ' Pan-India Logistics',
                'cod_available' => $codAvailable,
                'quick_commerce_available' => false,
            ]);
        }

        return $this->success([
            'pincode' => $pincode,
            'city' => null,
            'state' => null,
            'serviceable' => null,
            'is_deliverable' => null,
            'serviceability_status' => 'unknown',
            'is_quick_commerce' => false,
            'estimated_days' => null,
            'estimated_delivery' => 'Courier availability & ETA confirmed at checkout',
            'delivery_fee' => null,
            'free_delivery_threshold' => $freeThreshold,
            'fulfilled_by' => null,
            'cod_available' => $codAvailable,
            'quick_commerce_available' => false,
        ]);
    }
}
