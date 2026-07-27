<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\TicketController;
use App\Http\Controllers\api\v1\FilialController;
use App\Http\Controllers\api\v1\AuthController;
use App\Http\Controllers\api\v1\AdminController;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/

// Публичные маршруты (авторизация)
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

// API v1 с авторизацией
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api'])->group(function(){
    
    // Маршрут для получения текущего пользователя
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Tickets - доступ для всех авторизованных (можно ограничить по ролям)
    Route::apiResource('tickets', TicketController::class);
    
    // Filials - доступ для всех авторизованных
    Route::apiResource('filials', FilialController::class);
    
    // Админские маршруты (только для роли admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'index']);
        Route::post('/admin/users', [AdminController::class, 'store']);
        Route::put('/admin/users/{id}', [AdminController::class, 'update']);
        Route::delete('/admin/users/{id}', [AdminController::class, 'destroy']);
    });
    
    // Маршруты только для Dispatcher
    Route::middleware('role:dispatcher')->group(function () {
        Route::get('/dispatcher/dashboard', function () {
            return response()->json(['message' => 'Dispatcher dashboard']);
        });
        // Дополнительные маршруты для диспетчера
    });
    
    // Маршруты только для Service
    Route::middleware('role:service')->group(function () {
        Route::get('/service/dashboard', function () {
            return response()->json(['message' => 'Service dashboard']);
        });
    });
    
    // Маршруты только для Statist
    Route::middleware('role:statist')->group(function () {
        Route::get('/statist/dashboard', function () {
            return response()->json(['message' => 'Statist dashboard']);
        });
    });
    
    // Маршруты для нескольких ролей (например, Dispatcher и Service)
    Route::middleware('role:dispatcher,service')->group(function () {
        Route::get('/shared/tickets', function () {
            return response()->json(['message' => 'Shared tickets for dispatcher and service']);
        });
    });
});