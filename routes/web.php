<?php

use App\Http\Controllers\Web\AccessLinkPageController;
use App\Http\Controllers\Web\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/register', [RegistrationController::class, 'store'])->name('registration.store');

Route::get('/a/{token}', AccessLinkPageController::class)
    ->middleware('access-link.usable')
    ->name('access-links.show');
