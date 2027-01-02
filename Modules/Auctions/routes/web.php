<?php

use Illuminate\Support\Facades\Route;
use Modules\Auctions\Http\Controllers\AuctionsController;

Route::resource('auctions', AuctionsController::class)->only('index')->names('auctions');
