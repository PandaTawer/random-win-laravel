<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LuckyAttempt extends Model
{
    public const RESULT_WIN = 'Win';

    public const RESULT_LOSE = 'Lose';

    /**
     * @var string[]
     */
    protected $fillable = [
        'access_link_id',
        'random_number',
        'result',
        'win_amount',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'win_amount' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<AccessLink, $this>
     */
    public function accessLink(): BelongsTo
    {
        return $this->belongsTo(AccessLink::class);
    }
}
