<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessLink;
use App\Models\LuckyAttempt;
use App\Services\LuckyAttemptHistoryService;
use App\Services\LuckyGameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LuckyAttemptController extends Controller
{
    public function store(Request $request, LuckyGameService $luckyGameService): JsonResponse
    {
        /** @var AccessLink $accessLink */
        $accessLink = $request->attributes->get('accessLink');
        $attempt = $luckyGameService->play($accessLink);

        return response()->json([
            'data' => $this->formatAttempt($attempt),
        ], 201);
    }

    public function index(Request $request, LuckyAttemptHistoryService $luckyAttemptHistoryService): JsonResponse
    {
        /** @var AccessLink $accessLink */
        $accessLink = $request->attributes->get('accessLink');

        return response()->json([
            'data' => $luckyAttemptHistoryService
                ->latestForLink($accessLink)
                ->map(fn (LuckyAttempt $attempt): array => $this->formatAttempt($attempt))
                ->values(),
        ]);
    }

    /**
     * @return array{id: int, random_number: int, result: string, win_amount: float, created_at: string}
     */
    private function formatAttempt(LuckyAttempt $attempt): array
    {
        return [
            'id' => $attempt->id,
            'random_number' => $attempt->random_number,
            'result' => $attempt->result,
            'win_amount' => (float) $attempt->win_amount,
            'created_at' => $attempt->created_at->toISOString(),
        ];
    }
}
