<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Public Routes
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard/stats',               [DashboardController::class, 'stats']);
    Route::get('/dashboard/monthly-enrollment',  [DashboardController::class, 'monthlyEnrollment']);
    Route::get('/dashboard/course-distribution', [DashboardController::class, 'courseDistribution']);
    Route::get('/dashboard/attendance-patterns', [DashboardController::class, 'attendancePatterns']);

    // Students — full CRUD
    Route::get('/students',          [StudentController::class, 'index']);
    Route::post('/students',         [StudentController::class, 'store']);
    Route::put('/students/{student}', [StudentController::class, 'update']);
    Route::delete('/students/{student}', [StudentController::class, 'destroy']);

    // Courses — full CRUD
    Route::get('/courses',           [CourseController::class, 'index']);
    Route::post('/courses',          [CourseController::class, 'store']);
    Route::put('/courses/{course}',  [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
});
