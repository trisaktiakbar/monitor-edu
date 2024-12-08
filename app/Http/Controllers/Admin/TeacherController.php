<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Course;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class TeacherController extends Controller
{
    public function index(): View
    {
        return view('admin-teacher.shared.teachers.index');
    }

    public function create(): View
    {
        return view('admin-teacher.shared.teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'password' => ['required', 'min:8',  Rules\Password::defaults()],
            'password_confirmation' => ['required', 'same:password'],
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

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'teacher_id' => $user->id
        ]);

        return redirect()->route('admin.teachers');
    }

    public function edit(Request $request): View
    {
        $teacher = User::where('role', 'teacher')->where('username', $request->route('teacher_username'))->first();
        return view('admin-teacher.shared.teachers.edit', compact('teacher'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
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

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'update',
            'teacher_id' => $teacher->id
        ]);

        return redirect()->route('admin.teachers');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $teacher = User::where('username', $request->route('teacher_username'));
        $teacher->delete();
        return redirect()->route('admin.teachers');
    }

    public function show(Request $req): View
    {
        $teacher = User::where('role', 'teacher')->where('username', $req->route('teacher_username'))
            ->firstOrFail();
        return view('admin-teacher.shared.teachers.show', compact('teacher'));
    }
}
