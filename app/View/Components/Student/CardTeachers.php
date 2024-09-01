<?php

namespace App\View\Components\Student;

use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardTeachers extends Component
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
        $teachers = User::where('role', 'teacher')->orderBy('first_name')->get();
        return view('components.student.card-teachers', compact('teachers'));
    }
}
