<?php

use Illuminate\Support\Facades\Route;
use Modules\Watchlist\Http\Controllers\WatchlistController;

Route::resource('watchlists', WatchlistController::class)->only('index')->names('watchlist');
