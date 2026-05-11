<?php

use App\Http\Controllers\Api\AccessLinkController;
use App\Http\Controllers\Api\LuckyAttemptController;
use Illuminate\Support\Facades\Route;

Route::prefix('links/{token}')
    ->middleware('access-link.usable')
    ->group(function (): void {
        Route::post('/regenerate', [AccessLinkController::class, 'regenerate'])->name('api.links.regenerate');
        Route::post('/deactivate', [AccessLinkController::class, 'deactivate'])->name('api.links.deactivate');
        Route::post('/lucky', [LuckyAttemptController::class, 'store'])->name('api.links.lucky');
        Route::get('/history', [LuckyAttemptController::class, 'index'])->name('api.links.history');
    });
