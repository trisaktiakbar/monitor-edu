<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Cctv;
use App\Models\Course;
use GuzzleHttp\Client;
use App\Models\Detects;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Models\StudentAttendance;
use App\Http\Controllers\Controller;
use App\Models\CourseDayTime;
use Illuminate\Support\Facades\Http;

class CctvController extends Controller
{
    public function index(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->student_class_slug)->firstOrFail();
        $cctvs = Cctv::where('student_class_id', $student_class->id)->latest()->get();

        $date = $req->date;

        $student_attendances = StudentAttendance::query();

        // if ($req->tanggal) {
        //     $student_attendances = $student_attendances->whereDate('created_at', $req->tanggal);
        // }
        // if ($req->mata_pelajaran) {
        //     $student_attendances = $student_attendances->where('mata_pelajaran', $req->mata_pelajaran);
        // }
        // if ($req->kelas) {
        //     $student_attendances = $student_attendances->where('kelas', $req->kelas);
        // }

        $student_attendances = $student_attendances->whereBetween('datetime', [Carbon::parse($req->date)->startOfDay(), Carbon::parse($req->date)->endOfDay()])->get();

        $jumlah_hadir =  0;
        $jumlah_alpha =  0;

        $day = NULL;
        $course_day_times = [];

        if ($req->date) {
            $day = Carbon::parse($req->date)->format('l');

            $course_day_times = CourseDayTime::where('day', $day)->get();
        }

        return view('admin-teacher.shared.cctv.index', compact(
            'cctvs',
            'student_class',
            'student_attendances',
            'day',
            'course_day_times',
            'date'
        ));
    }

    public function store(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->student_class_slug)->firstOrFail();

        $req->validate([
            'cctv_name' => ['required', 'string', 'max:255'],
            'cctv_source' => ['required', 'string', 'max:255']
        ]);

        Cctv::create([
            'student_class_id' => $student_class->id,
            'name' => $req->cctv_name,
            'source' => $req->cctv_source,
        ]);

        return redirect()->route('admin.cctv', $student_class->slug);
    }
    public function showStream()
    {
        $client = new Client();
        $response = $client->get('http://127.0.0.1:8000//api/video-stream/', [
            'stream' => true,
            'headers' => [
                'Accept' => 'multipart/x-mixed-replace; boundary=frame',
            ],
        ]);

        return response($response->getBody(), 200)
            ->header('Content-Type', 'multipart/x-mixed-replace; boundary=frame');
    }

    public function destroy(Request $req)
    {
        $student_class = StudentClass::where('slug', $req->student_class_slug)->firstOrFail();

        $cctv = Cctv::where('student_class_id', $student_class->id)->where('id', $req->cctv_id)->firstOrFail();
        $cctv->delete();

        return redirect()->route('admin.cctv', $student_class->slug);
    }
}
