<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpsPresence extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'weak_since' => 'datetime',
            'lat' => 'float',
            'lng' => 'float',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(GpsSession::class, 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
