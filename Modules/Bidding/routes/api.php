<?php

use Illuminate\Support\Facades\Route;
use Modules\Bidding\Http\Controllers\BiddingController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('biddings', BiddingController::class)->only('index')->names('bidding');
});
