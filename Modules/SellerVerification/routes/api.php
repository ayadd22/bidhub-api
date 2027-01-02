<?php

use Illuminate\Support\Facades\Route;
use Modules\SellerVerification\Http\Controllers\SellerVerificationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('sellerverifications', SellerVerificationController::class)->only('index')->names('sellerverification');
});
