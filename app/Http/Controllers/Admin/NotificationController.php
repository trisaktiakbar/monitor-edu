<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $req)
    {
        $notifications = RecentActivity::latest()->where('updated_by_id', '<>', Auth::user()->id)->get();
        return view('admin-teacher.shared.notification.index', compact('notifications'));
    }
}
