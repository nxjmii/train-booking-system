<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Models\AuditLog;
use App\Models\Train;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- NORMAL USERS (Dashboard & Booking) ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $trains = Train::where('seats_available', '>', 0)->get();
        return view('dashboard', compact('trains'));
    })->name('dashboard');

    // Booking Process
    Route::post('/book', [BookingController::class, 'store'])->name('book.ticket');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ADMIN ONLY ---
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Audit Logs
    Route::get('/admin/logs', function () {
        $logs = AuditLog::latest()->get();
        return view('admin.logs', compact('logs'));
    })->name('admin.logs');
});

// --- AUTH ROUTES ---
require __DIR__.'/auth.php';