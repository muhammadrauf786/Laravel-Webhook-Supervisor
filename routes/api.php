<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookReceiver;

Route::post('/webhooks/receive', [WebhookReceiver::class, 'handle']);
