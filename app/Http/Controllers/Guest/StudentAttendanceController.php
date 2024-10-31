<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;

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
}
