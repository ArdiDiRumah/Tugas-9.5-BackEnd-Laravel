<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProfileController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// API Routes for Authentication
// Registration route
Route::post('/register', RegisterController::class);
// Login route
Route::post('/login', LoginController::class);
// Logout route
Route::post('/logout', LogoutController::class)->middleware('auth:sanctum');


// API Routes for Profile Management
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar']);
    Route::delete('/profile/resume', [ProfileController::class, 'destroyResume']);
    Route::post('/skills', [ProfileController::class, 'storeSkill']);
    Route::delete('/skills/{id}', [ProfileController::class, 'destroySkill']);
});



