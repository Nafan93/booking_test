<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\GuideController;
use App\Http\Controllers\API\HuntingBookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('guides')->group(function () {
    Route::get('/', [GuideController::class, 'index']);
});

Route::prefix('bookings')->group(function () {
    Route::post('/', [HuntingBookingController::class, 'store']);
});
