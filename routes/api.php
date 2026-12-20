<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::match(['GET', 'POST'], '/webhook/whatsapp', [WebhookController::class, 'handle'])
    ->name('webhook.whatsapp');
