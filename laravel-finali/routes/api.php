<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminSummaryController;

use App\Http\Controllers\Admin\UserController;

Route::middleware('auth:sanctum')->get('/admin/users', [UserController::class, 'index']);


Route::middleware(['auth:sanctum'])->get('/admin/summary', [AdminSummaryController::class, 'index']);
Route::middleware(['auth:sanctum', 'admin'])->patch('/admin/reservations/{id}/status', [ReservationController::class, 'updateStatus']);
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/test-connection', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API connection successful',
        'timestamp' => now()->toDateTimeString(),
        'environment' => app()->environment(),
    ]);
});
Route::apiResource('rooms', RoomController::class);

Route::middleware('auth:sanctum')->post('/reservations', [ReservationController::class, 'store']);
Route::post('/reservations/{id}/confirm', [ReservationController::class, 'confirm']);

Route::middleware(['auth:sanctum', 'admin'])->get('/admin/reservations', [ReservationController::class, 'adminIndex']);
