<?php

namespace App\View\Components\AdminTeacher\Shared;

use App\Models\Course;
use App\Models\StudentClass;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{

    public function __construct() {}


    public function render(): View|Closure|string
    {
        $courses = Course::latest()->get();
        $student_classes = StudentClass::orderBy('class_name')->get();

        return view('components.admin-teacher.shared.sidebar', compact('courses', 'student_classes'));
    }
}
