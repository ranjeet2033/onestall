<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class CustomerRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('referral_code')) {
            $cleanCode = strtoupper(trim((string) $this->input('referral_code')));
            $this->merge(['referral_code' => $cleanCode !== '' ? $cleanCode : null]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'referral_code' => ['nullable', 'string', 'max:20', 'exists:users,referral_code'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'referral_code.exists' => 'This referral code was not found. Leave it blank or enter a valid friend\'s code.',
        ];
    }
}
