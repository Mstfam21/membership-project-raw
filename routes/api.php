<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Organization\OrganizationController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\User\UserController;

use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);


Route::prefix('users')->controller(UserController::class)->middleware("auth:sanctum")->group(function(){
    Route::get('/', 'index')->middleware('permission:read_user');
    Route::post('/', 'store')->middleware('permission:create_user');
    Route::get('{user}', 'show')->middleware('permission:read_user');
    Route::put('{user}', 'update')->middleware('permission:update_user');
    Route::delete('{user}', 'destroy')->middleware('permission:delete_user');
    Route::get('{user}/roles', 'userRoles');
});


Route::prefix('organizations')->controller(OrganizationController::class)->group(function(){
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::get('{organization}', 'show');
    Route::put('{organization}', 'update');
    Route::delete('{organization}', 'destroy');
    Route::post('{organization}/users/{user}/roles', 'assignRoles');
});


Route::prefix('roles')->controller(RoleController::class)->group(function(){
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::get('{role}', 'show');
    Route::put('{role}', 'update');
    Route::delete('{role}', 'destroy');
});


Route::prefix('permissions')->controller(PermissionController::class)->group(function(){
    Route::get('/', 'index');
    Route::get('{permission}', 'show');
});

