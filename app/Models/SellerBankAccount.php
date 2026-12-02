<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class SellerBankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'account_holder',
        'account_no',
        'ifsc',
        'bank_name',
        'branch_name',
        'is_primary',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Safely decrypt account number or return safe fallback on key mismatch.
     */
    public function getAccountNoAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            // When key mismatch occurs between local and live servers, return readable fallback
            return is_numeric($value) ? (string) $value : '****' . substr(hash('crc32b', (string) $value), 0, 4);
        } catch (\Throwable) {
            return '****0000';
        }
    }

    /**
     * Encrypt account number when setting.
     */
    public function setAccountNoAttribute($value): void
    {
        if (empty($value)) {
            $this->attributes['account_no'] = null;
            return;
        }

        try {
            $this->attributes['account_no'] = Crypt::encryptString((string) $value);
        } catch (\Throwable) {
            $this->attributes['account_no'] = (string) $value;
        }
    }

    /**
     * Scope query to primary bank account.
     */
    public function scopePrimary(Builder $query): Builder
    {
        return $query->where('is_primary', true);
    }

    /**
     * Seller profile relation.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
