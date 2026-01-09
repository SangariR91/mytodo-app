<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'index']);
Route::post('/test', [TestController::class, 'store']);
Route::delete('/test/{id}', [TestController::class, 'destroy']);
