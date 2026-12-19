<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'decimal' => number_format((float) $setting->value, 2, '.', ''),
            default => $setting->value,
        };
    }

    public static function setValue(string $key, mixed $value, ?string $type = null, ?string $description = null): self
    {
        $existing = static::query()->where('key', $key)->first();
        $resolvedType = $type ?? $existing?->type ?? 'string';

        $storedValue = match ($resolvedType) {
            'boolean' => $value ? '1' : '0',
            default => (string) $value,
        };

        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'type' => $resolvedType,
                'description' => $description ?? $existing?->description,
            ]
        );
    }
}
