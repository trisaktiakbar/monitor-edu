<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Course;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Imports\StudentImport;
use App\Models\RecentActivity;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Exports\StudentStudyResultsExport;

class StudentController extends Controller
{
    public function index(): View
    {
        $student_classes = StudentClass::orderBy('class_name')->get();
        return view('admin-teacher.shared.students.index', compact('student_classes'));
    }

    public function create(): View
    {
        $student_classes = StudentClass::orderBy('class_name')->get();
        return view('admin-teacher.shared.students.create', compact('student_classes'));
    }

    public function edit(Request $request): View
    {
        $student = User::where('role', 'student')->where('username', $request->route('student_username'))->first();
        return view('admin-teacher.shared.students.edit', compact('student'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'nis' => ['required', 'string', 'max:255'],
            'nisn' => ['nullable', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_phone_number' => ['nullable', 'string', 'max:255'],
        ]);

        $student = User::where('role', 'student')->where('username', $request->route('student_username'))->first();

        if ($student->username != Str::lower($request->username)) {
            $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            ]);
        }

        $student->update([
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'first_name' => $request->first_name,
            'last_name' =>  $request->last_name,
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
            'email' => Str::lower($request->email),
            'parent_name' => $request->parent_name,
            'parent_phone_number' => $request->parent_phone_number,
            'username' => Str::lower($request->username),
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'update',
            'student_id' => $student->id
        ]);

        return redirect()->route('admin.students');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nis' => ['required', 'string', 'max:255'],
            'nisn' => ['nullable', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'max:255'],
            'student_class' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'max:255'],
            'email' => ['nullable', 'max:255'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_phone_number' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'min:8',  Rules\Password::defaults()],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        $student_class = StudentClass::where('slug', $request->student_class)->firstOrFail();

        $user = User::create([
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
            'email' => Str::lower($request->email),
            'parent_name' => $request->parent_name,
            'parent_phone_number' => $request->parent_phone_number,
            'username' => Str::lower($request->username),
            'password' => Hash::make($request->password),
            'role' => 'student',
            'student_class_id' => $student_class->id,
        ]);

        event(new Registered($user));

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'student_id' => $user->id
        ]);

        return redirect()->route('admin.students');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $student = User::where('username', $request->route('student_username'));
        $student->delete();
        return redirect()->route('admin.students');
    }

    public function show(Request $req): View
    {
        $student = User::where('role', 'student')->where('username', $req->route('student_username'))
            ->firstOrFail();
        return view('admin-teacher.shared.students.show', compact('student'));
    }

    public function importStudents(Request $req)
    {
        Excel::import(new StudentImport, $req->file('excel-file'));

        return redirect()->back();
    }

    public function exportStudentStudyResults(Request $request)
    {
        $student_username = $request->route('student_username');
        $filename = $student_username . '.xlsx';

        return Excel::download(new StudentStudyResultsExport(['student_username' => $student_username]), $filename);
    }
}
