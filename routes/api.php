<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\OrderController;


Route::get('/health', [HealthController::class, 'check']);
Route::post('/orders', [OrderController::class, 'store']);
