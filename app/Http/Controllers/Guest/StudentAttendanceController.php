<?php

namespace App\Http\Controllers\Guest;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\StudentAttendance;
use App\Http\Controllers\Controller;

class StudentAttendanceController extends Controller
{
    public function getStudentAttendances()
    {
        $stundent_attendances = StudentAttendance::get();

        return response()->json($stundent_attendances);
    }

    public function getStudentAttendanceById(Request $req)
    {
        $stundent_attendance = StudentAttendance::where('id', $req->route('id'))->firstOrFail();

        return response()->json($stundent_attendance);
    }

    public function updateStudentAttendanceById(Request $req)
    {
        $student = User::where('role', 'student')->where('id', $req->route('id'))->firstOrFail();

        StudentAttendance::updateOrCreate(
            [
                'student_id' => $req->route('id'),
            ],
            [
                'student_id' => $req->route('id'),
                'status' => $req->status
            ]
        );
    }
}
