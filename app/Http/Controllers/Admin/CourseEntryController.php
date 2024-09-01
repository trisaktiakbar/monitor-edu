<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CourseEntry;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;

class CourseEntryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
            'course_slug' => 'required',
        ]);

        $course = Course::where('slug', $request->course_slug)->firstOrFail();

        CourseEntry::create([
            'title' => $request->title,
            'course_id' => $course->id
        ]);

        return redirect()->route('admin.course.show', $course->slug);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
        ]);

        $course = Course::where('slug', $request->route('course_slug'))->first();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))->first();

        $course_entry->update([
            'title' => $request->title,
        ]);


        return redirect()->route('admin.course.show', $course->slug);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $course = Course::where('slug', $request->route('course_slug'))->first();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))->first();

        $course_entry->delete();


        return redirect()->route('admin.course.show', $course->slug);
    }
}
