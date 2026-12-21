<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\SellingChannel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'seller_id',
        'brand_id',
        'category_id',
        'title',
        'slug',
        'short_desc',
        'description',
        'status',
        'rejection_reason',
        'product_type',
        'hsn_code',
        'tax_percent',
        'return_window_days',
        'is_returnable',
        'is_cod_allowed',
        'is_quick_capable',
        'selling_channel',
        'meta_title',
        'meta_description',
        'keywords',
        'og_image',
        'canonical_url',
        'noindex',
    ];

    protected $casts = [
        'status' => ProductStatus::class,
        'product_type' => ProductType::class,
        'tax_percent' => 'decimal:2',
        'return_window_days' => 'integer',
        'is_returnable' => 'boolean',
        'is_cod_allowed' => 'boolean',
        'is_quick_capable' => 'boolean',
        'selling_channel' => SellingChannel::class,
        'noindex' => 'boolean',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function sellerCampaigns(): BelongsToMany
    {
        return $this->belongsToMany(SellerCampaign::class, 'seller_campaign_products');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Alias for category to support both singular and plural eager loads.
     */
    public function categories(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function defaultVariant(): HasOne
    {
        return $this->hasOne(ProductVariant::class)->where('is_default', true);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class)->orderBy('sort_order');
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class)->where('is_approved', true);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        return $this->primaryImageUrl();
    }

    public function primaryImageUrl(): string
    {
        $item = $this->relationLoaded('media') ? $this->media->first() : $this->media()->orderBy('sort_order')->first();
        if (!$item && $this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            $item = $this->variants->flatMap->media->first();
        }
        if ($item && $item->path) {
            $url = image_url($item->path);
            if ($url) {
                $cleanPath = ltrim($item->path, '/');
                $relativePath = str_starts_with($cleanPath, 'storage/') ? substr($cleanPath, 8) : $cleanPath;
                $targetFile = public_path('storage/' . $relativePath);
                $version = file_exists($targetFile) ? filemtime($targetFile) : 'v2';
                $sep = str_contains($url, '?') ? '&' : '?';
                return $url . $sep . 'v=' . $version;
            }
        }

        return "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 300' width='300' height='300'><rect width='300' height='300' rx='20' fill='%23f8fafc'/><circle cx='150' cy='150' r='70' fill='%232563eb' fill-opacity='0.08'/><rect x='115' y='105' width='70' height='90' rx='10' fill='%23ffffff' stroke='%232563eb' stroke-width='3.5'/><circle cx='150' cy='150' r='14' fill='%2338bdf8'/><rect x='135' y='115' width='30' height='4' rx='2' fill='%2394a3b8'/></svg>";
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->relationLoaded('defaultVariant') && $this->defaultVariant) {
            return (float) $this->defaultVariant->selling_price;
        }

        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return (float) ($this->variants->firstWhere('is_default', true)?->selling_price ?? $this->variants->min('selling_price') ?? 0);
        }

        return (float) ($this->defaultVariant?->selling_price ?? 0);
    }

    public function getEffectiveMrpAttribute(): float
    {
        if ($this->relationLoaded('defaultVariant') && $this->defaultVariant) {
            return (float) $this->defaultVariant->mrp;
        }

        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return (float) ($this->variants->firstWhere('is_default', true)?->mrp ?? $this->variants->max('mrp') ?? 0);
        }

        return (float) ($this->defaultVariant?->mrp ?? 0);
    }

    public function getDiscountPercentAttribute(): int
    {
        $mrp = $this->effective_mrp;
        $price = $this->effective_price;
        if ($mrp > 0 && $price < $mrp) {
            return (int) round((($mrp - $price) / $mrp) * 100);
        }
        return 0;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('products.status', ProductStatus::ACTIVE);
    }

    /**
     * Return normalized array of search/SEO keywords for this product.
     *
     * @return array<int, string>
     */
    public function keywordsList(): array
    {
        if (empty($this->keywords)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map('trim', explode(',', (string) $this->keywords)),
            fn (string $kw) => $kw !== ''
        )));
    }

    public function effectiveSellingChannel(): SellingChannel
    {
        if ($this->selling_channel instanceof SellingChannel) {
            return $this->selling_channel;
        }

        return SellingChannel::fromQuickFlag((bool) $this->is_quick_capable);
    }

    public function allowsEcommerce(): bool
    {
        return $this->effectiveSellingChannel()->allowsEcommerce();
    }

    public function allowsQuickCommerce(): bool
    {
        return (bool) $this->is_quick_capable && $this->effectiveSellingChannel()->allowsQuickCommerce();
    }

    public function scopeQuickCapable(Builder $query): Builder
    {
        return $query->where('is_quick_capable', true)
            ->whereIn('selling_channel', [SellingChannel::QUICK_COMMERCE->value, SellingChannel::BOTH->value]);
    }

    public function scopeEcommerceEligible(Builder $query): Builder
    {
        return $query->whereIn('selling_channel', [SellingChannel::ECOMMERCE->value, SellingChannel::BOTH->value]);
    }
}
