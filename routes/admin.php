<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CctvController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseEntryController;
use App\Http\Controllers\Admin\ContentEntryController;
use App\Http\Controllers\Admin\StudentClassController;
use App\Http\Controllers\Admin\RegisteredStudentController;

Route::middleware(['auth', 'admin', 'updateLastSeen'])->group(function () {

    Route::get('admin/cctv', [CctvController::class, 'index'])->name('admin.cctv');
    Route::post('admin/cctv/store', [CctvController::class, 'store']);

    Route::get('admin/dashboard', [DashboardController::class, 'index']);
    Route::get('admin', [DashboardController::class, 'index']);

    Route::post('admin/student-class/store', [StudentClassController::class, 'store']);

    Route::get('admin/course/new-course', [CourseController::class, 'create']);
    Route::get('admin/course', [CourseController::class, 'index'])->name('admin.course');
    Route::get('/admin/course/edit/{course_slug}', [CourseController::class, 'edit'])->name('admin.course.edit');
    Route::post('admin/course/store', [CourseController::class, 'store']);
    Route::get('admin/course/show/{course_slug}', [CourseController::class, 'show'])->name('admin.course.show');
    Route::delete('admin/course/delete/{course_slug}', [CourseController::class, 'destroy']);
    Route::put('admin/course/update/{course_slug}', [CourseController::class, 'update']);

    Route::post('admin/new-entries/store', [CourseEntryController::class, 'store']);
    Route::put('admin/course/{course_slug}/update/{course_entry_slug}', [CourseEntryController::class, 'update']);
    Route::delete('admin/course/{course_slug}/delete/{course_entry_slug}', [CourseEntryController::class, 'destroy']);

    Route::get('admin/course/{course_slug}/new-content/{course_entry_slug}', [ContentEntryController::class, 'create']);
    Route::get('admin/course/{course_slug}/{course_entry_slug}/detail/{content_entry_slug}', [ContentEntryController::class, 'show']);
    Route::get('admin/course/{course_slug}/{course_entry_slug}/edit/{content_entry_slug}', [ContentEntryController::class, 'edit']);
    Route::post('admin/course/{course_slug}/new-content/{course_entry_slug}/store', [ContentEntryController::class, 'store']);
    Route::delete('admin/course/{course_slug}/{course_entry_slug}/delete/{content_entry_slug}', [ContentEntryController::class, 'destroy']);

    Route::get('admin/students', [StudentController::class, 'index'])->name('admin.students');
    Route::get('admin/students/new-student', [StudentController::class, 'create']);
    Route::get('admin/students/edit/{student_username}', [StudentController::class, 'edit']);
    Route::put('admin/students/update/{student_username}', [StudentController::class, 'update']);
    Route::delete('admin/students/delete/{student_username}', [StudentController::class, 'destroy']);
    Route::post('admin/students/store', [StudentController::class, 'store']);

    Route::get('admin/teachers', [TeacherController::class, 'index'])->name('admin.teachers');
    Route::get('admin/teachers/new-teacher', [TeacherController::class, 'create']);
    Route::get('admin/teachers/edit/{teacher_username}', [TeacherController::class, 'edit']);
    Route::put('admin/teachers/update/{teacher_username}', [TeacherController::class, 'update']);
    Route::delete('admin/teachers/delete/{teacher_username}', [TeacherController::class, 'destroy']);
    Route::post('admin/teachers/store', [TeacherController::class, 'store']);

    Route::post('admin/course/{course_slug}/register-student/store', [RegisteredStudentController::class, 'store']);
    Route::delete('admin/course/{course_slug}/registered-student/delete', [RegisteredStudentController::class, 'destroy']);

    Route::get('admin/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::put('admin/profile/update', [ProfileController::class, 'update']);
});
