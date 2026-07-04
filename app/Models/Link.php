<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Link extends Model
{
    protected $fillable = [
        'user_id',
        'original_url',
    ];

    protected static function booted(): void
    {
        // short_code зависит от собственного id записи, поэтому назначается
        // только после того, как запись уже сохранена и id известен
        static::created(function (Link $link): void {
            $shortCode = self::encodeBase62($link->id);
            $link->setAttribute('short_code', $shortCode);
            $link->save();
        });
    }

    public static function encodeBase62(int $number): string
    {
        $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $base = strlen($alphabet);

        if ($number === 0) {
            return $alphabet[0];
        }

        $code = '';

        while ($number > 0) {
            $code = $alphabet[$number % $base] . $code;
            $number = intdiv($number, $base);
        }

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    public function getShortUrlAttribute(): string
    {
        return rtrim(config('app.url'), '/') . '/' . $this->short_code;
    }
}
