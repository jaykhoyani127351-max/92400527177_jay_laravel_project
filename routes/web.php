<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\YogaClassController as AdminYogaClassController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\YogaClassController;
use Illuminate\Support\Facades\Route;

// Public & Member (User Side) Portal
Route::get('/', [YogaClassController::class, 'index'])->name('home');
Route::get('/classes', [YogaClassController::class, 'index'])->name('classes.index');
Route::get('/classes/{yoga_class}', [YogaClassController::class, 'show'])->name('classes.show');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Member Bookings & Payments (Authenticated User Side)
Route::middleware('auth')->group(function (): void {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/classes/{yoga_class}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    Route::get('/classes/{yoga_class}/checkout', [PaymentController::class, 'checkout'])->name('checkout.show');
    Route::post('/classes/{yoga_class}/checkout', [PaymentController::class, 'process'])->name('checkout.process');
    Route::get('/my-payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
});

// Admin Portal
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.classes.index'))->name('dashboard');
        Route::resource('classes', AdminYogaClassController::class)->parameters([
            'classes' => 'yoga_class',
        ]);
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/mark-paid', [AdminPaymentController::class, 'markPaid'])->name('payments.markPaid');
        Route::patch('/payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');
    });
