<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = ['setting_key', 'setting_value', 'description'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::query()->where('setting_key', $key)->value('setting_value') ?? $default;
    }

    public static function put(string $key, mixed $value, ?string $description = null): void
    {
        static::query()->updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => (string) $value, 'description' => $description],
        );
    }
}