<?php

use Illuminate\Support\Facades\Route;
use Modules\Ratings\Http\Controllers\RatingsController;

Route::resource('ratings', RatingsController::class)->only('index')->names('ratings');
