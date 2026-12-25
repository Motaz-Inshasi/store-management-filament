<?php

use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index']);
Route::get('/category/{id}', [FrontController::class, 'category']);
Route::get('/product/{id}', [FrontController::class, 'show']);
