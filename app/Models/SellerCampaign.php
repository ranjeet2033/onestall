<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SellerCampaign extends Model
{
    use HasFactory;

    protected $table = 'seller_campaigns';

    protected $fillable = [
        'seller_id',
        'name',
        'bidding_type',
        'cpc_bid',
        'daily_budget',
        'total_budget',
        'start_date',
        'end_date',
        'status',
        'views_count',
        'clicks_count',
        'orders_count',
        'spend',
        'revenue',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'daily_budget' => 'decimal:2',
        'total_budget' => 'decimal:2',
        'cpc_bid' => 'decimal:2',
        'spend' => 'decimal:2',
        'revenue' => 'decimal:2',
        'views_count' => 'integer',
        'clicks_count' => 'integer',
        'orders_count' => 'integer',
    ];

    protected $appends = [
        'roas',
        'ctr',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'seller_campaign_products');
    }

    public function getRoasAttribute(): float
    {
        if ((float) $this->spend > 0) {
            return round((float) $this->revenue / (float) $this->spend, 1);
        }

        return 0.0;
    }

    public function getCtrAttribute(): float
    {
        if ($this->views_count > 0) {
            return round(($this->clicks_count / $this->views_count) * 100, 2);
        }

        return 0.0;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopePaused(Builder $query): Builder
    {
        return $query->where('status', 'paused');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }
}
