<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('admin.students.index');
    }

    public function create(): View
    {
        $classes = Course::latest()->get();
        return view('admin.students.create', compact('classes'));
    }

    public function edit(Request $request): View
    {
        $student = User::where('role', 'student')->where('username', $request->route('student_username'))->first();
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['string', 'max:255'],
            'gender' => ['required', 'string'],
            'email' => ['string', 'email', 'max:255'],
        ]);

        $student = User::where('role', 'student')->where('username', $request->route('student_username'))->first();

        if ($student->username != Str::lower($request->username)) {
            $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            ]);
        }

        $student->update([
            'first_name' => $request->first_name,
            'last_name' =>  $request->last_name,
            'gender' => $request->gender,
            'username' => Str::lower($request->username),
            'email' => Str::lower($request->email),
        ]);

        return redirect()->route('admin.students');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['string', 'max:255'],
            'gender' => ['required', 'string'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'email' => ['string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'username' => Str::lower($request->username),
            'email' => Str::lower($request->email),
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        event(new Registered($user));

        return redirect()->route('admin.students');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $student = User::where('username', $request->route('student_username'));
        $student->delete();
        return redirect()->route('admin.students');
    }
}
