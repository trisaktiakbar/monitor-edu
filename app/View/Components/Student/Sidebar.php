<?php

namespace App\View\Components\Student;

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
        $registered_students = RegisteredStudent::where('student_id', Auth::user()->id)->get();
        return view('components.student.sidebar', compact('registered_students'));
    }
}
