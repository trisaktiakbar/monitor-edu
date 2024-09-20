<?php

namespace App\View\Components\AdminTeacher\Shared;

use App\Models\RecentActivity;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardRecentActivities extends Component
{

    public function __construct() {}


    public function render(): View|Closure|string
    {
        $recent_activities = RecentActivity::latest()->limit(6)->get();
        return view('components.admin-teacher.shared.card-recent-activities', compact('recent_activities'));
    }
}
