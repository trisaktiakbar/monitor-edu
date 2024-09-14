<?php

namespace App\View\Components\Student;

use App\Models\Course;
use Closure;
use Illuminate\View\Component;
use App\Models\RegisteredStudent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $courses = Course::where('student_class_id', Auth::user()->student_class_id)->get();
        return view('components.student.sidebar', compact('courses'));
    }
}
