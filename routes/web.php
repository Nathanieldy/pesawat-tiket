<?php

use App\Http\Controllers\FlightController;
use App\Http\Controllers\BookingController;

Route::get('/book/{flight}', [BookingController::class, 'create'])->middleware('auth')->name('book.create');
Route::post('/book/{flight}', [BookingController::class, 'store'])->middleware('auth')->name('book.store');

Route::get('/flights', [FlightController::class, 'index'])->middleware('auth')->name('flights.index');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
