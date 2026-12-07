<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'produksi' => 'Produksi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $primaryKey = 'order_id';

    protected $fillable = [
        'request_id',
        'nomor_order',
        'status',
        'total_harga',
        'deadline_produksi',
        'katalog_id',
        'bahan_id',
        'jumlah_pesanan',
        'ukuran_detail',
        'deskripsi_kebutuhan',
        'file_desain',
        'created_by',
        'requires_custom_process',
    ];

    protected function casts(): array
    {
        return [
            'deadline_produksi' => 'date',
            'total_harga' => 'integer',
            'jumlah_pesanan' => 'integer',
            'requires_custom_process' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->tracking_key ??= (string) Str::uuid();
        });
    }

    public function requestPesanan(): BelongsTo
    {
        return $this->belongsTo(RequestPesanan::class, 'request_id', 'request_id');
    }

    public function katalog(): BelongsTo
    {
        return $this->belongsTo(katalog::class, 'katalog_id', 'katalog_id');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(katalog_bahan::class, 'bahan_id', 'bahan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'order_id', 'order_id');
    }

    public function scopeDueSoon(Builder $query): Builder
    {
        return $query
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->whereDate('deadline_produksi', '>=', today())
            ->whereDate('deadline_produksi', '<=', today()->addDays(7));
    }

    public function trackingUrl(): string
    {
        return url(URL::signedRoute('orders.track', [
            'order' => $this->getKey(),
            'key' => $this->tracking_key,
        ], absolute: false));
    }
}
