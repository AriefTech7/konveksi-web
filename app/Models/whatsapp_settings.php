<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class whatsapp_settings extends Model
{
    protected $table = 'whatsapp_settings';

    protected $primaryKey = 'whatsapp_id';

    protected $fillable = [
        'phone_number',
        'display_name',
        'default_message',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
