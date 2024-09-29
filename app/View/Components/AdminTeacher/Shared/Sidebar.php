<?php

namespace App\View\Components\AdminTeacher\Shared;

use Closure;
use App\Models\Course;
use App\Models\StudentClass;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{

    public function __construct() {}


    public function render(): View|Closure|string
    {
        if (Auth::user()->role === 'teacher') {
            $courses = Course::where('teacher_id', Auth::user()->id)->latest()->get();
        } else {
            $courses = Course::latest()->get();
        }
        $student_classes = StudentClass::orderBy('class_name')->get();

        return view('components.admin-teacher.shared.sidebar', compact('courses', 'student_classes'));
    }
}
