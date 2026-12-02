<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WoocommerceConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_connection_id',
        'store_id',
        'store_url',
        'consumer_key',
        'consumer_secret',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function getConsumerSecretAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return \Illuminate\Support\Facades\Crypt::decryptString($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException) {
            return (string) $value;
        } catch (\Throwable) {
            return null;
        }
    }

    public function setConsumerSecretAttribute($value): void
    {
        if (empty($value)) {
            $this->attributes['consumer_secret'] = null;
            return;
        }

        try {
            $this->attributes['consumer_secret'] = \Illuminate\Support\Facades\Crypt::encryptString((string) $value);
        } catch (\Throwable) {
            $this->attributes['consumer_secret'] = (string) $value;
        }
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function storeConnection(): BelongsTo
    {
        return $this->belongsTo(StoreConnection::class, 'store_connection_id');
    }
}
