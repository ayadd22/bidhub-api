<?php

use Illuminate\Support\Facades\Route;
use Modules\WinnerOffer\Http\Controllers\WinnerOfferController;

Route::resource('winneroffers', WinnerOfferController::class)->only('index')->names('winneroffer');
