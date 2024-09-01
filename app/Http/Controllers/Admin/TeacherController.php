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

class TeacherController extends Controller
{
    public function index(): View
    {
        return view('admin.teachers.index');
    }

    public function create(): View
    {
        return view('admin.teachers.create');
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
            'last_name' =>  $request->last_name,
            'gender' => $request->gender,
            'username' => Str::lower($request->username),
            'email' => Str::lower($request->email),
            'password' => Hash::make($request->password),
            'role' => 'teacher',
        ]);

        event(new Registered($user));

        return redirect()->route('admin.teachers');
    }

    public function edit(Request $request): View
    {
        $teacher = User::where('role', 'teacher')->where('username', $request->route('teacher_username'))->first();
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['string', 'max:255'],
            'gender' => ['required', 'string'],
            'email' => ['string', 'email', 'max:255'],
        ]);

        $teacher = User::where('role', 'teacher')->where('username', $request->route('teacher_username'))->first();

        if ($teacher->username != Str::lower($request->username)) {
            $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            ]);
        }

        $teacher->update([
            'first_name' => $request->first_name,
            'last_name' =>  $request->last_name,
            'gender' => $request->gender,
            'username' => Str::lower($request->username),
            'email' => Str::lower($request->email),
        ]);

        return redirect()->route('admin.teachers');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $teacher = User::where('username', $request->route('teacher_username'));
        $teacher->delete();
        return redirect()->route('admin.teachers');
    }
}
