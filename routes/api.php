<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\TicketController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Route::get('/vi/tickets/create', [TicketController::class, 'store']);
// 
Route::prefix('v1')->group(function(){
    Route::apiResource('tickets', TicketController::class);
});