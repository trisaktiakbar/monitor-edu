<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentClassController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'class_name' => ['string', 'required', 'max:255'],
            'description' => ['max:255']
        ]);

        $student_class = StudentClass::create([
            'class_name' => $request->class_name,
            'description' => $request->description,
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'student_class_id' => $student_class->id
        ]);

        return redirect()->route('admin.students');
    }
    public function update(Request $request)
    {

        $request->validate([
            'class_name' => ['required', 'string',  'max:255'],
        ]);

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $description = $student_class->description;

        if (isset($request['description'])) {
            $request->validate([
                'description' => ['max:255']
            ]);

            $description = $request['description'];
        }

        $student_class->update([
            'class_name' => $request->class_name,
            'description' => $description,
        ]);

        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $student_class->delete();

        return redirect()->route('admin.students');
    }
}
