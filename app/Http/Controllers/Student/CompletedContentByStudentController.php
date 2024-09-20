<?php

namespace App\Http\Controllers\Student;

use App\Models\ContentEntry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\CompletedContentByStudent;

class CompletedContentByStudentController extends Controller
{
    public function update(Request $req)
    {
        $req->validate([
            'slug' => ['required', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $content_entry = ContentEntry::where('slug', $req->slug)->firstOrFail();

        if ($req->status) {
            CompletedContentByStudent::updateOrCreate(
                [
                    'content_entry_id' => $content_entry->id,
                    'student_id' => Auth::user()->id
                ],
                [
                    'content_entry_id' => $content_entry->id,
                    'student_id' => Auth::user()->id
                ]
            );
        } else {
            CompletedContentByStudent::where('content_entry_id', $content_entry->id)->where('student_id', Auth::user()->id)->delete();
        }

        return response()->json(['success' =>  'coba']);
    }
}
