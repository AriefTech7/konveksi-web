<?php

namespace App\Models;

use Database\Factories\RequestPesananFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;

class RequestPesanan extends Model
{
    /** @use HasFactory<RequestPesananFactory> */
    use HasFactory;

    public const STATUSES = [
        'baru' => 'Baru',
        'diperiksa' => 'Diperiksa',
        'dihubungi' => 'Dihubungi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        'dikonversi' => 'Dikonversi',
        'siap_dikirim' => 'Siap Dikirim',
        'menunggu_persetujuan' => 'Menunggu Persetujuan Pelanggan',
        'menunggu_dp' => 'Menunggu DP 30%',
    ];

    protected $table = 'request_pesanan';

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'customer_id',
        'katalog_id',
        'bahan_id',
        'jumlah_pesanan',
        'ukuran_detail',
        'deskripsi_kebutuhan',
        'deadline_kebutuhan',
        'file_desain',
        'catatan_admin',
        'status',
        'active_quote_id',
    ];

    protected $attributes = [
        'status' => 'baru',
    ];

    public function reference(): string
    {
        return 'REQ-'.str_pad((string) $this->getKey(), 6, '0', STR_PAD_LEFT);
    }

    protected function casts(): array
    {
        return [
            'deadline_kebutuhan' => 'date',
            'jumlah_pesanan' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(customer::class, 'customer_id', 'customer_id');
    }

    public function katalog(): BelongsTo
    {
        return $this->belongsTo(katalog::class, 'katalog_id', 'katalog_id');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(katalog_bahan::class, 'bahan_id', 'bahan_id');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class, 'request_id', 'request_id');
    }

    public function activeQuote(): BelongsTo
    {
        return $this->belongsTo(OrderQuote::class, 'active_quote_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(OrderQuote::class, 'request_id', 'request_id')->orderByDesc('version');
    }

    protected static function booted(): void
    {
        static::updating(function (self $request): void {
            if (! $request->isDirty('status')) {
                return;
            }
            $order = $request->order()->first();
            if ($request->getOriginal('status') === 'dikonversi' && $request->status !== 'dikonversi') {
                throw ValidationException::withMessages(['status' => 'Permintaan yang sudah dikonversi tidak dapat diubah statusnya.']);
            }
            if ($request->status === 'dikonversi' && (! $order || $order->status === 'draft' || $order->total_harga < 1 || $order->paidAmount() < $order->minimumDeposit())) {
                throw ValidationException::withMessages(['status' => 'Konversi hanya dilakukan otomatis setelah DP terverifikasi mencapai 30%.']);
            }
            if ($request->status === 'menunggu_dp' && $request->activeQuote()->value('status') !== 'approved') {
                throw ValidationException::withMessages(['status' => 'Persetujuan penawaran wajib dicatat terlebih dahulu.']);
            }
            if ($request->status === 'siap_dikirim' && $request->activeQuote()->value('status') !== 'ready') {
                throw ValidationException::withMessages(['status' => 'Buat penawaran yang siap dikirim terlebih dahulu.']);
            }
            if ($request->status === 'menunggu_persetujuan' && $request->activeQuote()->value('status') !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Buat penawaran terlebih dahulu.']);
            }
            if ($request->active_quote_id && in_array($request->status, ['dibatalkan', 'baru', 'diperiksa', 'dihubungi', 'diproses', 'selesai'], true)) {
                throw ValidationException::withMessages(['status' => 'Gunakan aksi penawaran atau pembatalan untuk mengubah alur ini.']);
            }
        });
    }

    public function scopeDueSoon(Builder $query): Builder
    {
        return $query
            ->whereNotIn('status', ['selesai', 'dibatalkan', 'dikonversi'])
            ->whereDate('deadline_kebutuhan', '>=', today())
            ->whereDate('deadline_kebutuhan', '<=', today()->addDays(7));
    }
}
