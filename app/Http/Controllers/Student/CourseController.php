<?php

namespace App\Http\Controllers\student;

use Illuminate\Http\Request;
use App\Models\RegisteredStudent;
use App\Http\Controllers\Controller;
use App\Models\LatestStudentAccess;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('student_class_id', Auth::user()->student_class_id)->get();

        return view('student.courses.index', compact('courses'));
    }

    public function show(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();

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

        $course->num_students = User::where('student_class_id', Auth::user()->student_class_id)->get();
        $course->num_students = count($course->num_students);

        $latest_student_access = LatestStudentAccess::updateOrCreate(
            [
                'student_id' =>  Auth::user()->id,
                'course_id' => $course->id
            ],
            []
        );

        if (!$latest_student_access->wasRecentlyCreated) {
            $latest_student_access->touch();
        }

        return view('student.courses.show', compact(
            'course',
        ));
    }
}
