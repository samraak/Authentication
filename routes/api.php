<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;

Route::get('test', function () {
        return response()->json([
            'success' => true,
            'message' => 'Its working'
        ]);
    });

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'dologin'])->middleware('throttle:5,1');
    Route::middleware('auth:sanctum')->group(function (){
    Route::post('updatepassword',[AuthController::class,'updatePassword']);
    Route::post('updaterole/{id}',[AuthController::class,'updateRole']);
    Route::get('getuser', [UserController::class, 'getUsers'])->name('getuser');
    Route::post('createuser',[UserController::class,'storeUser']);
    Route::post('updateuser/{id}',[UserController::class,'updateUser']);
    Route::delete('deleteuser/{id}',[UserController::class,'deleteUser']);
    Route::get('getpermissions',[PermissionController::class,'getPermissions']);
    Route::post('createpermission',[PermissionController::class,'storePermission']);
    Route::post('updatepermission/{id}',[PermissionController::class,'updatePermission']);
    Route::delete('deletepermission/{id}',[PermissionController::class,'deletepermission']);
    Route::post('assignpermission/{id}',[RoleController::class,'assignPermission']);
    Route::post('logout',[AuthController::class,'logout']);
    });
    