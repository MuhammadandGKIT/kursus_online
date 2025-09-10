<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    AuthController, UserController, TopicController, LanguageController, CourseController
};
Route::get('/test', function() {
    return 'ok';
});


// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// 📌 Public routes (siapa saja bisa akses)
Route::get('/courses', [CourseController::class, 'publicIndex']);
Route::get('/courses/{course}', [CourseController::class, 'publicShow']);

// 📌 Admin protected routes
// Route::middleware(['auth:sanctum', 'admin'])->group(function () {
//     Route::apiResource('users', UserController::class);
//     Route::apiResource('topics', TopicController::class);
//     Route::apiResource('languages', LanguageController::class);
//     Route::apiResource('courses', CourseController::class)->except(['index', 'show']); 
// });
// Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {
//     Route::apiResource('users', UserController::class);
//     Route::apiResource('topics', TopicController::class);
//     Route::apiResource('languages', LanguageController::class);
//     Route::apiResource('courses', CourseController::class)->except(['index', 'show']); 
// });

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('topics', TopicController::class);
    Route::apiResource('languages', LanguageController::class);
    Route::apiResource('courses', CourseController::class)->except(['index', 'show']);
});

