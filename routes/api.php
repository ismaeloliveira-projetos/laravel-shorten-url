<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::post('/shorten', [UrlController::class, 'store']);
Route::get('/urls', [UrlController::class, 'index']);
Route::get('/{code}', [UrlController::class, 'redirect']);
