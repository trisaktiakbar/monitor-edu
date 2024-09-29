<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\CourseEntry;
use App\Models\ContentEntry;
use Illuminate\Http\Request;
use App\Models\StudentSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\CompletedContentByStudent;

class ContentEntryController extends Controller
{
    public function show(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)->where('student_id', Auth::user()->id)->first();


        $course->num_tasks = 0;
        $course->num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $course->num_tasks++;
                } else {
                    $course->num_modules++;
                }
            }
        }

        if (!$content_entry->enable_submission) {
            CompletedContentByStudent::updateOrCreate(
                [
                    'content_entry_id' => $content_entry->id,
                    'student_id' => Auth::user()->id
                ],
                [
                    'content_entry_id' => $content_entry->id,
                    'student_id' => Auth::user()->id
                ]
            );
        }

        return view('student.courses.content-entry.show', compact(
            'course',
            'course_entry',
            'content_entry',
            'student_submission'
        ));
    }
}
