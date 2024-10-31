<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Guest\StudentController;
use App\Http\Controllers\Guest\StudentAttendanceController;


Route::get('/students', [StudentController::class, 'getAllStudents']);
Route::get('/student/{id}', [StudentController::class, 'getStudentById']);

Route::get('/student-attendances', [StudentAttendanceController::class, 'getStudentAttendances']);
Route::get('/student-attendance/{id}', [StudentAttendanceController::class, 'getStudentAttendanceById']);
Route::post('/student-attendance/update/{id}', [StudentAttendanceController::class, 'updateStudentAttendanceById']);
