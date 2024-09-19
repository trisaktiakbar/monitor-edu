<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {

        $courses = Course::where('student_class_id', Auth::user()->student_class_id)->get();

        return view('student.tasks.index', compact(
            'courses',
        ));
    }
}
