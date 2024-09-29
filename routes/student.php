<?php

use App\Models\StudentSubmission;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\TaskController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\ToDoListController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ContentEntryController;
use App\Http\Controllers\Student\ChangePasswordController;
use App\Http\Controllers\Student\ContentDiscussionController;
use App\Http\Controllers\Student\StudentSubmissionController;
use App\Http\Controllers\Student\StudentSubmissionFileController;
use App\Http\Controllers\Student\ContentDiscussionReplyController;
use App\Http\Controllers\Student\CompletedContentByStudentController;

Route::middleware(['auth', 'student', 'updateLastSeen'])->group(function () {

    Route::get('student/dashboard', [DashboardController::class, 'index']);
    Route::get('student', [DashboardController::class, 'index']);

    Route::get('student/courses', [CourseController::class, 'index']);
    Route::get('student/courses/show/{course_slug}', [CourseController::class, 'show']);

    Route::get('student/courses/{course_slug}/{course_entry_slug}/show/{content_entry_slug}', [ContentEntryController::class, 'show'])->name('student.courses.course-entry.content-entry.show');

    Route::post('student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/store', [ContentDiscussionController::class, 'store']);
    Route::delete('student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/delete/{content_discussion_id}', [ContentDiscussionController::class, 'destroy']);

    Route::post('student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/store', [ContentDiscussionReplyController::class, 'store']);
    Route::delete('student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/content-discussion/reply/{content_discussion_id}/delete/{content_discussion_reply_id}', [ContentDiscussionReplyController::class, 'destroy']);

    Route::get('student/tasks', [TaskController::class, 'index']);

    Route::get('student/to-do-lists', [ToDoListController::class, 'index']);
    Route::post('student/to-do-lists/add', [ToDoListController::class, 'store']);
    Route::delete('student/to-do-lists/delete/{to_do_list_id}', [ToDoListController::class, 'destroy']);
    Route::post('student/to-do-lists/update', [ToDoListController::class, 'update']);

    Route::get('student/profile', [ProfileController::class, 'index']);
    Route::put('student/profile/update', [ProfileController::class, 'update']);

    Route::get('student/change-password', [ChangePasswordController::class, 'index']);
    Route::put('student/change-password/update', [ChangePasswordController::class, 'update']);

    Route::get('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/add-submission', [StudentSubmissionController::class, 'index']);
    Route::get('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/edit-submission', [StudentSubmissionController::class, 'edit']);
    Route::delete('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/remove-submission', [StudentSubmissionController::class, 'destroy']);
    Route::post('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/store', [StudentSubmissionController::class, 'store']);
    Route::put('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/update', [StudentSubmissionController::class, 'update']);
    Route::post('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/upload-file-to-storage', [StudentSubmissionController::class, 'uploadFile']);
    Route::delete('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/delete-file-from-storage', [StudentSubmissionController::class, 'deleteFile']);

    Route::post('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/upload-file', [StudentSubmissionFileController::class, 'store']);
    Route::post('/student/courses/{course_slug}/{course_entry_slug}/{content_entry_slug}/remove-file', [StudentSubmissionFileController::class, 'destroy']);

    Route::post('/completed-content-by-student/update', [CompletedContentByStudentController::class, 'update']);
});
