<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
     * Display the authenticated administrator profile & security console.
     */
    public function show(): View
    {
        $user = Auth::user();
        $user->load('roles');

        return view('admin.profile', [
            'user' => $user,
        ]);
    }

    /**
     * Update administrator display name, email, and phone.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if (function_exists('activity')) {
            activity('admin_security')
                ->causedBy($user)
                ->performedOn($user)
                ->log('Administrator profile details updated');
        }

        return redirect()->route('admin.profile')
            ->with('success', 'Administrator profile details updated successfully.');
    }

    /**
     * Change / reset the authenticated administrator password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        if (function_exists('activity')) {
            activity('admin_security')
                ->causedBy($user)
                ->performedOn($user)
                ->log('Administrator password updated');
        }

        return redirect()->to(route('admin.profile') . '#password-security')
            ->with('success', 'Your administrator password has been updated successfully.');
    }
}
