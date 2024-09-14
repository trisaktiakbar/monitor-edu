<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = Course::where('student_class_id', Auth::user()->student_class_id)->get();

        $num_tasks = 0;

        foreach ($courses as $course) {
            foreach ($course->courseEntry as $courseEntry) {
                foreach ($courseEntry->contentEntry as $contentEntry) {
                    if ($contentEntry->enable_submission) {
                        $num_tasks++;
                    }
                }
            }
        }

        return view('student.dashboard.index', compact('courses', 'num_tasks'));
    }
}
