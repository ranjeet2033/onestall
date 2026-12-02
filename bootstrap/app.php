<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api_v1.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->prefix('seller')
                ->name('seller.')
                ->group(base_path('routes/seller.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);
        $middleware->append(\App\Http\Middleware\HandleRedirects::class);

        $middleware->validateCsrfTokens(except: [
            'payment/callback',
            'webhook/payment/*',
            'api/webhook/payment/*',
            'api/v1/cargo/webhook',
            'api/v1/integrations/*',
            'api/storefront/location/*',
        ]);

        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('admin*')) {
                return route('admin.login');
            }
            if ($request->is('seller*')) {
                return route('seller.login');
            }
            return route('login');
        });

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'seller.status' => \App\Http\Middleware\EnsureSellerStatus::class,
            'integration.auth' => \App\Http\Middleware\VerifyCustomApiCredentials::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Contracts\Encryption\DecryptException $e, \Illuminate\Http\Request $request) {
            // When an invalid or stale encrypted cookie is encountered (e.g. from previous sessions or key changes),
            // automatically clear stale cookies and redirect seamlessly without breaking the user experience.
            try {
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }
            } catch (\Throwable) {
                // Ignore session invalidation errors on broken session state
            }

            $redirectUrl = $request->fullUrl();
            $sessionCookie = config('session.cookie', 'onestall_session');
            $response = redirect()->to($redirectUrl);

            $response->withCookie(cookie()->forget($sessionCookie));
            $response->withCookie(cookie()->forget('remember_web'));
            $response->withCookie(cookie()->forget('remember_admin'));
            $response->withCookie(cookie()->forget('remember_seller'));
            $response->withCookie(cookie()->forget('XSRF-TOKEN'));

            foreach ($request->cookies->keys() as $cKey) {
                if (str_starts_with($cKey, 'remember_') || str_starts_with($cKey, 'onestall_') || str_starts_with($cKey, 'laravel_') || $cKey === 'XSRF-TOKEN') {
                    $response->withCookie(cookie()->forget($cKey));
                }
            }

            return $response;
        });
    })->create();
