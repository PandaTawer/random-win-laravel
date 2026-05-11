<?php

namespace App\Services;

use App\Contracts\RandomNumberGenerator;
use App\Models\AccessLink;
use App\Models\LuckyAttempt;

class LuckyGameService
{
    /**
     * @param  RandomNumberGenerator  $randomNumberGenerator
     * @param  LuckyResultCalculator  $luckyResultCalculator
     */
    public function __construct(
        private readonly RandomNumberGenerator $randomNumberGenerator,
        private readonly LuckyResultCalculator $luckyResultCalculator,
    ) {}

    /**
     * @param  AccessLink  $accessLink
     * @return LuckyAttempt
     */
    public function play(AccessLink $accessLink): LuckyAttempt
    {
        $result = $this->luckyResultCalculator->calculate(
            $this->randomNumberGenerator->generate(1, 1000)
        );

        return $accessLink->luckyAttempts()->create([
            'random_number' => $result->randomNumber,
            'result' => $result->result,
            'win_amount' => $result->winAmount,
        ]);
    }
}
