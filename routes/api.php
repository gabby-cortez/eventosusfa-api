<?php

use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;

// Laravel agrega el prefijo /api a estas rutas.
// {event} usa Route Model Binding: Laravel busca el evento por id y responde 404 si no existe.
Route::get('/events', [EventController::class, 'index']);
Route::post('/events', [EventController::class, 'store']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::match(['put', 'patch'], '/events/{event}', [EventController::class, 'update']);
Route::delete('/events/{event}', [EventController::class, 'destroy']);
