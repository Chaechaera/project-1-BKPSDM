<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrosurController;
use App\Http\Controllers\DirektoriController;
use App\Http\Controllers\KatalogController;

Route::prefix('api')->group(function () {
    Route::get('/brosur', [BrosurController::class, 'index']);
    Route::get('/katalog', [KatalogController::class, 'index']);
    Route::get('/direktori', [DirektoriController::class, 'index']);
});