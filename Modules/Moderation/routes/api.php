<?php

use Illuminate\Support\Facades\Route;
use Modules\Moderation\Http\Controllers\ModerationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('moderations', ModerationController::class)->only('index')->names('moderation');
});
