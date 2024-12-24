<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\CctvController;
use App\Http\Controllers\Teacher\AdminController;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Teacher\ProfileController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Teacher\AnalyticController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\CourseEntryController;
use App\Http\Controllers\Teacher\ContentEntryController;
use App\Http\Controllers\Teacher\NotificationController;
use App\Http\Controllers\Teacher\StudentClassController;
use App\Http\Controllers\Teacher\ChangePasswordController;
use App\Http\Controllers\Teacher\ContentEntryFileController;
use App\Http\Controllers\Teacher\SeenNotificationController;
use App\Http\Controllers\Teacher\ContentDiscussionController;
use App\Http\Controllers\Teacher\StudentSubmissionController;
use App\Http\Controllers\Teacher\ContentDiscussionReplyController;

Route::middleware(['auth', 'teacher', 'updateLastSeen'])->group(function () {

    Route::get('teacher/cctv', [CctvController::class, 'index'])->name('teacher.cctv');
    Route::post('teacher/cctv/store', [CctvController::class, 'store']);
    Route::get('/video-stream', [CctvController::class, 'showStream']);

    Route::get('teacher/dashboard', [DashboardController::class, 'index']);
    Route::get('teacher', [DashboardController::class, 'index']);

    Route::get('teacher/notifications', [NotificationController::class, 'index']);

    Route::post('teacher/update-seen-notification', [SeenNotificationController::class, 'update']);

    Route::post('teacher/student-class/store', [StudentClassController::class, 'store']);
    Route::put('teacher/student-class/update/{student_class_slug}', [StudentClassController::class, 'update']);
    Route::delete('teacher/student-class/delete/{student_class_slug}', [StudentClassController::class, 'destroy']);

    Route::get('teacher/courses/new-course', [CourseController::class, 'create']);
    Route::get('teacher/courses/{student_class_slug}/new-course', [CourseController::class, 'create']);
    Route::get('teacher/courses', [CourseController::class, 'index'])->name('teacher.courses');
    Route::get('teacher/courses/{student_class_slug}/edit/{course_slug}', [CourseController::class, 'edit'])->name('teacher.courses.edit');
    Route::post('teacher/{student_class_slug}/courses/store', [CourseController::class, 'store']);
    Route::get('teacher/courses/{student_class_slug}/show/{course_slug}', [CourseController::class, 'show'])->name('teacher.courses.show');
    Route::delete('teacher/courses/{student_class_slug}/delete/{course_slug}', [CourseController::class, 'destroy']);
    Route::put('teacher/courses/{student_class_slug}/update/{course_slug}', [CourseController::class, 'update']);
    Route::post('teacher/courses/{student_class_slug}/{course_slug}/export', [CourseController::class, 'exportStudentsStudyResultsByCourse']);

    Route::post('teacher/courses/{student_class_slug}/{course_slug}/store', [CourseEntryController::class, 'store']);
    Route::put('teacher/courses/{student_class_slug}/{course_slug}/update/{course_entry_slug}', [CourseEntryController::class, 'update']);
    Route::delete('teacher/courses/{student_class_slug}/{course_slug}/delete/{course_entry_slug}', [CourseEntryController::class, 'destroy']);

    Route::get('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/new-content', [ContentEntryController::class, 'create']);
    Route::get('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/show/{content_entry_slug}', [ContentEntryController::class, 'show'])->name('teacher.courses.course-entry.content-entry.show');
    Route::get('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/edit/{content_entry_slug}', [ContentEntryController::class, 'edit'])->name('teacher.courses.course-entry.content-entry.edit');
    Route::delete('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/delete/{content_entry_slug}', [ContentEntryController::class, 'destroy']);
    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/store', [ContentEntryController::class, 'store']);
    Route::put('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/update/{content_entry_slug}', [ContentEntryController::class, 'update']);
    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/upload-file/{content_entry_slug}', [ContentEntryController::class, 'uploadFile']);
    Route::delete('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/delete-file/{content_entry_slug}', [ContentEntryController::class, 'deleteFile']);


    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/store', [ContentDiscussionController::class, 'store']);
    Route::delete('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/delete/{content_discussion_id}', [ContentDiscussionController::class, 'destroy']);

    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/store', [ContentDiscussionReplyController::class, 'store']);
    Route::delete('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/delete/{content_discussion_reply_id}', [ContentDiscussionReplyController::class, 'destroy']);

    Route::get('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/submission/{student_username}', [StudentSubmissionController::class, 'show'])->name('teacher.courses.course-entry.content-entry.student-submission.show');
    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/submission/score-task/{student_username}', [StudentSubmissionController::class, 'updateScore']);

    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/upload-file', [ContentEntryFileController::class, 'store']);
    Route::post('teacher/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/remove-file', [ContentEntryFileController::class, 'destroy']);

    Route::get('teacher/analytics/show/{student_class_slug}', [AnalyticController::class, 'index']);

    Route::get('teacher/students', [StudentController::class, 'index'])->name('teacher.students');
    Route::get('teacher/students/new-student', [StudentController::class, 'create']);
    Route::get('teacher/students/show/{student_username}', [StudentController::class, 'show']);
    Route::get('teacher/students/edit/{student_username}', [StudentController::class, 'edit']);
    Route::put('teacher/students/update/{student_username}', [StudentController::class, 'update']);
    Route::delete('teacher/students/delete/{student_username}', [StudentController::class, 'destroy']);
    Route::post('teacher/students/store', [StudentController::class, 'store']);
    Route::post('teacher/students/import', [StudentController::class, 'importStudents']);
    Route::post('teacher/students/{student_username}/export', [StudentController::class, 'exportStudentStudyResults']);

    Route::get('teacher/teachers', [TeacherController::class, 'index'])->name('teacher.teachers');
    // Route::get('teacher/teachers/new-teacher', [TeacherController::class, 'create']);
    Route::get('teacher/teachers/show/{teacher_username}', [TeacherController::class, 'show']);
    // Route::get('teacher/teachers/edit/{teacher_username}', [TeacherController::class, 'edit']);
    // Route::put('teacher/teachers/update/{teacher_username}', [TeacherController::class, 'update']);
    // Route::delete('teacher/teachers/delete/{teacher_username}', [TeacherController::class, 'destroy']);
    // Route::post('teacher/teachers/store', [TeacherController::class, 'store']);

    Route::get('teacher/admins/show/{admin_username}', [AdminController::class, 'show']);

    Route::get('teacher/profile', [ProfileController::class, 'index'])->name('teacher.profile');
    Route::put('teacher/profile/update', [ProfileController::class, 'update']);

    Route::get('teacher/change-password', [ChangePasswordController::class, 'index']);
    Route::put('teacher/change-password/update', [ChangePasswordController::class, 'update']);
});
