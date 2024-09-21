<?php

namespace App\Http\Controllers\Teacher;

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
        return view('admin-teacher.shared.profile.index', compact('profile'));
    }


    public function update(Request $request)
    {
        $profile = User::where('id', Auth::user()->id)->firstOrFail();

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'string'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone_number' => ['nullable', 'numeric', 'digits_between:8,15'],
            'birth_place' => ['nullable', 'string'],
            'nip' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string'],
            'username' => ['required', 'string'],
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

            $old_photo_path = 'public/profile/photo/' . $profile->photo;

            if (Storage::exists($old_photo_path)) {
                Storage::delete($old_photo_path);
            }
        } else if ($request->reset) {
            $old_photo_path = 'public/profile/photo/' . $profile->photo;

            if (Storage::exists($old_photo_path)) {
                Storage::delete($old_photo_path);
            }

            $photo = null;
        } else {
            $photo = $profile->photo;
        }

        $profile->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'address' => $request->address,
            'email' => Str::lower($request->email),
            'phone_number' => $request->phone_number,
            'username' => Str::lower($request->username),
            'nip' => Str::lower($request->nip),
            'photo' => $photo,
        ]);

        return redirect()->route('admin.profile')->with(['success' => true]);
    }
}
