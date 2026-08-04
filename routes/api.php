<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\TicketController;
use App\Http\Controllers\api\v1\FilialController;
use App\Http\Controllers\api\v1\AuthController;
use App\Http\Controllers\api\v1\AdminController;

// ========== ПУБЛИЧНЫЕ МАРШРУТЫ ==========
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

// ========== API V1 С АВТОРИЗАЦИЕЙ ==========
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api'])->group(function(){
    
    // ===== ПРОФИЛЬ =====
    Route::get('/user', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    // ===== ТИКЕТЫ =====
    // Все могут просматривать список
    Route::get('/tickets', [TicketController::class, 'index'])
        ->middleware('role:super_admin,admin,dispatcher,service,statist');
    
    // Admin, Dispatcher, Service могут создавать, просматривать и обновлять
    Route::middleware('role:super_admin,admin,dispatcher,service')->group(function () {
        Route::post('/tickets', [TicketController::class, 'store']);
        Route::get('/tickets/{id}', [TicketController::class, 'show']);
        Route::put('/tickets/{id}', [TicketController::class, 'update']);
    });
    
    // Только Admin может удалять
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy'])
        ->middleware('role:super_admin,admin');

    // ===== ФИЛИАЛЫ (только Admin) =====
    Route::apiResource('filials', FilialController::class)
        ->middleware('role:super_admin,admin');

    // регистрация пользователей super_admin или admin
    //Route::post('/admin/users', [AdminController::class, 'store'])
      //  ->middleware(['auth', 'admin.or.super']);    

    // ===== УПРАВЛЕНИЕ ПОЛЬЗОВАТЕЛЯМИ (только super-admin и admin) =====
    Route::prefix('admin')->middleware(['auth', 'role:super_admin,admin'])->group(function () {
        Route::get('/users', [AdminController::class, 'index']);
        Route::post('/users', [AdminController::class, 'store']);
        Route::put('/users/{id}', [AdminController::class, 'update']);
        Route::delete('/users/{id}', [AdminController::class, 'destroy']);

        Route::get('/users/filials/{filialId}', [AdminController::class, 'getByFilial']);
        Route::get('/users/roles/{role}', [AdminController::class, 'getByRole']);
    });

    // ===== ДАШБОРДЫ =====
    Route::middleware('role:dispatcher')->get('/dispatcher/dashboard', function () {
        return response()->json(['message' => 'Dispatcher dashboard']);
    });
    
    Route::middleware('role:service')->get('/service/dashboard', function () {
        return response()->json(['message' => 'Service dashboard']);
    });
    
    Route::middleware('role:statist')->get('/statist/dashboard', function () {
        return response()->json(['message' => 'Statist dashboard']);
    });
});