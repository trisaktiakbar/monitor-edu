<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cctv;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

class CctvController extends Controller
{
    public function index()
    {
        $cctvs = Cctv::latest()->get();

        $student_attendances = StudentAttendance::latest()->get();

        return view('admin-teacher.shared.cctv.index', compact('cctvs', 'student_attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255']
        ]);

        Cctv::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.cctv');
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
}
