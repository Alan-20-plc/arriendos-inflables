<?php

use App\Http\Controllers\WebhookPagoController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/mercadopago', [WebhookPagoController::class, 'mercadopago'])
    ->name('api.webhooks.mercadopago');
