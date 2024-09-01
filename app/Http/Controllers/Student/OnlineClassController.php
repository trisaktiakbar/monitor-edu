<?php

namespace App\Http\Controllers\student;

use Illuminate\Http\Request;
use App\Models\RegisteredStudent;
use App\Http\Controllers\Controller;
use App\Models\LatestStudentAccess;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $registered_students = RegisteredStudent::where('student_id', Auth::user()->id)->get();

        return view('student.course.index', compact('registered_students'));
    }
    public function show(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();

        $registered_student = RegisteredStudent::where('course_id', $course->id)->where('student_id', Auth::user()->id)->firstOrFail();

        $latest_student_access = LatestStudentAccess::updateOrCreate(
            [
                'student_id' =>  Auth::user()->id,
                'course_id' => $registered_student->course_id
            ],
            []
        );

        if (!$latest_student_access->wasRecentlyCreated) {
            $latest_student_access->touch();
        }

        return view('student.course.show', compact('course'));
    }
}
