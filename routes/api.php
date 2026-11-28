<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/products/search', [App\Http\Controllers\SearchController::class, 'search'])->middleware(['auth', 'throttle:60,1']);
