<?php

namespace App\Services;

use App\Contracts\AccessTokenGenerator;
use App\Models\AccessLink;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AccessLinkService
{
    private const TOKEN_GENERATION_ATTEMPTS = 5;

    /**
     * @param  AccessTokenGenerator  $accessTokenGenerator
     */
    public function __construct(
        private readonly AccessTokenGenerator $accessTokenGenerator,
    ) {}

    /**
     * @param  User  $user
     * @return AccessLink
     *
     * @throws UniqueConstraintViolationException
     * @throws RuntimeException
     */
    public function createForUser(User $user): AccessLink
    {
        for ($attempt = 1; $attempt <= self::TOKEN_GENERATION_ATTEMPTS; $attempt++) {
            try {
                return $user->accessLinks()->create([
                    'token' => $this->accessTokenGenerator->generate(),
                    'expires_at' => now()->addDays(7),
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === self::TOKEN_GENERATION_ATTEMPTS) {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('Unable to generate a unique access token.');
    }

    /**
     * @param  AccessLink  $accessLink
     * @return AccessLink
     */
    public function regenerate(AccessLink $accessLink): AccessLink
    {
        return DB::transaction(function () use ($accessLink): AccessLink {
            $accessLink->forceFill(['deactivated_at' => now()])->save();

            return $this->createForUser($accessLink->user);
        });
    }

    /**
     * @param  AccessLink  $accessLink
     * @return void
     */
    public function deactivate(AccessLink $accessLink): void
    {
        $accessLink->forceFill(['deactivated_at' => now()])->save();
    }
}
