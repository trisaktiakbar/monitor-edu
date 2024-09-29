<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecentActivityController extends Controller
{
    public function index(Request $req)
    {
        return view('admin-teacher.shared.recent-activities.index');
    }
}
