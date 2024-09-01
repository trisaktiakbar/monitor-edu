<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use App\Models\RegisteredStudent;

class RegisteredStudentController extends Controller
{


    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'username' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();
        $course = Course::where('slug', $request->route('course_slug'))->first();

        RegisteredStudent::updateOrCreate([
            'course_id' => $course->id,
            'student_id' => $user->id,
        ], [
            'course_id' => $course->id,
            'student_id' => $user->id,
        ]);

        return redirect()->route('admin.course.show', $course->slug);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = User::where('username', $request->username)->first();
        $registered_user = RegisteredStudent::where('student_id', $user->id)->first();

        $registered_user->delete();

        $course = Course::where('slug', $request->route('course_slug'))->first();

        return redirect()->route('admin.course.show', $course->slug);
    }
}
