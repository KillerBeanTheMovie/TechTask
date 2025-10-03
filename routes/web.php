<?php

use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

// показывает форму и сообщения
Route::get('/', [MessageController::class, 'index']);

// обрабатывает отправку формы
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
