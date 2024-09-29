<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\CourseEntry;
use App\Models\ContentEntry;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Models\ContentDiscussion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ContentDiscussionReply;

class ContentDiscussionReplyController extends Controller
{
    public function store(Request $req)
    {
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', Auth::user()->student_class_id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $content_discussion = ContentDiscussion::where('content_entry_id', $content_entry->id)
            ->where('id', $req->route('content_discussion_id'))
            ->firstOrFail();

        $req->validate([
            'discussion_reply_text' => ['required', 'string']
        ]);

        $content_discussion_reply = ContentDiscussionReply::create([
            'replied_by_id' => Auth::user()->id,
            'content_discussion_id' => $content_discussion->id,
            'discussion_reply_text' => $req->discussion_reply_text
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'content_discussion_reply_id' => $content_discussion_reply->id
        ]);

        return redirect()->back();
    }

    public function destroy(Request $req)
    {
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', Auth::user()->student_class_id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $content_discussion = ContentDiscussion::where('content_entry_id', $content_entry->id)
            ->where('id', $req->route('content_discussion_id'))
            ->firstOrFail();

        $content_discussion_reply = ContentDiscussionReply::where('content_discussion_id', $content_discussion->id)
            ->where('id', $req->route('content_discussion_reply_id'))
            ->where('replied_by_id', Auth::user()->id)
            ->firstOrFail();

        $content_discussion_reply->delete();

        return redirect()->back();
    }
}
