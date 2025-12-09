<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CctvController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\AnalyticController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessagingController;
use App\Http\Controllers\Admin\CourseEntryController;
use App\Http\Controllers\Admin\ContentEntryController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\StudentClassController;
use App\Http\Controllers\Admin\ChangePasswordController;
use App\Http\Controllers\Admin\RecentActivityController;
use App\Http\Controllers\Admin\ContentEntryFileController;
use App\Http\Controllers\Admin\SeenNotificationController;
use App\Http\Controllers\Admin\ContentDiscussionController;
use App\Http\Controllers\Admin\StudentSubmissionController;
use App\Http\Controllers\Admin\ContentDiscussionReplyController;

Route::middleware(['auth', 'admin', 'updateLastSeen'])->group(function () {

    Route::get('admin/cctv/{student_class_slug}', [CctvController::class, 'index'])->name('admin.cctv');
    Route::post('admin/cctv/{student_class_slug}/store', [CctvController::class, 'store']);
    Route::delete('admin/cctv/{student_class_slug}/destroy/{cctv_id}', [CctvController::class, 'destroy']);
    Route::get('/video-stream', [CctvController::class, 'showStream']);

    Route::get('admin/dashboard', [DashboardController::class, 'index']);
    Route::get('admin', [DashboardController::class, 'index']);

    Route::get('admin/notifications', [NotificationController::class, 'index']);

    Route::get('admin/recent-activities', [RecentActivityController::class, 'index']);

    Route::post('admin/update-seen-notification', [SeenNotificationController::class, 'update']);

    Route::post('admin/student-class/store', [StudentClassController::class, 'store']);
    Route::put('admin/student-class/update/{student_class_slug}', [StudentClassController::class, 'update']);
    Route::delete('admin/student-class/delete/{student_class_slug}', [StudentClassController::class, 'destroy']);

    Route::get('admin/courses/new-course', [CourseController::class, 'create']);
    Route::get('admin/courses/{student_class_slug}/new-course', [CourseController::class, 'create']);
    Route::get('admin/courses', [CourseController::class, 'index'])->name('admin.courses');
    Route::get('admin/courses/{student_class_slug}/edit/{course_slug}', [CourseController::class, 'edit'])->name('admin.courses.edit');
    Route::post('admin/{student_class_slug}/courses/store', [CourseController::class, 'store']);
    Route::get('admin/courses/{student_class_slug}/show/{course_slug}', [CourseController::class, 'show'])->name('admin.courses.show');
    Route::delete('admin/courses/{student_class_slug}/delete/{course_slug}', [CourseController::class, 'destroy']);
    Route::put('admin/courses/{student_class_slug}/update/{course_slug}', [CourseController::class, 'update']);
    Route::post('admin/courses/{student_class_slug}/{course_slug}/export', [CourseController::class, 'exportStudentsStudyResultsByCourse']);

    Route::post('admin/courses/{student_class_slug}/{course_slug}/store', [CourseEntryController::class, 'store']);
    Route::put('admin/courses/{student_class_slug}/{course_slug}/update/{course_entry_slug}', [CourseEntryController::class, 'update']);
    Route::delete('admin/courses/{student_class_slug}/{course_slug}/delete/{course_entry_slug}', [CourseEntryController::class, 'destroy']);

    Route::get('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/new-content', [ContentEntryController::class, 'create']);
    Route::get('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/show/{content_entry_slug}', [ContentEntryController::class, 'show'])->name('admin.courses.course-entry.content-entry.show');
    Route::get('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/edit/{content_entry_slug}', [ContentEntryController::class, 'edit'])->name('admin.courses.course-entry.content-entry.edit');
    Route::delete('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/delete/{content_entry_slug}', [ContentEntryController::class, 'destroy']);
    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/store', [ContentEntryController::class, 'store']);
    Route::put('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/update/{content_entry_slug}', [ContentEntryController::class, 'update']);
    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/upload-file/{content_entry_slug}', [ContentEntryController::class, 'uploadFile']);
    Route::delete('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/delete-file/{content_entry_slug}', [ContentEntryController::class, 'deleteFile']);

    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/store', [ContentDiscussionController::class, 'store']);
    Route::delete('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/delete/{content_discussion_id}', [ContentDiscussionController::class, 'destroy']);

    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/store', [ContentDiscussionReplyController::class, 'store']);
    Route::delete('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/delete/{content_discussion_reply_id}', [ContentDiscussionReplyController::class, 'destroy']);

    Route::get('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/submission/{student_username}', [StudentSubmissionController::class, 'show'])->name('admin.courses.course-entry.content-entry.student-submission.show');
    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/{content_entry_slug}/submission/score-task/{student_username}', [StudentSubmissionController::class, 'updateScore']);

    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/upload-file', [ContentEntryFileController::class, 'store']);
    Route::post('admin/courses/{student_class_slug}/{course_slug}/{course_entry_slug}/remove-file', [ContentEntryFileController::class, 'destroy']);

    Route::get('admin/analytics/show/{student_class_slug}', [AnalyticController::class, 'index']);

    Route::get('admin/students', [StudentController::class, 'index'])->name('admin.students');
    Route::get('admin/students/new-student', [StudentController::class, 'create']);
    Route::get('admin/students/show/{student_username}', [StudentController::class, 'show']);
    Route::get('admin/students/edit/{student_username}', [StudentController::class, 'edit']);
    Route::put('admin/students/update/{student_username}', [StudentController::class, 'update']);
    Route::delete('admin/students/delete/{student_username}', [StudentController::class, 'destroy']);
    Route::post('admin/students/store', [StudentController::class, 'store']);
    Route::post('admin/students/import', [StudentController::class, 'importStudents']);
    Route::post('admin/students/{student_username}/export', [StudentController::class, 'exportStudentStudyResults']);

    Route::get('admin/teachers', [TeacherController::class, 'index'])->name('admin.teachers');
    Route::get('admin/teachers/new-teacher', [TeacherController::class, 'create']);
    Route::get('admin/teachers/show/{teacher_username}', [TeacherController::class, 'show']);
    Route::get('admin/teachers/edit/{teacher_username}', [TeacherController::class, 'edit']);
    Route::put('admin/teachers/update/{teacher_username}', [TeacherController::class, 'update']);
    Route::delete('admin/teachers/delete/{teacher_username}', [TeacherController::class, 'destroy']);
    Route::post('admin/teachers/store', [TeacherController::class, 'store']);

    Route::get('admin/admins/show/{admin_username}', [AdminController::class, 'show']);

    Route::get('admin/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::put('admin/profile/update', [ProfileController::class, 'update']);

    Route::get('admin/change-password', [ChangePasswordController::class, 'index']);
    Route::put('admin/change-password/update', [ChangePasswordController::class, 'update']);

    Route::get('admin/messaging/show/{student_class_slug}', [MessagingController::class, 'index']);
    Route::post('/admin/messaging/{student_class_slug}/send', [MessagingController::class, 'send']);
});
