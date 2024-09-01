<?php

namespace App\View\Components\Admin;

use Closure;
use App\Models\User;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class TableStudents extends Component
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
        $students = User::where('role', "=", "student")->orderBy('first_name')->get();

        return view('components.admin.table-students', compact('students'));
    }
}
