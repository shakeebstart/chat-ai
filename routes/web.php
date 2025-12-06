<?php

use App\Http\Controllers\ChatAiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/chatbot', [ChatAiController::class, 'index'])->name('chatbot');

