<?php

namespace App\Models;

use Database\Factories\RequestPesananFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
    ];

    protected $table = 'request_pesanan';

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'customer_id',
        'katalog_id',
        'bahan_id',
        'jumlah_pesanan',
        'ukuran_detail',
        'teknik_custom',
        'deskripsi_kebutuhan',
        'deadline_kebutuhan',
        'file_desain',
        'catatan_admin',
        'status',
    ];

    protected $attributes = [
        'status' => 'baru',
    ];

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

    public function scopeDueSoon(Builder $query): Builder
    {
        return $query
            ->whereNotIn('status', ['selesai', 'dibatalkan', 'dikonversi'])
            ->whereDate('deadline_kebutuhan', '>=', today())
            ->whereDate('deadline_kebutuhan', '<=', today()->addDays(7));
    }
}
