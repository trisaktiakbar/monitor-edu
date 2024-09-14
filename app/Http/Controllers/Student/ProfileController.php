<?php

namespace App\Http\Controllers\Student;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = User::where('id', Auth::user()->id)->firstOrFail();
        return view('student.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = User::where('id', Auth::user()->id)->firstOrFail();

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['max:255'],
            'gender' => ['required', 'string'],
            'email' => ['string', 'email', 'max:255'],
        ]);

        if ($profile->username != Str::lower($request->username)) {
            $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            ]);
        }

        if ($request->hasFile('photo')) {

            $photo = $request->file('photo');
            $photo->storeAs('public/profile/photo', $photo->hashName());
            $photo = $photo->hashName();

            $old_photo_path = 'public/course/cover-image/' . $profile->photo;

            if (Storage::exists($old_photo_path)) {
                Storage::delete($old_photo_path);
            }
        } else {
            $photo = $profile->photo;
        }

        $profile->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'email' => Str::lower($request->email),
            'username' => Str::lower($request->username),
            'photo' => $photo,
        ]);

        return redirect()->route('admin.profile')->with(['success' => true]);
    }
}
