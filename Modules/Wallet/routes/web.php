<?php

use Illuminate\Support\Facades\Route;
use Modules\Wallet\Http\Controllers\WalletController;

Route::resource('wallets', WalletController::class)->only('index')->names('wallet');
