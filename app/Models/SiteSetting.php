<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'label'];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) return $default;

        return match($setting->type) {
            'json'    => json_decode($setting->value, true) ?? $default,
            'boolean' => (bool) $setting->value,
            default   => $setting->value ?? $default,
        };
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, mixed $value, ?string $group = null): void
    {
        $setting = static::firstOrNew(['key' => $key]);

        if (is_array($value)) {
            $setting->value = json_encode($value, JSON_UNESCAPED_UNICODE);
            $setting->type  = 'json';
        } else {
            $setting->value = $value;
        }

        // Set group jika diberikan
        if ($group !== null) {
            $setting->group = $group;
        }

        $setting->save();
    }

    /**
     * Get all settings in a group as key-value array.
     */
    public static function getGroup(string $group): array
    {
        return static::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    /**
     * Kembalikan nilai setting gambar sebagai URL (base64 data URI atau null).
     * Dipakai di blade: SiteSetting::imageUrl('home_hero_bg')
     */
    public static function imageUrl(string $key): ?string
    {
        $val = static::get($key);
        return ($val && str_starts_with($val, 'data:')) ? $val : null;
    }
    public static function saveGroup(string $group, array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
    }
}
