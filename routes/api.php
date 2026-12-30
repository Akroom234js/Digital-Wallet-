<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/{bank}/{client}', WebhookController::class)
    ->name('webhooks.ingest');
