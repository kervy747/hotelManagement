<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('menu');
})->name('menu');

// Guest routes
Route::get('/guests',                  [GuestController::class, 'index'])->name('guests.index');
Route::post('/guests',                 [GuestController::class, 'store'])->name('guests.store');
Route::put('/guests/{guest}',          [GuestController::class, 'update'])->name('guests.update');
Route::delete('/guests/{guest}',       [GuestController::class, 'destroy'])->name('guests.destroy');

// Room routes
Route::get('/rooms',                   [RoomController::class, 'index'])->name('rooms.index');
Route::post('/rooms',                  [RoomController::class, 'store'])->name('rooms.store');
Route::put('/rooms/{room}',            [RoomController::class, 'update'])->name('rooms.update');
Route::delete('/rooms/{room}',         [RoomController::class, 'destroy'])->name('rooms.destroy');

// Reservation routes
Route::get('/reservations',            [ReservationController::class, 'index'])->name('reservations.index');
Route::post('/reservations',           [ReservationController::class, 'store'])->name('reservations.store');
Route::put('/reservations/{reservation}',    [ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');