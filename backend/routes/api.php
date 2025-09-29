<?php
use App\Http\Controllers\HorseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/horses', [HorseController::class, 'index']);
Route::get('/horses/{id}', [HorseController::class, 'show']);
Route::get('/horses/state/{state}', [HorseController::class, 'state']);
