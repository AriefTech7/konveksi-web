<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransaksiKeuangan extends Model
{
    use SoftDeletes;

    public ?array $auditBefore = null;

    public ?int $auditActorId = null;

    protected $table = 'transaksi_keuangan';

    protected $fillable = [
        'jenis',
        'kategori_keuangan_id',
        'nominal',
        'tanggal_transaksi',
        'order_id',
        'metode_pembayaran',
        'referensi',
        'deskripsi',
        'created_by',
        'payment_key',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'nominal' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKeuangan::class, 'kategori_keuangan_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(TransaksiKeuanganAudit::class, 'transaksi_keuangan_id');
    }

    /**
     * @return array<string, mixed>
     */
    public function auditSnapshot(bool $original = false): array
    {
        $attributes = $original ? $this->getRawOriginal() : $this->getAttributes();

        return array_intersect_key($attributes, array_flip([
            'id',
            'jenis',
            'kategori_keuangan_id',
            'nominal',
            'tanggal_transaksi',
            'order_id',
            'metode_pembayaran',
            'referensi',
            'deskripsi',
            'created_by',
            'deleted_at',
            'verified_by',
            'verified_at',
            'payment_key',
        ]));
    }
}
