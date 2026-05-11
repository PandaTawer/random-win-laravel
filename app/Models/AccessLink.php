<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccessLink extends Model
{
    /**
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'token',
        'expires_at',
        'deactivated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    /**
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * @return bool
     */
    public function isDeactivated(): bool
    {
        return $this->deactivated_at !== null;
    }

    /**
     * @return bool
     */
    public function isUsable(): bool
    {
        return ! $this->isExpired() && ! $this->isDeactivated();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<LuckyAttempt, $this>
     */
    public function luckyAttempts(): HasMany
    {
        return $this->hasMany(LuckyAttempt::class);
    }
}
