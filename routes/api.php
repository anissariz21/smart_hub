<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\EquipmentController;
use Illuminate\Support\Facades\Route;

// Public routes (no auth)
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Protected routes (Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Inventaris Peralatan
    Route::apiResource('equipment', EquipmentController::class);

    // Jadwal Peminjaman
    Route::apiResource('bookings', BookingController::class);

    // Check-in & Check-out
    Route::post('bookings/{booking}/check-in', [CheckInController::class, 'store']);
    Route::patch('check-ins/{checkIn}/checkout', [CheckInController::class, 'checkout']);
    Route::get('check-ins', [CheckInController::class, 'index']);
});