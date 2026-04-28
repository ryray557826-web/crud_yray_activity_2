<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// 1. Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// 2. The Dashboard (Bento Hub)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Protected Routes (Must be logged in)
Route::middleware('auth')->group(function () {
    
    // Profile Management (Default Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- SALON SYSTEM ROUTES ---

    // Services (Rice Menu)
    Route::resource('services', ServiceController::class);

    // Employees (Staff)
    Route::resource('employees', EmployeesController::class);

    // Equipment
    Route::resource('equipment', EquipmentController::class);

    // Orders
    // We use resource for index, create, store, etc.
    Route::resource('orders', OrdersController::class);

    // Payments
    // If you only need to view history and store new payments:
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    // Aligning with your Bento link "payments.history"
    Route::get('/payments/history', [PaymentController::class, 'index'])->name('payments.history');

});

require __DIR__.'/auth.php';