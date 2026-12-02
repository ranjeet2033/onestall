<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandAuthorization extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const DOC_TRADEMARK = 'trademark_certificate';
    public const DOC_AUTHORIZATION = 'brand_authorization_letter';
    public const DOC_INVOICE = 'distributor_tax_invoice';
    public const DOC_PACKAGING = 'packaging_label';
    public const DOC_OTHER = 'other';

    protected $fillable = [
        'seller_id',
        'brand_id',
        'brand_name',
        'document_type',
        'document_path',
        'trademark_number',
        'website_url',
        'seller_notes',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function getDocumentUrlAttribute(): ?string
    {
        return $this->document_path ? asset('storage/' . ltrim($this->document_path, '/')) : null;
    }

    public function getDocumentTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            self::DOC_TRADEMARK => 'Trademark Certificate (TM/®)',
            self::DOC_AUTHORIZATION => 'Brand Authorization Letter (NOC)',
            self::DOC_INVOICE => 'Distributor Tax Invoice',
            self::DOC_PACKAGING => 'MRP / Packaging Label',
            default => 'Other Proof Document',
        };
    }
}
