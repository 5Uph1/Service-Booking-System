<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('pages.home');
// })->name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/admin/bookings', [AdminController::class, 'index'])->name('admin.bookings.index');
// Route::delete('/admin/bookings/{id}', [AdminController::class, 'cancel'])->name('admin.bookings.cancel');

// admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/bookings', [AdminController::class, 'index'])->name('admin.bookings.index');
    Route::delete('/admin/bookings/{id}', [AdminController::class, 'cancel'])->name('admin.bookings.cancel');
});

// booking
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bookings/booked-times', [BookingController::class, 'bookedTimes']);
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
