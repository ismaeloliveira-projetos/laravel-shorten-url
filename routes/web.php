<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::post('/shorten', [Controller::class, 'store']);
Route::get('/urls', [Controller::class, 'index']);
Route::get('/{code}', [Controller::class, 'redirect']);
