<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ---- Public routes ----
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ---- Authenticated routes ----
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Students
    Route::apiResource('students', StudentController::class);
    Route::post('/students/{student}/enroll',               [StudentController::class, 'enroll']);
    Route::delete('/students/{student}/unenroll/{subject}', [StudentController::class, 'unenroll']);
    Route::put('/students/{student}/grades/{subject}',      [StudentController::class, 'updateGrades']);

    // Subjects
    Route::apiResource('subjects', SubjectController::class);

    // Teachers
    Route::apiResource('teachers', TeacherController::class);
});
