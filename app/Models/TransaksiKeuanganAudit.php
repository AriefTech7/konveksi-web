<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKeuanganAudit extends Model
{
    protected $table = 'transaksi_keuangan_audits';

    public $timestamps = false;

    protected $fillable = [
        'transaksi_keuangan_id',
        'actor_id',
        'aksi',
        'sebelum',
        'sesudah',
        'terjadi_pada',
    ];

    protected function casts(): array
    {
        return [
            'sebelum' => 'array',
            'sesudah' => 'array',
            'terjadi_pada' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'transaksi_keuangan_id')->withTrashed();
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
