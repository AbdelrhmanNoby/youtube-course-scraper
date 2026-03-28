<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScraperController;

Route::get('/', [ScraperController::class, 'index']);
Route::post('/fetch', [ScraperController::class, 'fetch']);
Route::get('/check-task/{id}', [ScraperController::class, 'checkTask']);
Route::post('/cancel-task', [ScraperController::class, 'cancelTask']);


