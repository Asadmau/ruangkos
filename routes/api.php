<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/ping', function(){
    return response()->json([
        'message' => 'API OK'
    ]);
});

Route::prefix('v1')->group(function(){

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('/user', fn ()=> response()->json(auth()->user()));
        Route::post('/logout', [AuthController::class, 'logout']);
    });

});

