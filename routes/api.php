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
//Route::post('/login', [AuthController::class, 'login'])->name('api.login')->middleware('api');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

// API v1 с авторизацией
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api'])->group(function(){
    
    // Публичные маршруты
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/logout', [AuthController::class, 'logout']);

      // Маршруты только для роли admin
    Route::middleware('role:admin')->group(function () {
        // users
        Route::get('/admin/users', [AdminController::class, 'index']);
        Route::post('/admin/users', [AdminController::class, 'store']);
        Route::put('/admin/users/{id}', [AdminController::class, 'update']);
        Route::delete('/admin/users/{id}', [AdminController::class, 'destroy']);
        // tickets
        Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
        Route::apiResource('filials', FilialController::class);
    });
    
    Route::middleware('role:admin,dispatcher,sevice')->group(function () {
        Route::post('/tickets', [TicketController::class, 'store']);
        Route::get('/tickets/{id}', [TicketController::class, 'show']);
        Route::put('/tickets/{id}', [TicketController::class, 'update']);
    });

    Route::middleware('role:admin,dispatcher,sevice,statist')->group(function () {
        Route::get('/tickets', [TicketController::class, 'index']);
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
    /*
    Route::middleware('role:dispatcher,service')->group(function () {
        Route::get('/shared/tickets', function () {
            return response()->json(['message' => 'Shared tickets for dispatcher and service']);
        });
    }); */
});