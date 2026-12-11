<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderQuoteDelivery extends Model
{
    protected $fillable = ['phone_number', 'sent_at', 'note'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(OrderQuote::class, 'order_quote_id');
    }
}
