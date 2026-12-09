<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['code', 'percent', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public static function findActive(?string $code): ?self
    {
        $code = strtoupper(trim((string) $code));

        return $code === '' ? null : static::where('code', $code)->where('is_active', true)->first();
    }
}
