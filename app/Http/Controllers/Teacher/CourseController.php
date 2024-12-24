<?php

namespace App\Http\Controllers\Teacher;

use App\Exports\StudentsStudyResultsByCourseExport;
use App\Models\User;
use App\Models\Course;
use Illuminate\View\View;
use App\Models\CourseEntry;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use Illuminate\Support\Facades\DB;
use App\Models\LatestStudentAccess;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::where('teacher_id', Auth::user()->id)->latest()->get();

        $recent_activities = RecentActivity::latest()->get();

        if ($request->get('class')) {
            $student_classes = StudentClass::orderBy('id')->where('slug', $request->get('class'))->get();
        } else {
            $student_classes = StudentClass::orderBy('id')->get();
        }

        $chart_data_students_by_gender = User::where('role', 'student')->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();

        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.index', compact(
            'courses',
            'student_classes',
            'recent_activities',
            'chart_data_students_by_gender'
        ));
    }

    public function create(Request $request): View
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $teachers = User::where('role', "teacher")->orderBy('first_name')->get();

        $chart_data_students_by_gender = User::where('role', 'student')->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->where('gender', '<>', null)->get();

        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.create', compact(
            'teachers',
            'student_class',
            'chart_data_students_by_gender'
        ));
    }

    public function edit(Request $request): View
    {
        $teachers = User::where('role', "teacher")->orderBy('first_name')->get();

        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('teacher_id', Auth::user()->id)
            ->where('student_class_id', $student_class->id)
            ->firstOrFail();

        $recent_activities = RecentActivity::latest()->get();

        $chart_data_students_by_gender = User::where('role', 'student')->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();

        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view('admin-teacher.shared.courses.edit', compact(
            'course',
            'teachers',
            'recent_activities',
            'student_class',
            'chart_data_students_by_gender'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $request->validate([
            'cover_image' => 'image|mimes:jpeg,jpg,png|max:5129',
            'title' => 'required',
            // 'teacher' => 'required',
            'academic_year' => 'required'
        ]);

        if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');
            $cover_image->storeAs('public/course/cover-image', $cover_image->hashName());
            $cover_image = $cover_image->hashName();
        } else {
            $cover_image = null;
        }

        $course = Course::create([
            'cover_image' => $cover_image,
            'title' => $request->title,
            'description' => $request->description,
            'academic_year' => $request->academic_year,
            'teacher_id' => Auth::user()->id,
            'student_class_id' => $student_class->id,
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'course_id' => $course->id
        ]);

        return redirect()->route('teacher.courses');
    }

    public function update(Request $request): RedirectResponse
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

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
            'action' => 'update',
            'course_id' => $course->id
        ]);

        return redirect()->route('teacher.courses.show', [$student_class->slug, $course->slug]);
    }

    public function show(Request $request): View
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $students = User::where('role', 'student')->where('student_class_id', $student_class->id)->orderBy('first_name')->get();
        $latest_student_accesses = LatestStudentAccess::where('course_id', $course->id)->get();

        $course_entries = CourseEntry::where('course_id', $course->id)->get();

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

        $chart_data_students_by_gender = User::where('role', 'student')->where('student_class_id', $student_class->id)->select('gender', DB::raw('COUNT(*) as total'))->groupBy('gender')->get();
        $chart_data_students_by_gender = $chart_data_students_by_gender->map(function ($item) {
            return [
                'value' => $item->total,
                'name' =>  Str::of($item->gender)->ucfirst()
            ];
        })->toArray();

        return view(
            'admin-teacher.shared.courses.show',
            compact(
                'student_class',
                'course',
                'num_tasks',
                'num_modules',
                'students',
                'latest_student_accesses',
                'chart_data_students_by_gender'
            )
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        Storage::delete('public/course/cover-image/' . $course->cover_image);

        $course->delete();

        return redirect()->route('teacher.courses');
    }

    public function exportStudentsStudyResultsByCourse(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();

        $course = Course::where('slug', $request->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();

        $filename = $course->title . '.xlsx';

        return Excel::download(new StudentsStudyResultsByCourseExport(['course_slug' => $course->slug]), $filename);
    }
}
