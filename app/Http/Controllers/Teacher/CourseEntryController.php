<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use App\Models\CourseEntry;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class CourseEntryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
        ]);

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $course_entry = CourseEntry::create([
            'title' => $request->title,
            'course_id' => $course->id
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'course_entry_id' => $course_entry->id
        ]);

        $course->touch();

        return redirect()->route('teacher.courses.show', [$student_class->slug, $course->slug]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
        ]);

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();

        $course_entry->update([
            'title' => $request->title,
        ]);

        $course->touch();


        return redirect()->route('teacher.courses.show', [$student_class->slug, $course->slug]);
    }

    public function destroy(Request $request): RedirectResponse
    {

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))
            ->firstOrFail();
        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();



        $course_entry->delete();

        $course->touch();


        return redirect()->route('teacher.courses.show', [$student_class->slug, $course->slug]);
    }
}
