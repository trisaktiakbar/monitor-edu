<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\RecentActivity;

class DashboardController extends Controller
{
    public function index()
    {
        $registeredStudentsCount = DB::table('registered_students')
            ->join('courses', 'registered_students.course_id', '=', 'courses.id')
            ->join('users', 'registered_students.student_id', '=', 'users.id')
            ->where('users.role', '=', 'student')
            ->select('courses.title', DB::raw('COUNT(registered_students.student_id) as student_count'))
            ->groupBy('courses.title')
            ->get();

        $course_title_labels = [];
        $students_count = [];

        foreach ($registeredStudentsCount as $record) {
            $course_title_labels[] = $record->title;
            $students_count[] = $record->student_count;
        }

        $course = Course::latest()->get();
        $students = User::where('role', 'student')->get();

        $recent_activities = RecentActivity::latest()->get();

        $teachers = User::where('role', 'teacher')->get();

        return view('admin.dashboard.index', compact(
            'course',
            'students',
            'course_title_labels',
            'students_count',
            'recent_activities',
            'teachers'
        ));
    }
}
