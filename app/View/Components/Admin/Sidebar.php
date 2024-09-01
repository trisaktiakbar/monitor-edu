<?php

namespace App\View\Components\Admin;

use App\Models\Course;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{

    public function __construct() {}


    public function render(): View|Closure|string
    {
        $courses = Course::latest()->get();
        return view('components.admin.sidebar', compact('courses'));
    }
}
