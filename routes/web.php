<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeleteAppointmentController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Ruta al dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
        
        Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'store', 'update', 'edit', 'destroy']);
        
    Route::get('/history', [HistoryController::class, 'index'])
        ->name('history');
        
    Route::get('/delete-appointments', [DeleteAppointmentController::class, 'index'])
        ->name('delete-appointments');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
