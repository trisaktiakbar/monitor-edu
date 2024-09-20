<?php

namespace App\View\Components\AdminTeacher\Shared;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HorizontalBarChart extends Component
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
        return view('components.admin-teacher.shared.horizontal-bar-chart');
    }
}
