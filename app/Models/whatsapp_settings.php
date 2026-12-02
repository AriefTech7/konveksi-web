<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class whatsapp_settings extends Model
{
    public const SETTING_KEY = 'primary';

    protected $table = 'whatsapp_settings';

    protected $primaryKey = 'whatsapp_id';

    protected $fillable = [
        'setting_key',
        'phone_number',
        'display_name',
        'default_message',
        'is_active',
    ];

    public static function current(): ?self
    {
        return static::query()
            ->where('setting_key', self::SETTING_KEY)
            ->first();
    }

    /**
     * @param  array{
     *     phone_number: string,
     *     display_name: string,
     *     default_message: ?string,
     *     is_active: bool
     * }  $attributes
     */
    public static function updateCurrent(array $attributes): self
    {
        return static::query()->updateOrCreate(
            ['setting_key' => self::SETTING_KEY],
            $attributes,
        );
    }

    public static function normalizePhoneNumber(string $phoneNumber): string
    {
        $phoneNumber = (string) preg_replace('/\D+/', '', $phoneNumber);

        if (str_starts_with($phoneNumber, '0')) {
            return '62'.substr($phoneNumber, 1);
        }

        if (str_starts_with($phoneNumber, '8')) {
            return '62'.$phoneNumber;
        }

        return $phoneNumber;
    }

    public static function isValidPhoneNumber(string $phoneNumber): bool
    {
        return preg_match('/^62[1-9][0-9]{7,12}$/', $phoneNumber) === 1;
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
