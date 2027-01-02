<?php

use Illuminate\Support\Facades\Route;
use Modules\Moderation\Http\Controllers\ModerationController;

Route::resource('moderations', ModerationController::class)->only('index')->names('moderation');
