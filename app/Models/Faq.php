<?php

namespace App\Models;

use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['pertanyaan', 'jawaban', 'sort_order', 'is_published'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory, SoftDeletes;

    protected $attributes = [
        'sort_order' => 0,
        'is_published' => false,
    ];

    protected static function booted(): void
    {
        static::creating(function (self $faq): void {
            $faq->created_by = auth()->id();
            $faq->updated_by = auth()->id();
        });

        static::saving(function (self $faq): void {
            if ($faq->exists) {
                $faq->updated_by = auth()->id();
            }

            if ($faq->isDirty('is_published') && $faq->is_published) {
                $faq->published_at = now();
            }
        });

        static::deleting(function (self $faq): void {
            $faq->forceFill(['updated_by' => auth()->id()])->saveQuietly();
        });

    }

    public function setJawabanAttribute(string $value): void
    {
        $this->attributes['jawaban'] = (string) str($value)->sanitizeHtml();
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNull('deleted_at');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
