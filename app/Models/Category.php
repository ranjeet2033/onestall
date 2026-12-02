<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'image',
        'commission_percent',
        'is_quick_eligible',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
        'og_image',
        'canonical_url',
    ];

    protected $casts = [
        'commission_percent' => 'decimal:2',
        'is_quick_eligible' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->image)) {
            $clean = ltrim($this->image, '/');
            if (file_exists(public_path('storage/' . $clean))) {
                return asset('storage/' . $clean);
            }
            $resolved = image_url($this->image);
            if ($resolved) {
                return $resolved;
            }
        }
        return asset('storage/categories/refrigerators-freezers.svg');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeQuickEligible(Builder $query): Builder
    {
        return $query->where('is_quick_eligible', true);
    }
}
