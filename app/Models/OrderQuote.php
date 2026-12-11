<?php

namespace App\Models;

use Database\Factories\OrderQuoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class OrderQuote extends Model
{
    /** @use HasFactory<OrderQuoteFactory> */
    use HasFactory;

    protected $fillable = [
        'request_id', 'version', 'status', 'snapshot', 'total_harga', 'expires_at',
        'created_by', 'approved_by', 'approved_at', 'approval_reference', 'revision_reason',
    ];

    protected function casts(): array
    {
        return ['snapshot' => 'array', 'total_harga' => 'integer', 'expires_at' => 'datetime', 'approved_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(function (self $quote): void {
            if ($quote->isDirty(['request_id', 'version', 'snapshot', 'total_harga', 'created_by', 'revision_reason'])
                || ($quote->getOriginal('expires_at') !== null && $quote->isDirty('expires_at'))
                || ($quote->getOriginal('approved_at') !== null && $quote->isDirty(['approved_at', 'approved_by', 'approval_reference']))) {
                throw ValidationException::withMessages(['quote' => 'Penawaran tidak boleh ditimpa. Buat versi revisi baru.']);
            }
        });
    }

    public function requestPesanan(): BelongsTo
    {
        return $this->belongsTo(RequestPesanan::class, 'request_id', 'request_id');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(OrderQuoteDelivery::class, 'order_quote_id')->orderBy('id');
    }

    public function statusLabel(): string
    {
        if ($this->status === 'pending' && $this->expires_at?->lte(now())) {
            return 'Kedaluwarsa';
        }

        return match ($this->status) {
            'ready' => 'Siap dikirim',
            'pending' => 'Menunggu persetujuan',
            'approved' => 'Pelanggan menyetujui',
            'superseded' => 'Diganti revisi',
            'cancelled' => 'Dibatalkan',
            default => 'Status belum dikenali',
        };
    }
}
