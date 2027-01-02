<?php

use Illuminate\Support\Facades\Route;
use Modules\Bidding\Http\Controllers\BiddingController;

Route::resource('biddings', BiddingController::class)->only('index')->names('bidding');
