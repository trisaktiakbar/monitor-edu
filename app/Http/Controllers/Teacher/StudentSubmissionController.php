<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\Course;
use App\Models\CourseEntry;
use Illuminate\Support\Str;
use App\Models\ContentEntry;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\StudentSubmission;
use Illuminate\Support\Facades\DB;
use App\Models\LatestStudentAccess;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentSubmissionController extends Controller
{
    public function show(Request $req)
    {

        $student_class = StudentClass::where('slug', $req->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student = User::where('username', $req->route('student_username'))->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $chart_data_students_by_gender = User::where('role', 'student')->where('student_class_id', $student_class->id)->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();
        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        $num_tasks = 0;
        $num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $num_tasks++;
                } else {
                    $num_modules++;
                }
            }
        }

        return view('admin-teacher.shared.courses.content-entry.student-submission.show', compact(
            'student_class',
            'course',
            'course_entry',
            'content_entry',
            'student_submission',
            'num_tasks',
            'num_modules',
            'latest_student_accesses',
            'student',
            'chart_data_students_by_gender'
        ));
    }

    public function updateScore(Request $req)
    {
        $req->validate([
            'score' => ['required'],
            'submission_feedback' => ['nullable', 'string']
        ]);

        $student_class = StudentClass::where('slug', $req->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student = User::where('username', $req->route('student_username'))->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $student_submission->update([
            'score' => $req->score,
            'submission_feedback' => $req->submission_feedback
        ]);

        return redirect()->back();
    }
}
