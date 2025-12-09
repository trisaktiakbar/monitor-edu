<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cctv;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $student_statistic = DB::table('users')
            ->join('student_classes', 'users.student_class_id', '=', 'student_classes.id')
            ->where('users.role', '=', 'student')
            ->select('student_classes.class_name', DB::raw('COUNT(users.id) as student_count'))
            ->groupBy('student_classes.class_name')
            ->get();

        $class_name_labels = [];
        $students_count = [];

        foreach ($student_statistic as $record) {
            $class_name_labels[] = $record->class_name;
            $students_count[] = $record->student_count;
        }

        $student_classes = StudentClass::latest()->get();
        $courses = Course::latest()->get();
        $students = User::where('role', 'student')->get();

        $students_last_seen = User::where('role', 'student')->where('last_seen', '<>', 'null')->get();

        $recent_activities = RecentActivity::latest()->get();

        $teachers = User::where('role', 'teacher')->get();

        $chart_data_students_by_gender = User::where('role', 'student')->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->where('gender', '<>', null)->get();

        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        $cctvs_count = Cctv::count();

        return view('admin-teacher.shared.dashboard.index', compact(
            'student_classes',
            'courses',
            'students',
            'students_last_seen',
            'class_name_labels',
            'students_count',
            'recent_activities',
            'teachers',
            'chart_data_students_by_gender',
            'cctvs_count'
        ));
    }
}
