<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CustomerLoginRequest;
use App\Http\Requests\Auth\CustomerRegisterRequest;
use App\Models\Customer;
use App\Models\Referral;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\Auth\AuthRedirectService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function __construct(
        protected AuthRedirectService $redirectService
    ) {}

    public function showLogin(): View
    {
        return view('auth.customer-login');
    }

    public function login(CustomerLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        $redirectUrl = $this->redirectService->handleLoginSuccess($user, $request);

        return redirect()->intended($redirectUrl);
    }

    public function showRegister(): View
    {
        return view('auth.customer-register');
    }

    public function register(CustomerRegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $referralEnabled = filter_var(setting('referral_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
            $refCodeInput = strtoupper(trim((string) $request->input('referral_code', '')));
            $referrer = ($referralEnabled && $refCodeInput !== '')
                ? User::where('referral_code', $refCodeInput)->first()
                : null;

            $refereeBonus = $referrer ? max(0.0, (float) setting('referral_referee_bonus', 50.00)) : 0.00;
            $referrerBonus = $referrer ? max(0.0, (float) setting('referral_referrer_bonus', 50.00)) : 0.00;

            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'password' => Hash::make($request->input('password')),
                'status' => UserStatus::ACTIVE,
                'wallet_balance' => $refereeBonus,
                'referred_by' => $referrer?->id,
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
            ]);

            $user->ensureReferralCode();
            $user->assignRole('customer');

            Customer::create([
                'user_id' => $user->id,
            ]);

            if ($referrer && $referrer->id !== $user->id) {
                if ($referrerBonus > 0) {
                    $newReferrerBal = round((float) $referrer->wallet_balance + $referrerBonus, 2);
                    $referrer->update(['wallet_balance' => $newReferrerBal]);

                    WalletTransaction::create([
                        'user_id' => $referrer->id,
                        'type' => 'credit',
                        'amount' => $referrerBonus,
                        'balance_after' => $newReferrerBal,
                        'reference_type' => User::class,
                        'reference_id' => $user->id,
                        'description' => "Referral reward for inviting {$user->name}",
                    ]);
                }

                if ($refereeBonus > 0) {
                    WalletTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'credit',
                        'amount' => $refereeBonus,
                        'balance_after' => $refereeBonus,
                        'reference_type' => User::class,
                        'reference_id' => $referrer->id,
                        'description' => "Welcome referral bonus via code {$referrer->referral_code}",
                    ]);
                }

                Referral::create([
                    'referrer_id' => $referrer->id,
                    'referee_id' => $user->id,
                    'referral_code' => (string) $referrer->referral_code,
                    'referrer_bonus' => $referrerBonus,
                    'referee_bonus' => $refereeBonus,
                    'status' => 'rewarded',
                    'rewarded_at' => now(),
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        $redirectUrl = $this->redirectService->handleLoginSuccess($user, $request);

        return redirect($redirectUrl)->with('success', 'Welcome to ' . setting('name', 'OneStall') . '! Your account has been created.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user && function_exists('activity')) {
            activity('auth')->causedBy($user)->log('User signed out');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'You have been successfully signed out.');
    }
}
