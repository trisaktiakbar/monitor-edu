<?php

namespace App\Http\Controllers\Student;

use App\Models\ToDoList;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ToDoListController extends Controller
{
    public function index(): View
    {
        $to_do_lists = ToDoList::where('student_id', Auth::user()->id)
            ->orderBy('date')
            ->get()
            ->groupBy('date');
        return view('student.to-do-list.index', compact('to_do_lists'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'description' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'time' => ['required',  'date_format:H:i']
        ]);

        ToDoList::create([
            'student_id' => Auth::user()->id,
            'description' => $req->description,
            'date' => $req->date,
            'time' => $req->time,
            'status' => 'not_completed',
        ]);

        return redirect()->back();
    }

    public function destroy(Request $req)
    {
        $to_do_list = ToDoList::where('student_id', Auth::user()->id)->where('id', $req->route('to_do_list_id'))->firstOrFail();
        $to_do_list->delete();

        return redirect()->back();
    }

    public function update(Request $req)
    {

        $to_do_list = ToDoList::where('student_id', Auth::user()->id)->where('id', $req->id)->firstOrFail();
        $to_do_list->update([
            'status' => $req->status
        ]);

        return redirect()->back();
    }
}
