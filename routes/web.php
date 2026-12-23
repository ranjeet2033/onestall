<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\OtpAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Storefront\BrandController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CategoryController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\CustomerOrderController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\LocationController;
use App\Http\Controllers\Storefront\PaymentController;
use App\Http\Controllers\Storefront\ProductDetailController;
use App\Http\Controllers\Storefront\SearchController;
use App\Http\Controllers\Storefront\StoresPageController;
use App\Http\Controllers\Storefront\StoreController as PublicStoreController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

// Production Deep Health-Check Endpoint
Route::get('/healthz', [\App\Http\Controllers\HealthCheckController::class, 'check'])->name('healthz');

// Storefront Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home/products', [HomeController::class, 'loadMoreProducts'])->name('home.products.more');

// Quick Commerce Hyperlocal Discovery Portal
Route::get('/quick', [\App\Http\Controllers\Storefront\QuickCommerceController::class, 'index'])->name('quick.index');
Route::get('/api/v1/quick/nearby', [\App\Http\Controllers\Storefront\QuickCommerceController::class, 'nearbyStoresApi'])->name('quick.nearby_api');
// Order Tracking Redirect for Legacy URLs
Route::get('/orders/{order}/live-tracking', function (\App\Models\Order $order) {
    $fo = $order->fulfilmentOrders()->first();
    if ($fo) {
        return redirect()->route('orders.track', [$order->order_number, $fo->fulfilment_order_number]);
    }
    return redirect()->route('orders.show', $order->order_number);
})->name('orders.live_tracking');

// Discovery Pages (Search, Categories, Brands, Stores, Product Details, CMS)
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/c/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/categories/{slug}', fn (string $slug) => redirect()->route('category.show', $slug, 301));
Route::get('/b/{slug}', [BrandController::class, 'show'])->name('brand.show');
Route::get('/brands/{slug}', fn (string $slug) => redirect()->route('brand.show', $slug, 301));
Route::get('/quick-commerce', fn () => redirect()->route('quick.index', [], 301));
Route::get('/stores', [StoresPageController::class, 'index'])->name('stores.index');
Route::get('/p/{slug}', [ProductDetailController::class, 'show'])->name('product.show');
Route::post('/p/{slug}/review', [ProductDetailController::class, 'submitReview'])->name('product.review.submit');
Route::post('/p/{slug}/question', [ProductDetailController::class, 'submitQuestion'])->name('product.question.submit');
Route::get('/page/{slug}', [\App\Http\Controllers\Storefront\CmsPageController::class, 'show'])->name('pages.show');
Route::get('/pages/{slug}', fn (string $slug) => redirect()->route('pages.show', $slug, 301));

// Interactive Contact Us Desk
Route::get('/contact', [\App\Http\Controllers\Storefront\ContactController::class, 'index'])->name('contact');
Route::get('/contact-us', fn () => redirect()->route('contact', [], 301));
Route::post('/contact-us', [\App\Http\Controllers\Storefront\ContactController::class, 'submit'])->name('contact.submit');

// Top-Level Corporate & Legal Policy Vanity Aliases
Route::get('/about-us', fn () => redirect()->route('pages.show', 'about-us', 301))->name('about');
Route::get('/about', fn () => redirect()->route('pages.show', 'about-us', 301));
Route::get('/privacy-policy', fn () => redirect()->route('pages.show', 'privacy-policy', 301))->name('privacy');
Route::get('/privacy', fn () => redirect()->route('pages.show', 'privacy-policy', 301));
Route::get('/terms-of-service', fn () => redirect()->route('pages.show', 'terms-of-service', 301))->name('terms');
Route::get('/terms', fn () => redirect()->route('pages.show', 'terms-of-service', 301));
Route::get('/terms-and-conditions', fn () => redirect()->route('pages.show', 'terms-of-service', 301));
Route::get('/returns-and-cancellation', fn () => redirect()->route('pages.show', 'returns-and-cancellation', 301))->name('returns.policy');
Route::get('/return-policy', fn () => redirect()->route('pages.show', 'returns-and-cancellation', 301));
Route::get('/refund-policy', fn () => redirect()->route('pages.show', 'returns-and-cancellation', 301));
Route::get('/shipping-policy', fn () => redirect()->route('pages.show', 'shipping-policy', 301))->name('shipping.policy');
Route::get('/campaigns', [\App\Http\Controllers\Storefront\CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaign/{slug}', [\App\Http\Controllers\Storefront\CampaignController::class, 'show'])->name('campaign.show');

// Dynamic Sitemaps & Robots.txt (Blueprint Section 32)
Route::get('/sitemap.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-products.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'products'])->name('sitemap.products');
Route::get('/sitemap-products-{chunk}.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'products'])->name('sitemap.products.chunk');
Route::get('/sitemap-categories.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('/sitemap-brands.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'brands'])->name('sitemap.brands');
Route::get('/sitemap-stores.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'stores'])->name('sitemap.stores');
Route::get('/sitemap-pages.xml', [\App\Http\Controllers\Storefront\SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/robots.txt', [\App\Http\Controllers\Storefront\SitemapController::class, 'robots'])->name('robots');

// Full Cart Page & Actions (Dual AJAX / HTTP form fallback)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/save-for-later/{id}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
Route::post('/cart/move-to-cart/{id}', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/cart/accept-price-changes', [CartController::class, 'acceptPriceChanges'])->name('cart.accept-price-changes');

// Single-Page Checkout & Order Placement (Blueprint Sections 10 and 22)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/address', [CheckoutController::class, 'addAddress'])->name('checkout.address.add');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::get('/checkout/success/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Customer Profile & Address Management
    Route::get('/customer/profile', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'index'])->name('customer.profile');
    Route::get('/profile', fn () => redirect()->route('customer.profile', request()->query(), 301))->name('profile');
    Route::put('/customer/profile', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('/customer/password', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'updatePassword'])->name('customer.password.update');
    Route::post('/customer/addresses', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'storeAddress'])->name('customer.address.store');
    Route::put('/customer/addresses/{address}', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'updateAddress'])->name('customer.address.update');
    Route::post('/customer/addresses/{address}/set-default', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'setDefaultAddress'])->name('customer.address.set-default');
    Route::delete('/customer/addresses/{address}', [\App\Http\Controllers\Storefront\CustomerProfileController::class, 'destroyAddress'])->name('customer.address.delete');

    // Customer Order Management & Returns (Blueprint Sections 21 & 26)
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order_number}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order_number}/invoice', [CustomerOrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/orders/{order_number}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order_number}/reorder', [CustomerOrderController::class, 'reorder'])->name('orders.reorder');
    Route::get('/orders/{order_number}/track/{fo_number}', [CustomerOrderController::class, 'track'])->name('orders.track');
    Route::post('/orders/{order_number}/track/{fo_number}/ndr', [CustomerOrderController::class, 'resolveNdr'])->name('orders.ndr.resolve');
    Route::post('/orders/{order_number}/return/{fo_number}', [CustomerOrderController::class, 'submitReturn'])->name('orders.return');
    Route::get('/orders/{order_number}/return-item/{item_id}', [CustomerOrderController::class, 'returnForm'])->name('orders.return.form');
    Route::post('/orders/{order_number}/return-item/{item_id}', [CustomerOrderController::class, 'submitItemReturn'])->name('orders.return.item');
    Route::post('/orders/{order_number}/cancel-item/{item_id}', [CustomerOrderController::class, 'cancelItem'])->name('orders.cancel.item');
    Route::get('/orders/{order_number}/returns/{return_number}', [CustomerOrderController::class, 'trackReturn'])->name('orders.return.track');

    // In-App Notification Center & Channel Preferences (Blueprint Section 27)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/preferences', [\App\Http\Controllers\NotificationController::class, 'updatePreferences'])->name('preferences.update');
        Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('mark_all_read');
        Route::delete('/clear-all', [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('clear_all');
    });
    Route::get('/api/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCountApi'])->name('notifications.unread_count');
});

// Payment Processing (Gateway Checkout, Callback, Retry & Webhooks)
Route::get('/payment/pay/{order_number}', [PaymentController::class, 'pay'])->name('payment.pay');
Route::match(['get', 'post'], '/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/retry/{order_number}', [PaymentController::class, 'retry'])->name('payment.retry');
Route::post('/webhook/payment/{gateway}', [PaymentController::class, 'webhook'])
    ->middleware('throttle:60,1')
    ->name('payment.webhook');

// Full Wishlist Page & Actions
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::get('/wishlist/share/{token}', [WishlistController::class, 'share'])->name('wishlist.share');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::post('/wishlist/move-to-cart/{id}', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');
Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Storefront Location, Cart, Search & Wishlist Interactive Endpoints
Route::prefix('api/storefront')->name('storefront.')->group(function () {
    // Location
    Route::get('/location/current', [LocationController::class, 'current'])->name('location.current');
    Route::post('/location/set', [LocationController::class, 'set'])->name('location.set');
    Route::post('/location/reverse', [LocationController::class, 'reverse'])->name('location.reverse');
    Route::get('/location/search', [LocationController::class, 'search'])->name('location.search');

    // Cart
    Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/save-for-later/{id}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
    Route::post('/cart/move-to-cart/{id}', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
    Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
    Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
    Route::post('/cart/accept-price-changes', [CartController::class, 'acceptPriceChanges'])->name('cart.accept-price-changes');

    // Search suggestions
    Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

    // Wishlist
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist/status', [WishlistController::class, 'status'])->name('wishlist.status');
    Route::post('/wishlist/move-to-cart/{id}', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');
    Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

    // Pincode fulfillment check & auto-detect lookup
    Route::post('/pincode/check', [ProductDetailController::class, 'checkPincode'])->name('pincode.check');
    Route::get('/pincode/lookup/{pincode}', [CheckoutController::class, 'lookupPincode'])->name('pincode.lookup');
});

// Direct Pincode Lookup Fallback Route
Route::get('/pincode/lookup/{pincode}', [CheckoutController::class, 'lookupPincode'])->name('pincode.lookup.direct');

// Public Seller Storefront (SEO Friendly / Blueprint Section 7)
Route::get('/store/{slug}', [PublicStoreController::class, 'show'])->name('store.show');
Route::post('/store/{slug}/toggle-follow', [PublicStoreController::class, 'toggleFollow'])->name('store.follow');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    // Customer Login & Registration
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');

    // Phone OTP Login
    Route::prefix('login/otp')->name('login.otp')->group(function () {
        Route::get('/', [OtpAuthController::class, 'showOtpForm']);
        Route::post('/send', [OtpAuthController::class, 'sendOtp'])->name('.send');
        Route::post('/verify', [OtpAuthController::class, 'verifyOtp'])->name('.verify');
    });

    // Password Reset
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.store');
});

// Authenticated Actions
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    // Email Verification
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
});

// Direct browser URL to create storage symlink on live servers (No SSH/terminal needed)
Route::get('/link-storage', function () {
    $results = [];
    $target = storage_path('app/public');

    // 1. Ensure target storage/app/public directory exists
    if (!file_exists($target)) {
        @mkdir($target, 0775, true);
        $results[] = "Created directory: {$target}";
    }

    // 2. Run Artisan storage:link
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        $artisanOut = trim(\Illuminate\Support\Facades\Artisan::output());
        $results[] = "Artisan storage:link: " . ($artisanOut ?: "Completed successfully");
    } catch (\Throwable $e) {
        $results[] = "Artisan storage:link notice: " . $e->getMessage();
    }

    // 3. Verify public/storage link
    $link = public_path('storage');
    if (file_exists($link) || is_link($link)) {
        $results[] = "public/storage link verified at: {$link}";
    } else {
        if (function_exists('symlink')) {
            $symCreated = @symlink($target, $link);
            $results[] = $symCreated ? "Manual symlink created: {$link} -> {$target}" : "Manual symlink skipped (Fallback route is active)";
        }
    }

    // 4. cPanel support (if public_html exists)
    $siblingPublicHtml = dirname(base_path()) . '/public_html';
    if (is_dir($siblingPublicHtml)) {
        $cpanelLink = $siblingPublicHtml . '/storage';
        if (!file_exists($cpanelLink) && !is_link($cpanelLink) && function_exists('symlink')) {
            $cpanelCreated = @symlink($target, $cpanelLink);
            $results[] = $cpanelCreated ? "cPanel public_html/storage link created: {$cpanelLink}" : "cPanel symlink skipped";
        } elseif (file_exists($cpanelLink) || is_link($cpanelLink)) {
            $results[] = "cPanel public_html/storage link exists at: {$cpanelLink}";
        }
    }

    $statusHtml = implode("<br>", array_map(fn($r) => "✅ " . e($r), $results));

    return response("
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Storage Link Status - OneStall</title>
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #F8FAFC; color: #1E293B; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
            .card { background: white; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.08); max-width: 600px; width: 100%; padding: 32px; }
            .badge { display: inline-block; background: #EBF3FF; color: #0056D2; font-weight: 700; font-size: 12px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px; }
            h1 { font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 8px 0; }
            p { font-size: 13px; color: #64748B; margin: 0 0 20px 0; line-height: 1.5; }
            .log { background: #0F172A; color: #38BDF8; font-family: monospace; font-size: 13px; padding: 16px; border-radius: 12px; line-height: 1.8; margin-bottom: 24px; word-break: break-all; }
            .btn { display: inline-block; background: #0056D2; color: white; text-decoration: none; font-weight: 700; font-size: 13px; padding: 10px 20px; border-radius: 10px; transition: 0.2s; }
            .btn:hover { background: #0044A8; }
        </style>
    </head>
    <body>
        <div class='card'>
            <span class='badge'>ONESTALL SYSTEM UTILITY</span>
            <h1>Storage Linked Successfully</h1>
            <p>Your storage folder is now connected with public directory. Product images are now accessible.</p>
            <div class='log'>{$statusHtml}</div>
            <a href='/' class='btn'>Go to Homepage &rarr;</a>
        </div>
    </body>
    </html>
    ", 200, ['Content-Type' => 'text/html']);
})->name('link.storage.direct');

Route::get('/storage-link', fn() => redirect('/link-storage'));

// Fallback route for storage files when public/storage symlink is missing on live/shared hosting
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(403);
    }

    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath) || !is_file($filePath)) {
        abort(404);
    }

    $mime = @mime_content_type($filePath) ?: 'application/octet-stream';
    return response()->file($filePath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.fallback');
