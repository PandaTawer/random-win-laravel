<?php

namespace App\Services;

use App\Models\AccessLink;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    /**
     * @param  AccessLinkService  $accessLinkService
     */
    public function __construct(
        private readonly AccessLinkService $accessLinkService,
    ) {}

    /**
     * @param  array{username: string, phone_number: string}  $data
     * @return AccessLink
     */
    public function register(array $data): AccessLink
    {
        return DB::transaction(function () use ($data): AccessLink {
            $user = User::query()->create($data);

            return $this->accessLinkService->createForUser($user);
        });
    }
}
