<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function index()
    {
        return view('admin-teacher.shared.change-password.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = User::where('id', Auth::user()->id)->firstOrFail();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Old password does not match']);
        }

        $new_password = Hash::make($request->new_password);
        Auth::user()->password = $new_password;

        $user->update([
            'password' => $new_password
        ]);

        return redirect()->back()->with('success', 'Password updated successfully');
    }
}
