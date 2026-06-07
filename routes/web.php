<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagementController;

Route::get('/', function () {
 return view('welcome');
});

Route::get('/user-management', [UserManagementController::class, 'index']);