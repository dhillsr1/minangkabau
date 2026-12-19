<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function valueFor(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * @return array<string, mixed>
     */
    public static function valuesFor(array $keys): array
    {
        $rows = static::query()->whereIn('key', $keys)->pluck('value', 'key');

        $values = [];
        foreach ($keys as $key) {
            $values[$key] = $rows[$key] ?? null;
        }

        return $values;
    }
}
