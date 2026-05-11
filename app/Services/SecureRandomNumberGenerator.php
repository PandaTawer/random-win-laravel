<?php

namespace App\Services;

use App\Contracts\RandomNumberGenerator;
use Random\RandomException;

class SecureRandomNumberGenerator implements RandomNumberGenerator
{
    /**
     * @param  int  $min
     * @param  int  $max
     * @return int
     *
     * @throws RandomException
     */
    public function generate(int $min, int $max): int
    {
        return random_int($min, $max);
    }
}
