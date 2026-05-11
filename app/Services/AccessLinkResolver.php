<?php

namespace App\Services;

use App\Models\AccessLink;

class AccessLinkResolver
{
    /**
     * @param  string  $token
     * @return AccessLink|null
     */
    public function findByToken(string $token): ?AccessLink
    {
        return AccessLink::query()
            ->with('user')
            ->where('token', $token)
            ->first();
    }
}
