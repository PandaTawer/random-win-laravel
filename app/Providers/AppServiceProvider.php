<?php

namespace App\Providers;

use App\Contracts\AccessTokenGenerator;
use App\Contracts\RandomNumberGenerator;
use App\Services\SecureAccessTokenGenerator;
use App\Services\SecureRandomNumberGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(AccessTokenGenerator::class, SecureAccessTokenGenerator::class);
        $this->app->bind(RandomNumberGenerator::class, SecureRandomNumberGenerator::class);
    }

    /**
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
