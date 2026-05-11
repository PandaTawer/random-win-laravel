<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessLink;
use App\Services\AccessLinkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccessLinkController extends Controller
{
    public function regenerate(Request $request, AccessLinkService $accessLinkService): JsonResponse
    {
        /** @var AccessLink $accessLink */
        $accessLink = $request->attributes->get('accessLink');
        $newAccessLink = $accessLinkService->regenerate($accessLink);

        return response()->json([
            'data' => [
                'token' => $newAccessLink->token,
                'url' => route('access-links.show', ['token' => $newAccessLink->token]),
                'expires_at' => $newAccessLink->expires_at->toISOString(),
            ],
        ]);
    }

    public function deactivate(Request $request, AccessLinkService $accessLinkService): JsonResponse
    {
        /** @var AccessLink $accessLink */
        $accessLink = $request->attributes->get('accessLink');
        $accessLinkService->deactivate($accessLink);

        return response()->json([
            'message' => 'The link has been deactivated.',
        ]);
    }
}
