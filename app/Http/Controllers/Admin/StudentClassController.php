<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentClass;
use Illuminate\Http\Request;

class StudentClassController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'class_name' => ['string', 'required', 'max:255']
        ]);

        StudentClass::create([
            'class_name' => $request->class_name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.course');
    }
}
