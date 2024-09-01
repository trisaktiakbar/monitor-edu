<?php

use App\Http\Controllers\Student\ChangePasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\ProfileController;

Route::middleware(['auth', 'student', 'updateLastSeen'])->group(function () {
    Route::get('student/dashboard', [DashboardController::class, 'index']);
    Route::get('student', [DashboardController::class, 'index']);

    Route::get('student/course', [CourseController::class, 'index']);
    Route::get('student/course/show/{course_slug}', [CourseController::class, 'show']);

    Route::get('student/profile', [ProfileController::class, 'index']);
    Route::get('student/change-password', [ChangePasswordController::class, 'index']);
});
