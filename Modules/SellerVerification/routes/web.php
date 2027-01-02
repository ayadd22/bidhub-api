<?php

use Illuminate\Support\Facades\Route;
use Modules\SellerVerification\Http\Controllers\SellerVerificationController;

Route::resource('sellerverifications', SellerVerificationController::class)->only('index')->names('sellerverification');
