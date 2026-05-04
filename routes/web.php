<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;

Route::get('/', [GuestController::class, 'index']);
Route::post('/guest/store', [GuestController::class, 'store']);
Route::get('/guest/{id}/edit', [GuestController::class, 'edit']);
Route::post('/guest/{id}/update', [GuestController::class, 'update']);
Route::get('/guest/{id}/delete', [GuestController::class, 'destroy']);