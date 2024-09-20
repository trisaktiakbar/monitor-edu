<?php

namespace App\View\Components\AdminTeacher\Shared;

use Closure;
use App\Models\User;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class TableTeachers extends Component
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
        $teachers = User::where('role', "=", "teacher")->orderBy('first_name')->get();

        return view('components.admin-teacher.shared.table-teachers', compact('teachers'));
    }
}
