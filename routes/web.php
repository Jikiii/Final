<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [AuthController::class, 'dashboard']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/signup', [AuthController::class, 'showSignup']);
Route::post('/signup', [AuthController::class, 'register']);

Route::get('/cars', [CarController::class, 'index']);
Route::get('/bookings', [BookingController::class, 'index']);

Route::get('/payments', [PaymentController::class, 'index']);
Route::get('/notifications', [NotificationController::class, 'index']);

Route::get('/book/{car}', [BookingController::class, 'create']);
Route::post('/book', [BookingController::class, 'store']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);


Route::get('/admin/bookings', [BookingController::class, 'adminIndex']);
Route::post('/booking/approve/{id}', [BookingController::class, 'approve']);

