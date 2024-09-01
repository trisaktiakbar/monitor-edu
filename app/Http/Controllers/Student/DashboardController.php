<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Models\Admin\Course;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\RegisteredStudent;

class DashboardController extends Controller
{
    public function index()
    {
        $registered_students = RegisteredStudent::where('student_id', Auth::user()->id)->get();
        return view('student.dashboard.index', compact('registered_students'));
    }
}
