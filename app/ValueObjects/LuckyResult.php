<?php

namespace App\ValueObjects;

use App\Models\LuckyAttempt;

final readonly class LuckyResult
{
    /**
     * @param  int  $randomNumber
     * @param  string  $result
     * @param  float  $winAmount
     */
    public function __construct(
        public int $randomNumber,
        public string $result,
        public float $winAmount,
    ) {}

    /**
     * @return bool
     */
    public function won(): bool
    {
        return $this->result === LuckyAttempt::RESULT_WIN;
    }
}
