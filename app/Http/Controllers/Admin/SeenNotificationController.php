<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Models\SeenNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SeenNotificationController extends Controller
{
    public function update()
    {
        $recent_activities = RecentActivity::get();

        foreach ($recent_activities as $recent_activity) {
            SeenNotification::updateOrCreate(
                [
                    'seen_by_id' => Auth::user()->id,
                    'recent_activity_id' => $recent_activity->id
                ],
                [
                    'seen_by_id' => Auth::user()->id,
                    'recent_activity_id' => $recent_activity->id
                ]
            );
        }
    }
}
