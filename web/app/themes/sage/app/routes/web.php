<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/video/{id}', [HomeController::class, 'loadVideo']);

Route::post('/import', [HomeController::class, 'import']);
