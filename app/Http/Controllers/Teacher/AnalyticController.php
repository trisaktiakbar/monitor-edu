<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Http\Request;

class AnalyticController extends Controller
{
    //
    public function index(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->route('student_class_slug'))->firstOrFail();
        $courses = Course::where('student_class_id', $student_class->id)->get();

        $students = User::where('role', 'student')->where('student_class_id', $student_class->id)->get();

        // dd($students);

        $modulesTasksChartData = [
            'data' => [
                [
                    'name' => 'Modules',
                    'data' => [],
                ],
                [
                    'name' => 'Tasks',
                    'data' => [],
                ],
            ],
            'labels' => []
        ];

        $numberOfContentsChartData = [['value' => 0, 'name' => 'Modules'], ['value' => 0, 'name' => 'Tasks']];

        foreach ($courses as $course) {

            $numbersOfModules = 0;
            $numbersOfTasks = 0;

            foreach ($course->courseEntry as $courseEntry) {
                $numbersOfModules += $courseEntry->contentEntry->where('enable_submission', false)->count();
                $numbersOfTasks += $courseEntry->contentEntry->where('enable_submission', true)->count();
            }
            $numberOfContentsChartData[0]['value'] += $numbersOfModules;
            $numberOfContentsChartData[1]['value'] += $numbersOfTasks;

            $modulesTasksChartData['data'][0]['data'][] = $numbersOfModules;
            $modulesTasksChartData['data'][1]['data'][] = $numbersOfTasks;
            $modulesTasksChartData['labels'][] = $course->title;
        }

        $studentActivityPointsChartData = [
            'data' => [],
            'labels' => []
        ];

        $student_activity_points = $students->sortBy(function ($student) {
            return $student->first_name;
        })->sortByDesc(function ($student) {
            return $student->studentActivityPoint ? $student->studentActivityPoint->points : 0;
        });


        foreach ($student_activity_points as $student_activity_point) {
            $studentActivityPointsChartData['data'][] =  $student_activity_point->studentActivityPoint ? $student_activity_point->studentActivityPoint->points : 0;
            $studentActivityPointsChartData['labels'][] =  $student_activity_point->first_name . " " . $student_activity_point->last_name;
        }

        return view('admin-teacher.shared.analytics.index', compact(
            'modulesTasksChartData',
            'numberOfContentsChartData',
            'studentActivityPointsChartData',
            'student_class',
            'students'
        ));
    }
}
