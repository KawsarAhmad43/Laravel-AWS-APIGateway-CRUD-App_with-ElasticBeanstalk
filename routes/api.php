<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReservationController;

Route::apiResource('reservations', ReservationController::class);