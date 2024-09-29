<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $req)
    {
        $notifications = RecentActivity::where(function ($query) {
            $query
                ->whereHas('studentClass')
                ->orwhereHas('course', function ($query) {
                    $query->where('teacher_id', Auth::user()->id);
                })
                ->orwhereHas('courseEntry.course', function ($query) {
                    $query->where('teacher_id', Auth::user()->id);
                })
                ->orWhereHas('contentEntry.courseEntry.course', function ($query) {
                    $query->where('teacher_id', Auth::user()->id);
                })
                ->orWhereHas('contentDiscussion.contentEntry.courseEntry.course', function ($query) {
                    $query->where('teacher_id', Auth::user()->id);
                })
                ->orWhereHas('contentDiscussionReply.contentDiscussion.contentEntry.courseEntry.course', function ($query) {
                    $query->where('teacher_id', Auth::user()->id);
                })
                ->orWhereHas('student')
                ->orWhereHas('teacher');
        })->where('updated_by_id', '<>', Auth::user()->id)->latest()->get();

        return view('admin-teacher.shared.notification.index', compact('notifications'));
    }
}
