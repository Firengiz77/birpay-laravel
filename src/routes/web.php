<?php

use Illuminate\Support\Facades\Route;
use Firengiz77\Birpay\Http\Controllers\PaymentController;

Route::prefix('payment')
    ->name('payment.')
    ->group(function () {
        // Birpay webhook callback — CSRF-dən muafdır
        Route::any('/callback', [PaymentController::class, 'callback'])
            ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
            ->name('callback');

        // Ödəniş detallarını əldə et
        Route::get('/{sessionId}', [PaymentController::class, 'show'])
            ->name('show');

        // Ödənişi geri qaytar
        Route::post('/{sessionId}/refund', [PaymentController::class, 'refund'])
            ->name('refund');
    });
