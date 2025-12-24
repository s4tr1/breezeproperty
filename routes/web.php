<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    $featuredProperties = \App\Models\Property::where('status', 'available')
        ->limit(6)
        ->get();
    return view('welcome', compact('featuredProperties'));
})->name('home');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Midtrans callback
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// Protected routes - User
Route::middleware(['auth.jwt', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('/my-bookings', [BookingController::class, 'userBookings'])->name('user.bookings');

    Route::get('/booking/{slug}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/payment/{uuid}', [PaymentController::class, 'show'])->name('payment.show');
});

// Protected routes - Admin
Route::middleware(['auth.jwt', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Properties Management
    Route::get('/properties', [PropertyController::class, 'adminIndex'])->name('properties.index');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{id}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{id}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->name('properties.destroy');
    Route::delete('/property-images/{id}', [PropertyController::class, 'deleteImage'])->name('properties.delete-image');

    // Bookings Management
    Route::get('/bookings', [BookingController::class, 'adminIndex'])->name('bookings.index');
    Route::put('/bookings/{id}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');

    // Payments Management
    Route::get('/payments', [PaymentController::class, 'adminIndex'])->name('payments.index');
    Route::get('/payments/{uuid}', [PaymentController::class, 'adminShow'])->name('payments.show');
    Route::put('/payments/{uuid}/status', [PaymentController::class, 'updateStatus'])->name('payments.update-status');
});
