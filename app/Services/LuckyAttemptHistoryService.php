<?php

namespace App\Services;

use App\Models\AccessLink;
use App\Models\LuckyAttempt;
use Illuminate\Database\Eloquent\Collection;

class LuckyAttemptHistoryService
{
    /**
     * @param  AccessLink  $accessLink
     * @param  int  $limit
     * @return Collection<int, LuckyAttempt>
     */
    public function latestForLink(AccessLink $accessLink, int $limit = 3): Collection
    {
        return $accessLink->luckyAttempts()
            ->latest()
            ->limit($limit)
            ->get();
    }
}
