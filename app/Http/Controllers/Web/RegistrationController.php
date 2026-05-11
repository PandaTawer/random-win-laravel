<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('registration.create');
    }

    public function store(
        StoreRegistrationRequest $request,
        RegistrationService $registrationService,
    ): RedirectResponse {
        $accessLink = $registrationService->register($request->validated());

        return redirect()
            ->route('access-links.show', ['token' => $accessLink->token])
            ->with('status', 'Your unique link has been created.');
    }
}
