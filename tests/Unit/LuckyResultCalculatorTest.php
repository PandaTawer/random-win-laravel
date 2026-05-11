<?php

namespace Tests\Unit;

use App\Models\LuckyAttempt;
use App\Services\LuckyResultCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LuckyResultCalculatorTest extends TestCase
{
    /**
     * Verify odd generated numbers always lose and produce no payout.
     */
    public function test_odd_numbers_lose_without_payout(): void
    {
        $result = $this->calculator()->calculate(999);

        $this->assertSame(999, $result->randomNumber);
        $this->assertSame(LuckyAttempt::RESULT_LOSE, $result->result);
        $this->assertSame(0.0, $result->winAmount);
    }

    /**
     * Provide representative winning numbers for every payout tier.
     *
     * @return array<int, array{int, float}>
     */
    public static function winningPayoutProvider(): array
    {
        return [
            [1000, 700.0],
            [800, 400.0],
            [400, 120.0],
            [200, 20.0],
            [902, 631.4],
        ];
    }

    /**
     * Verify even generated numbers win with the configured tiered payout.
     */
    #[DataProvider('winningPayoutProvider')]
    public function test_even_numbers_win_with_tiered_payouts(int $number, float $expectedAmount): void
    {
        $result = $this->calculator()->calculate($number);

        $this->assertSame(LuckyAttempt::RESULT_WIN, $result->result);
        $this->assertSame($expectedAmount, $result->winAmount);
    }

    /**
     * Create the calculator under test.
     */
    private function calculator(): LuckyResultCalculator
    {
        return new LuckyResultCalculator;
    }
}
