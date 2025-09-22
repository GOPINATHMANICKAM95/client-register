<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterClientController;

Route::get('/', [RegisterClientController::class, 'index'])->name('register.index');
Route::post('/', [RegisterClientController::class, 'store'])->name('register.store');
