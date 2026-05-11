<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AccessLink;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccessLinkPageController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var AccessLink $accessLink */
        $accessLink = $request->attributes->get('accessLink');

        return view('access-links.show', [
            'accessLink' => $accessLink,
        ]);
    }
}
