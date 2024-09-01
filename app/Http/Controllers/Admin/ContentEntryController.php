<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\ContentEntry;
use App\Models\CourseEntry;
use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ContentEntryController extends Controller
{
    public function create(Request $request)
    {
        $course_entry_slug = $request->route('course_entry_slug');
        $course_slug = $request->route('course_slug');

        $course = Course::where('slug', $course_slug)->firstOrFail();
        $course_entry = CourseEntry::where('slug', $course_entry_slug)->firstOrFail();

        return view('admin.course.content-entry.create', compact('course', 'course_entry'));
    }

    public function edit(Request $request)
    {
        $content_entry_slug = $request->route('content_entry_slug');
        $course_entry_slug = $request->route('course_entry_slug');
        $course_slug = $request->route('course_slug');

        $course = Course::where('slug', $course_slug)->firstOrFail();
        $course_entry = CourseEntry::where('slug', $course_entry_slug)->firstOrFail();
        $course_entry = ContentEntry::where('slug', $content_entry_slug)->firstOrFail();

        return view('admin.course.content-entry.edit', compact('course', 'course_entry'));
    }

    public function show(Request $request)
    {

        $content_entry = ContentEntry::where('slug', $request->content_entry_slug)->first();

        $num_tasks = 0;
        $num_modules = 0;

        return view('admin.course.content-entry.show', compact(
            'num_tasks',
            'num_modules',
            'content_entry'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required',
            'file' => 'file|max:1048576',
        ]);

        $course_slug = $request->route('course_slug');
        $course_entry_slug = $request->route('course_entry_slug');
        $course_entry = CourseEntry::where('slug', $course_entry_slug)->first();
        $file = null;
        $file_display_name = null;
        $file_ext = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file->storeAs('public/course/file-entry', $file->hashName());

            $file_display_name = $file->getClientOriginalName();
            $file = $file->hashName();

            $file_ext = explode('.', $file);
            $file_ext = Arr::last($file_ext);
        }

        ContentEntry::create([
            'course_entry_id' => $course_entry->id,
            'title' => $request->title,
            'description' => $request->description,
            'enable_submission' => $request->boolean('enable_submission'),
            'file' => $file,
            'file_ext' => $file_ext,
            'file_display_name' => $file_display_name,
            'deadline' => $request->boolean('enable_submission') ? Carbon::parse($request->deadline)->format('Y-m-d H:i:s') : null,
        ]);

        return redirect()->route('admin.course.show', $course_slug);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $course = Course::where('slug', $request->route('course_slug'))->first();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))->first();

        $content_entry->delete();

        return redirect()->route('admin.course.show', $course->slug);
    }
}
