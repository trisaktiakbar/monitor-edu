<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function show(Request $req)
    {
        $admin = User::where('role', 'admin')->where('username', $req->route('admin_username'))
            ->firstOrFail();
        return view('admin-teacher.shared.admins.show', compact('admin'));
    }
}
