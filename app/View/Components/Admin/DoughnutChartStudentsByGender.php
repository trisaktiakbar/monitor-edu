<?php

namespace App\View\Components\Admin;

use Closure;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;

class DoughnutChartStudentsByGender extends Component
{

    public function __construct() {}


    public function render(): View|Closure|string
    {
        $students_by_gender = DB::table('users')->select('gender', DB::raw('COUNT(*) as total'))->where('role', 'student')->groupBy('gender')->get();

        $students_by_gender = $students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        // dd($students_by_gender);
        return view('components.admin.doughnut-chart-students-by-gender', compact('students_by_gender'));
    }
}
