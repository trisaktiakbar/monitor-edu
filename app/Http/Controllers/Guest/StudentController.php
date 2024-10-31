<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function getAllStudents()
    {
        $students = User::where('role', 'student')->get();

        return response()->json($students);
    }

    public function getStudentById(Request $req)
    {
        $student = User::where('role', 'student')->where('id', $req->route('id'))->firstOrFail();

        return response()->json($student);
    }
}
