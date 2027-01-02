<?php

use Illuminate\Support\Facades\Route;
use Modules\WinnerOffer\Http\Controllers\WinnerOfferController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('winneroffers', WinnerOfferController::class)->only('index')->names('winneroffer');
});
