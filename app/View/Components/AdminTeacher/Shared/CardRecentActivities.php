<?php

namespace App\View\Components\AdminTeacher\Shared;

use Closure;
use App\Models\RecentActivity;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class CardRecentActivities extends Component
{

    public function __construct() {}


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
            $recent_activities = RecentActivity::where('updated_by_id', '<>', Auth::user()->id)->latest()->get();
        }



        return view('components.admin-teacher.shared.card-recent-activities', compact('recent_activities'));
    }
}
