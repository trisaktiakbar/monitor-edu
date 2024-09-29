<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseEntry;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\ContentEntry;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Models\ContentEntryFile;
use App\Models\ContentDiscussion;
use App\Models\StudentSubmission;
use Illuminate\Support\Facades\DB;
use App\Models\LatestStudentAccess;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ContentEntryController extends Controller
{
    public function create(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();

        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $num_tasks = 0;
        $num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {

            $content_entries = $courseEntry->contentEntry;

            foreach ($content_entries as $content_entry) {
                if ($content_entry->enable_submission == true) {
                    $num_tasks++;
                } else {
                    $num_modules++;
                }
            }
        }

        $chart_data_students_by_gender = User::where('role', 'student')->where('student_class_id', $student_class->id)->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();
        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.content-entry.create', compact(
            'student_class',
            'course',
            'course_entry',
            'latest_student_accesses',
            'num_tasks',
            'num_modules',
            'chart_data_students_by_gender'
        ));
    }

    public function edit(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();

        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $num_tasks = 0;
        $num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $num_tasks++;
                } else {
                    $num_modules++;
                }
            }
        }

        $chart_data_students_by_gender = User::where('role', 'student')->where('student_class_id', $student_class->id)->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();
        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.content-entry.edit', compact(
            'student_class',
            'course',
            'course_entry',
            'latest_student_accesses',
            'content_entry',
            'num_modules',
            'num_tasks',
            'chart_data_students_by_gender'
        ));
    }

    public function show(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();

        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submissions = StudentSubmission::where('content_entry_id', $content_entry->id)->get();

        $content_discussions = ContentDiscussion::where('content_entry_id', $content_entry->id)->latest()->get();

        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $num_tasks = 0;
        $num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $num_tasks++;
                } else {
                    $num_modules++;
                }
            }
        }

        $chart_data_students_by_gender = User::where('role', 'student')->where('student_class_id', $student_class->id)->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();
        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.content-entry.show', compact(
            'student_class',
            'course',
            'course_entry',
            'content_entry',
            'latest_student_accesses',
            'num_tasks',
            'num_modules',
            'student_submissions',
            'content_discussions',
            'chart_data_students_by_gender'
        ));
    }

    public function store(Request $request)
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

        $request->validate([
            'title' => 'required',
        ]);

        $content_entry = ContentEntry::create([
            'course_entry_id' => $course_entry->id,
            'title' => $request->title,
            'description' => $request->description,
            'enable_submission' => $request->boolean('enable_submission'),
            'deadline' => $request->boolean('enable_submission') ? Carbon::parse($request->deadline)->format('Y-m-d H:i:s') : null,
        ]);

        $files = $request->input('files');

        if (is_string($files)) {
            $files = json_decode($files, true);
        }

        foreach ($files as $file) {
            $filePath = 'public/temp/course/content-entry/' . $file["filename"];


            if (Storage::exists($filePath)) {

                Storage::move($filePath, 'public/course/content-entry/' . $file["filename"]);

                $file_ext = explode('.', $file["filename"]);
                $file_ext = Arr::last($file_ext);

                ContentEntryFile::create([
                    'content_entry_id' => $content_entry->id,
                    'filename' => $file["filename"],
                    'file_ext' => $file_ext,
                    'file_display_name' => $file["file_display_name"],
                ]);
            }
        }

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'content_entry_id' => $content_entry->id
        ]);

        $course->touch();

        return response()->json(['success' =>  $files]);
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
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $content_entry->delete();

        $course->touch();

        return redirect()->route('teacher.courses.show', [$student_class->slug, $course->slug]);
    }

    public function update(Request $request)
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

        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $request->validate([
            'title' => 'required',
        ]);

        $content_entry->update([
            'title' => $request->title,
            'description' => $request->description,
            'enable_submission' => $request->boolean('enable_submission'),
            'deadline' => $request->boolean('enable_submission') ? Carbon::parse($request->deadline)->format('Y-m-d H:i:s') : null,
        ]);

        $course->touch();

        return redirect()->route('teacher.courses.course-entry.content-entry.show', [$student_class->slug, $course->slug, $course_entry->slug, $content_entry->slug]);
    }

    public function uploadFile(Request $request)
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
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $files = $request->input('uploaded_files');

        if (is_string($files)) {
            $files = json_decode($files, true);
        }

        foreach ($files as $file) {
            $filePath = 'public/temp/course/content-entry/' . $file["filename"];


            if (Storage::exists($filePath)) {

                Storage::move($filePath, 'public/course/content-entry/' . $file["filename"]);

                $file_ext = explode('.', $file["filename"]);
                $file_ext = Arr::last($file_ext);

                ContentEntryFile::create([
                    'content_entry_id' => $content_entry->id,
                    'filename' => $file["filename"],
                    'file_ext' => $file_ext,
                    'file_display_name' => $file["file_display_name"],
                ]);
            }
        }

        $course->touch();

        return redirect()->route('teacher.courses.course-entry.content-entry.edit', [$student_class->slug, $course->slug, $course_entry->slug, $content_entry->slug]);
    }

    public function deleteFile(Request $request)
    {
        $filename = $request->input('deleted_file');
        $filePath = 'public/temp/course/content-entry/' . $filename;

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))
            ->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();

        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $content_entry_file = ContentEntryFile::where('filename', $filename)
            ->where('content_entry_id', $content_entry->id)
            ->firstOrFail();

        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        $content_entry_file->delete();

        $course->touch();

        return redirect()->route('teacher.courses.course-entry.content-entry.edit', [$student_class->slug, $course->slug, $course_entry->slug, $content_entry->slug]);
    }
}
