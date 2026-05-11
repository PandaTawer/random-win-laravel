<?php

namespace App\Services;

use App\Contracts\AccessTokenGenerator;
use Illuminate\Support\Str;

class SecureAccessTokenGenerator implements AccessTokenGenerator
{
    /**
     * @return string
     */
    public function generate(): string
    {
        return Str::random(48);
    }
}
