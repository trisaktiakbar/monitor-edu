<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\Course;
use App\Models\CourseEntry;
use Illuminate\Support\Arr;
use App\Models\ContentEntry;
use Illuminate\Http\Request;
use App\Models\StudentSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentSubmissionFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class StudentSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();


        $course->num_tasks = 0;
        $course->num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $course->num_tasks++;
                } else {
                    $course->num_modules++;
                }
            }
        }

        return view('student.courses.content-entry.submission.index', compact(
            'course',
            'course_entry',
            'content_entry'
        ));
    }

    public function edit(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();
        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where("student_id", Auth::user()->id)
            ->firstOrFail();


        $course->num_tasks = 0;
        $course->num_modules = 0;

        foreach ($course->courseEntry as $courseEntry) {
            foreach ($courseEntry->contentEntry as $contentEntry) {
                if ($contentEntry->enable_submission) {
                    $course->num_tasks++;
                } else {
                    $course->num_modules++;
                }
            }
        }

        return view('student.courses.content-entry.submission.edit', compact(
            'course',
            'course_entry',
            'content_entry',
            'student_submission'
        ));
    }

    public function store(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission =  StudentSubmission::updateOrCreate([
            'student_id' => Auth::user()->id,
            'content_entry_id' => $content_entry->id,
        ], [
            'student_id' => Auth::user()->id,
            'content_entry_id' => $content_entry->id,
            'submission_status' => 'submitted',
            'submission_time' => Carbon::now(),
            'submission_description' => $request->submission_description,
            'last_updated' => Carbon::now(),
        ]);

        $files = $request->input('files');

        if (is_string($files)) {
            $files = json_decode($files, true);
        }

        foreach ($files as $file) {
            $filePath = 'public/temp/course/student-submission/' . $file["filename"];


            if (Storage::exists($filePath)) {

                Storage::move($filePath, 'public/course/student-submission/' . $file["filename"]);

                $file_ext = explode('.', $file["filename"]);
                $file_ext = Arr::last($file_ext);

                StudentSubmissionFile::create([
                    'student_submission_id' => $student_submission->id,
                    'filename' => $file["filename"],
                    'file_ext' => $file_ext,
                    'file_display_name' => $file["file_display_name"],
                ]);
            }
        }

        return redirect()->route('student.courses.course-entry.content-entry.show', [$course->slug, $course_entry->slug, $content_entry->slug]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', Auth::user()->id)->firstOrFail();
        $student_submission->delete();
        return redirect()->back();
    }

    public function update(Request $request): RedirectResponse
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', Auth::user()->id)->firstOrFail();

        $student_submission->update([
            'submission_description' => $request->submission_description,
            'last_updated' => Carbon::now(),
        ]);

        return redirect()->route('student.courses.course-entry.content-entry.show', [$course->slug, $course_entry->slug, $content_entry->slug]);
    }

    public function uploadFile(Request $request)
    {
        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', Auth::user()->id)->firstOrFail();

        $files = $request->input('uploaded_files');

        if (is_string($files)) {
            $files = json_decode($files, true);
        }

        foreach ($files as $file) {
            $filePath = 'public/temp/course/student-submission/' . $file["filename"];

            if (Storage::exists($filePath)) {

                Storage::move($filePath, 'public/course/student-submission/' . $file["filename"]);

                $file_ext = explode('.', $file["filename"]);
                $file_ext = Arr::last($file_ext);

                StudentSubmissionFile::create([
                    'student_submission_id' => $student_submission->id,
                    'filename' => $file["filename"],
                    'file_ext' => $file_ext,
                    'file_display_name' => $file["file_display_name"],
                ]);
            }
        }

        return redirect()->back();
    }

    public function deleteFile(Request $request)
    {
        $filename = $request->input('deleted_file');
        $filePath = 'public/temp/course/student-submission' . $filename;

        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();
        $course_entry = CourseEntry::where('slug', $request->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $request->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $student_submission = StudentSubmission::where('content_entry_id', $content_entry->id)
            ->where('student_id', Auth::user()->id)->firstOrFail();

        $student_submission_file = StudentSubmissionFile::where('filename', $filename)
            ->where('student_submission_id', $student_submission->id)
            ->firstOrFail();

        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        $student_submission_file->delete();

        return redirect()->back();
    }
}
