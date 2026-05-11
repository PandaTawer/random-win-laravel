<?php

namespace App\Services;

use App\Models\LuckyAttempt;
use App\ValueObjects\LuckyResult;

class LuckyResultCalculator
{
    /**
     * @param  int  $randomNumber
     * @return LuckyResult
     */
    public function calculate(int $randomNumber): LuckyResult
    {
        $isWin = $randomNumber % 2 === 0;

        return new LuckyResult(
            randomNumber: $randomNumber,
            result: $isWin ? LuckyAttempt::RESULT_WIN : LuckyAttempt::RESULT_LOSE,
            winAmount: $isWin ? $this->calculateWinAmount($randomNumber) : 0,
        );
    }

    /**
     * @param  int  $randomNumber
     * @return float
     */
    private function calculateWinAmount(int $randomNumber): float
    {
        return round(match (true) {
            $randomNumber > 900 => $randomNumber * 0.7,
            $randomNumber > 600 => $randomNumber * 0.5,
            $randomNumber > 300 => $randomNumber * 0.3,
            default => $randomNumber * 0.1,
        }, 2);
    }
}
