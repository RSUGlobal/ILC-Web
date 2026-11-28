<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GpsSession extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'head_section' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'center_lat' => 'float',
            'center_lng' => 'float',
        ];
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_user_id');
    }

    public function duty(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duty_session_id');
    }

    public function presences(): HasMany
    {
        return $this->hasMany(GpsPresence::class, 'session_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
