<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Dashboard routes
Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);
Route::get('/dashboard/enrollment-trends', [DashboardController::class, 'getEnrollmentTrends']);
Route::get('/dashboard/course-distribution', [DashboardController::class, 'getCourseDistribution']);
Route::get('/dashboard/attendance-patterns', [DashboardController::class, 'getAttendancePatterns']);