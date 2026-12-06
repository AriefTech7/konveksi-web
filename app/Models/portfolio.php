<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class portfolio extends Model
{
    protected $table = 'portofolio';

    protected $primaryKey = 'portofolio_id';

    protected $fillable = [
        'kategori_id',
        'nama_portofolio',
        'deskripsi_portofolio',
        'gambar_portofolio',
        'created_at',
        'updated_at',
    ];
    public function kategori(): BelongsTo
    {
        // Parameter: (ModelTujuan, foreign_key_di_katalog, primary_key_di_kategori_produk)
        return $this->belongsTo(kategori_produk::class, 'kategori_id', 'kategori_id');
    }
    /**
     * Scope Filter berdasarkan kategori_id
     */
    public function scopeFilter(Builder $query, $request, array $filterableColumns): Builder
    {
        foreach ($filterableColumns as $column) {
            if ($request->filled($column)) {
                $query->where($column, $request->input($column));
            }
        }
        return $query;
    }

    /**
     * Scope Search berdasarkan nama, deskripsi, maupun nama kategori relasi
     */
    public function scopeSearch(Builder $query, $request, array $searchableColumns): Builder
    {
        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'LIKE', '%' . $keyword . '%');
                }
                // Ikut mencari berdasarkan nama_kategori pada tabel relasi kategori_produk
                $q->orWhereHas('kategori', function ($rel) use ($keyword) {
                    $rel->where('nama_kategori', 'LIKE', '%' . $keyword . '%');
                });
            });
        }
        return $query;
    }
}
