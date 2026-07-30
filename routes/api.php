<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AdminController;

Route::apiResource('users', UserController::class);

Route::apiResource('admins', AdminController::class);