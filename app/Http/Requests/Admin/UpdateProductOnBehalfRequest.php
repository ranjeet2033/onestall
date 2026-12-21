<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\SellingChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductOnBehalfRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('products.edit') || $this->user()->can('products.approve');
    }

    protected function prepareForValidation(): void
    {
        $rawChannel = $this->input('selling_channel');
        $parsedChannel = is_string($rawChannel) ? SellingChannel::tryFrom($rawChannel) : null;

        if ($parsedChannel) {
            $isQuickCapable = $parsedChannel->allowsQuickCommerce();
            $channelValue = $parsedChannel->value;
        } else {
            $isQuickCapable = filter_var($this->input('is_quick_capable', false), FILTER_VALIDATE_BOOLEAN);
            $channelValue = SellingChannel::fromQuickFlag($isQuickCapable)->value;
        }

        $isReturnable = filter_var($this->input('is_returnable', false), FILTER_VALIDATE_BOOLEAN);
        $returnWindow = $isReturnable ? (int) $this->input('return_window_days', (int) setting('return_window_days', 2)) : 0;
        if ($isReturnable && $returnWindow <= 0) {
            $returnWindow = (int) setting('return_window_days', 2);
        }

        $rawKeywords = trim((string) $this->input('keywords', ''));
        $cleanKeywords = $rawKeywords !== ''
            ? implode(', ', array_values(array_unique(array_filter(array_map('trim', explode(',', $rawKeywords)), fn ($k) => $k !== ''))))
            : null;

        $this->merge([
            'is_quick_capable' => $isQuickCapable,
            'selling_channel' => $channelValue,
            'is_returnable' => $isReturnable,
            'return_window_days' => $returnWindow,
            'is_cod_allowed' => filter_var($this->input('is_cod_allowed', false), FILTER_VALIDATE_BOOLEAN),
            'noindex' => filter_var($this->input('noindex', false), FILTER_VALIDATE_BOOLEAN),
            'keywords' => $cleanKeywords,
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'short_desc' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'hsn_code' => ['nullable', 'string', 'max:20'],
            'tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'is_quick_capable' => ['nullable', 'boolean'],
            'selling_channel' => ['nullable', Rule::enum(SellingChannel::class)],
            'is_cod_allowed' => ['nullable', 'boolean'],
            'is_returnable' => ['nullable', 'boolean'],
            'return_window_days' => ['nullable', 'integer', 'min:0', 'max:90'],
            'mrp' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'noindex' => ['nullable', 'boolean'],
        ];
    }
}
