<?php

namespace App\View\Components\admin;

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
        $recent_activities = RecentActivity::latest()->get();
        $seen_notifications = SeenNotification::where('seen_by_id', Auth::user()->id)->get();

        return view('components.admin.navbar', compact('recent_activities', 'seen_notifications'));
    }
}
