<?php

namespace App\Http\Controllers\Guest;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\StudentClass;
use Illuminate\Support\Facades\Crypt;

class StudyResultController extends Controller
{
    public function index(Request $request)
    {
        if (isset($request->id)) {
            $id = $request->id;
            $id = Crypt::decrypt($id);
        } else {
            $id = "";
        }

        $student = User::where('role', 'student')->where('nis', $id)->firstOrFail();
        $student_class = StudentClass::where('id', $student->studentClass->id)->firstOrFail();

        return view('guest.study-result', compact('student', 'student_class'));
    }
}
