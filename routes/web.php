<?php

use App\Http\Controllers\TelegrameController;
use Illuminate\Support\Facades\Route;
use Telegram\Bot\Laravel\Facades\Telegram;



Route::resource('/tasks', TelegrameController::class);


Route::get('/get-updates', [TelegrameController::class, 'getUpdates']);