<?php

use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/api/rooms', [RoomController::class, 'apiIndex']);

Route::resource('rooms', RoomController::class);
Route::resource('reservations', ReservationController::class)->except(['edit', 'update', 'destroy']);
Route::post('reservations/{reservation}/check-in', [ReservationController::class, 'checkIn'])->name('reservations.check-in');
Route::post('reservations/{reservation}/check-out', [ReservationController::class, 'checkOut'])->name('reservations.check-out');
