<?php

namespace App\Http\Middleware;

use App\Services\AccessLinkResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccessLinkIsUsable
{
    public function __construct(
        private readonly AccessLinkResolver $accessLinkResolver,
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $request->route('token');
        $accessLink = $this->accessLinkResolver->findByToken($token);

        if ($accessLink === null) {
            abort(404);
        }

        if (! $accessLink->isUsable()) {
            abort(410, 'This link is no longer active.');
        }

        $request->attributes->set('accessLink', $accessLink);

        return $next($request);
    }
}
