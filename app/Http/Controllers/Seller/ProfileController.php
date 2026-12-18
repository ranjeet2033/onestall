<?php

declare(strict_types=1);

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerBankAccount;
use App\Services\Banking\BankVerificationServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the seller merchant profile & KYC credential status.
     */
    public function show(Request $request): View
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller, 403, 'No seller profile associated with this account.');

        $seller->load([
            'user',
            'bankAccounts',
            'documents',
            'stores',
        ]);

        $primaryBank = $seller->primaryBankAccount ?: $seller->bankAccounts()->first();
        $primaryStore = $seller->stores()->first();

        return view('seller.profile', compact('seller', 'primaryBank', 'primaryStore'));
    }

    /**
     * Update seller profile & contact details.
     */
    public function update(Request $request): RedirectResponse
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller, 403);

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['required', 'string', 'max:255'],
            'category_focus' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        $seller->business_name = $validated['business_name'];
        $seller->legal_name = $validated['legal_name'];
        $seller->category_focus = $validated['category_focus'] ?? $seller->category_focus;
        $seller->save();

        $user = Auth::user();
        $user->phone = $validated['phone'];
        $user->email = $validated['email'];
        $user->name = $validated['business_name'];
        $user->save();

        if (function_exists('activity')) {
            activity('seller_profile')
                ->causedBy($user)
                ->performedOn($seller)
                ->log('Seller merchant profile updated');
        }

        return back()->with('success', 'Merchant profile and registered contact credentials updated successfully.');
    }

    /**
     * Update logged-in seller account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_if(!$user || !$user->seller, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        if (function_exists('activity')) {
            activity('seller_security')
                ->causedBy($user)
                ->performedOn($user->seller)
                ->log('Seller account password updated from Seller Profile');
        }

        return redirect()->to(route('seller.profile') . '#security')
            ->with('success', 'Your seller account password has been updated successfully.');
    }

    /**
     * Add or update seller primary payout bank account.
     */
    public function updateBankAccount(Request $request, BankVerificationServiceInterface $bankService): RedirectResponse
    {
        $seller = Auth::user()->seller;
        abort_if(!$seller, 403);

        $request->merge([
            'ifsc' => strtoupper(trim((string) $request->input('ifsc'))),
            'account_no' => trim((string) $request->input('account_no')),
            'account_no_confirmation' => trim((string) $request->input('account_no_confirmation')),
        ]);

        $validated = $request->validate([
            'account_holder' => ['required', 'string', 'max:255'],
            'account_no' => ['required', 'string', 'regex:/^\d{8,24}$/', 'confirmed'],
            'account_no_confirmation' => ['required', 'string'],
            'ifsc' => ['required', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_name' => ['required', 'string', 'max:100'],
            'branch_name' => ['nullable', 'string', 'max:100'],
        ], [
            'account_no.regex' => 'Bank account number must contain 8 to 24 digits.',
            'account_no.confirmed' => 'Bank account number confirmation does not match.',
            'ifsc.regex' => 'IFSC code must be 11 characters (e.g. HDFC0001234).',
        ]);

        $check = $bankService->verifyAccount(
            $validated['account_no'],
            $validated['ifsc'],
            $validated['account_holder']
        );

        if (!$check['success']) {
            return redirect()->to(route('seller.profile') . '#bank')
                ->withInput()
                ->withErrors(['ifsc' => $check['message']]);
        }

        $primaryBank = $seller->primaryBankAccount ?: $seller->bankAccounts()->first();

        if ($primaryBank) {
            $primaryBank->update([
                'account_holder' => $validated['account_holder'],
                'account_no' => $validated['account_no'],
                'ifsc' => $validated['ifsc'],
                'bank_name' => $validated['bank_name'],
                'branch_name' => $validated['branch_name'] ?? null,
                'is_primary' => true,
                'verified_at' => null,
            ]);
        } else {
            SellerBankAccount::create([
                'seller_id' => $seller->id,
                'account_holder' => $validated['account_holder'],
                'account_no' => $validated['account_no'],
                'ifsc' => $validated['ifsc'],
                'bank_name' => $validated['bank_name'],
                'branch_name' => $validated['branch_name'] ?? null,
                'is_primary' => true,
                'verified_at' => null,
            ]);
        }

        if (function_exists('activity')) {
            activity('seller_bank')
                ->causedBy(Auth::user())
                ->performedOn($seller)
                ->log('Seller updated payout bank account details (pending admin verification)');
        }

        return redirect()->to(route('seller.profile') . '#bank')
            ->with('success', 'Bank account details saved and queued for admin payout verification.');
    }
}
