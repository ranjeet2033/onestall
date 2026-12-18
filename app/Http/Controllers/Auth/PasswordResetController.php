<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm(Request $request): View
    {
        $portal = $this->resolvePortal($request);

        return view('auth.forgot-password', [
            'portal' => $portal,
        ]);
    }

    public function sendResetLinkEmail(ForgotPasswordRequest $request): RedirectResponse
    {
        $portal = $this->resolvePortal($request);
        $capturedUrl = null;

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) use ($portal, &$capturedUrl): string {
            $routeName = match ($portal) {
                'admin' => 'admin.password.reset',
                'seller' => 'seller.password.reset',
                default => 'password.reset',
            };

            $url = url(route($routeName, [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $capturedUrl = $url;

            return $url;
        });

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );
        } finally {
            ResetPassword::createUrlUsing(fn () => null);
            // Restore default Laravel reset link builder behavior by resetting static closure cleanly
            $this->restoreDefaultResetUrlCallback();
        }

        if ($status === Password::RESET_LINK_SENT) {
            $redirect = back()->with('status', __($status));

            // On local dev using 'log' mail driver, expose the reset link in flash so it can be clicked immediately without inspecting logs
            if ($capturedUrl && app()->environment('local') && config('mail.default') === 'log') {
                $redirect->with('dev_reset_url', $capturedUrl);
            }

            return $redirect;
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    public function showResetForm(Request $request, string $token): View
    {
        $portal = $this->resolvePortal($request);

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
            'portal' => $portal,
        ]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $portal = $this->resolvePortal($request);
        $resetUser = null;

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use (&$resetUser) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                $resetUser = $user;

                event(new PasswordReset($user));

                if (function_exists('activity')) {
                    activity('auth')->causedBy($user)->log('Password reset completed via recovery link');
                }
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            $loginRoute = $this->resolvePostResetLoginRoute($portal, $resetUser);

            return redirect()->route($loginRoute)->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    protected function resolvePortal(Request $request): string
    {
        $routeName = (string) ($request->route()?->getName() ?? '');

        if (str_starts_with($routeName, 'admin.')) {
            return 'admin';
        }

        if (str_starts_with($routeName, 'seller.')) {
            return 'seller';
        }

        $requested = strtolower((string) $request->input('portal', $request->query('portal', 'customer')));

        return in_array($requested, ['admin', 'seller', 'customer'], true) ? $requested : 'customer';
    }

    protected function resolvePostResetLoginRoute(string $portal, ?User $user): string
    {
        if ($portal === 'admin') {
            return 'admin.login';
        }

        if ($portal === 'seller') {
            return 'seller.login';
        }

        if ($user) {
            if ($user->hasAnyRole(['super_admin', 'admin', 'support_admin', 'catalog_manager', 'finance_admin', 'support_staff'])) {
                return 'admin.login';
            }

            if ($user->hasAnyRole(['seller_owner', 'store_manager', 'inventory_staff', 'packing_staff']) || $user->seller) {
                return 'seller.login';
            }
        }

        return 'login';
    }

    protected function restoreDefaultResetUrlCallback(): void
    {
        $ref = new \ReflectionProperty(ResetPassword::class, 'createUrlCallback');
        $ref->setAccessible(true);
        $ref->setValue(null, null);
    }
}
