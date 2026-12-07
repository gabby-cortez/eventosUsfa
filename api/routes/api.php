<?php

use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;

// Laravel agrega el prefijo /api a estas rutas.
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::post('/events', [EventController::class, 'store']);
