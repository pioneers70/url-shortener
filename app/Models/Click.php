<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Click extends Model
{
    // переход по ссылке неизменяем после фиксации, updated_at не нужен
    public const UPDATED_AT = null;

    protected $fillable = [
        'link_id',
        'ip_address',
    ];

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }
}
