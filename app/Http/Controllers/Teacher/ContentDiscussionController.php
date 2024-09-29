<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Course;
use App\Models\CourseEntry;
use App\Models\ContentEntry;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\RecentActivity;
use App\Models\ContentDiscussion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ContentDiscussionController extends Controller
{
    public function store(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();

        $req->validate([
            'discussion_text' => ['required', 'string'],
            'discussion_subject' => ['required', 'string', 'max:255']
        ]);

        $content_discussion = ContentDiscussion::create([
            'sent_by_id' => Auth::user()->id,
            'content_entry_id' => $content_entry->id,
            'discussion_text' => $req->discussion_text,
            'discussion_subject' => $req->discussion_subject
        ]);

        RecentActivity::create([
            'updated_by_id' => Auth::user()->id,
            'action' => 'insert',
            'content_discussion_id' => $content_discussion->id
        ]);

        return redirect()->back();
    }

    public function destroy(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->route('student_class_slug'))->firstOrFail();
        $course = Course::where('slug', $req->route('course_slug'))
            ->where('student_class_id', $student_class->id)
            ->where('teacher_id', Auth::user()->id)
            ->firstOrFail();
        $course_entry = CourseEntry::where('slug', $req->route('course_entry_slug'))
            ->where('course_id', $course->id)
            ->firstOrFail();
        $content_entry = ContentEntry::where('slug', $req->route('content_entry_slug'))
            ->where('course_entry_id', $course_entry->id)
            ->firstOrFail();
        $content_discussion = ContentDiscussion::where('id', $req->route('content_discussion_id'))
            ->where('sent_by_id', Auth::user()->id)
            ->firstOrFail();

        $content_discussion->delete();


        return redirect()->back();
    }
}
