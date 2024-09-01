<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ContentEntry;
use App\Models\CourseEntry;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\LatestStudentAccess;
use App\Models\RecentActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Models\RegisteredStudent;
use App\Models\StudentClass;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::latest()->get();

        $course = Course::where('slug', $request->course_slug)->first();
        $recent_activities = RecentActivity::latest()->get();
        $student_classes = StudentClass::latest()->get();

        return view('admin.course.index', compact(
            'courses',
            'student_classes',
            'recent_activities'
        ));
    }

    public function create(Request $request): View
    {
        // $classes = Course::latest()->get();

        $teachers = User::where('role', "teacher")->orderBy('first_name')->get();
        $recent_activities = RecentActivity::latest()->get();

        return view('admin.course.create', compact(
            'teachers',
            'recent_activities',
            // 'classes'
        ));
    }

    public function edit(Request $request): View
    {
        // $classes = Course::latest()->get();

        $teachers = User::where('role', "teacher")->orderBy('first_name')->get();

        $course = Course::where('slug', $request->route('course_slug'))->first();

        $recent_activities = RecentActivity::latest()->get();

        return view('admin.course.edit', compact(
            // 'classes',
            'course',
            'teachers',
            'recent_activities'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'cover_image' => 'image|mimes:jpeg,jpg,png|max:5129',
            'title' => 'required',
            'teacher' => 'required',
            'academic_year' => 'required'
        ]);

        if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');
            $cover_image->storeAs('public/course/cover-image', $cover_image->hashName());
            $cover_image = $cover_image->hashName();
        } else {
            $cover_image = null;
        }

        Course::create([
            'cover_image' => $cover_image,
            'title' => $request->title,
            'description' => $request->description,
            'academic_year' => $request->academic_year,
            'teacher_id' => $request->teacher,
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'description' => 'menambahkan kelas <b>' . $request->title . '</b>',
            'redirect_link' => '/admin/dashboard',
        ]);

        return redirect()->route('admin.course');
    }

    public function update(Request $request): RedirectResponse
    {

        $course = Course::where('slug', $request->route('course_slug'))->firstOrFail();

        $request->validate([
            'cover_image' => 'image|mimes:jpeg,jpg,png|max:5120',
            'title' => 'required',
            'teacher' => 'required',
            'academic_year' => 'required'
        ]);

        if ($request->hasFile('cover_image')) {

            $cover_image = $request->file('cover_image');
            $cover_image->storeAs('public/course/cover-image', $cover_image->hashName());
            $cover_image = $cover_image->hashName();

            $old_cover_image_path = 'public/course/cover-image/' . $course->cover_image;

            if (Storage::exists($old_cover_image_path)) {
                Storage::delete($old_cover_image_path);
            }
        } else {
            $cover_image = $course->cover_image;
        }


        $course->update([
            'cover_image' => $cover_image,
            'title' => $request->title,
            'description' => $request->description,
            'academic_year' => $request->academic_year,
            'teacher_id' => $request->teacher,
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'description' => 'memperbarui kelas <b>' . $course->title . '</b>',
            'redirect_link' => '/admin/dashboard',
        ]);

        return redirect()->route('admin.course');
    }

    public function show(string $slug): View
    {
        // $classes = Course::latest()->get();
        $course = Course::where('slug', $slug)->firstOrFail();
        $students = User::where('role', 'student')->get();
        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $course_entries = CourseEntry::where('course_id', $course->id)->get();

        $registered_students = RegisteredStudent::where('course_id', $course->id)->get();

        $unregistered_students = DB::table('users')
            ->leftJoin('registered_students', function ($join) use ($course) {
                $join->on('users.id', '=', 'registered_students.student_id')
                    ->where('registered_students.course_id', '=', $course->id);
            })
            ->whereNull('registered_students.student_id')
            ->where('users.role', '=', 'student')
            ->select('users.*')
            ->orderBy('users.first_name')
            ->get();

        $num_tasks = 0;
        $num_modules = 0;

        foreach ($course_entries as $course_entry) {

            $content_entries = $course_entry->contentEntry;

            foreach ($content_entries as $content_entry) {
                if ($content_entry->enable_submission == true) {
                    $num_tasks++;
                } else {
                    $num_modules++;
                }
            }
        }

        return view(
            'admin.course.show',
            compact(
                // 'classes',
                'course',
                'num_tasks',
                'num_modules',
                'students',
                'registered_students',
                'unregistered_students',
                'latest_student_accesses'
            )
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        $course = Course::where('slug', $request->route('course_slug'))->first();

        Storage::delete('public/course/cover-image/' . $course->cover_image);

        $course->delete();

        return redirect()->route('admin.course');
    }
}
