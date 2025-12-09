<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\StudentClass;
use Illuminate\Http\Request;

class CctvController extends Controller
{
    public function index()
    {
        $student_classes = StudentClass::get();

        return view('guest.cctv', compact('student_classes'));
    }
}
