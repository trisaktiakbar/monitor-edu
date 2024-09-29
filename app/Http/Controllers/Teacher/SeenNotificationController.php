<?php

namespace App\Http\Controllers\Teacher;

use App\Models\RecentActivity;
use App\Models\SeenNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SeenNotificationController extends Controller
{
    public function update()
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


        foreach ($notifications as $notification) {
            SeenNotification::updateOrCreate(
                [
                    'seen_by_id' => Auth::user()->id,
                    'recent_activity_id' => $notification->id
                ],
                [
                    'seen_by_id' => Auth::user()->id,
                    'recent_activity_id' => $notification->id
                ]
            );
        }
    }
}
