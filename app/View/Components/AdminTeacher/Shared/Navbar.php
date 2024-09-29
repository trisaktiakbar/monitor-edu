<?php

namespace App\View\Components\AdminTeacher\Shared;

use Closure;
use App\Models\RecentActivity;
use Illuminate\View\Component;
use App\Models\SeenNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class Navbar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        if (Auth::user()->role === 'teacher') {
            $recent_activities = RecentActivity::where(function ($query) {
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
        } else {
            $recent_activities = RecentActivity::latest()->get();
        }

        $seen_notifications = SeenNotification::where('seen_by_id', Auth::user()->id)->get();

        return view('components.admin-teacher.shared.navbar', compact('recent_activities', 'seen_notifications'));
    }
}
