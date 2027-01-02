<?php

use Illuminate\Support\Facades\Route;
use Modules\Watchlist\Http\Controllers\WatchlistController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('watchlists', WatchlistController::class)->only('index')->names('watchlist');
});
