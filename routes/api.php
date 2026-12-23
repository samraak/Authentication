<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('test', function () {
        return response()->json([
            'success' => true,
            'message' => 'Its working'
        ]);
    });

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'dologin']);
    Route::middleware('auth:sanctum')->group(function (){
    Route::get('getuser', [AuthController::class, 'getUser'])->name('getuser');
    Route::post('updateuser/{id}',[AuthController::class,'updateUser']);
    Route::post('updatepassword',[AuthController::class,'updatePassword']);
    Route::post('updaterole/{id}',[AuthController::class,'updateRole']);
    Route::delete('deleteuser/{id}',[AuthController::class,'deleteUser']);
    Route::post('logout',[AuthController::class,'logout']);
    });
    