<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class MessagingController extends Controller
{
    public function index(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $students = User::where('role', 'student')->where('student_class_id', $student_class->id)->orderBy('first_name')->get();
        return view('admin-teacher.shared.messaging.index', compact('student_class', 'students'));
    }

    public function send(Request $request)
    {
        $student_class = StudentClass::where('slug', $request->route('student_class_slug'))->firstOrFail();
        $message_template = $request->message_template;
        if ($request->students) {
            foreach ($request->students as $student_username) {
                $student = User::where('role', 'student')->where('student_class_id', $student_class->id)->where('username', $student_username)->firstOrFail();
                $message = str_replace([
                    "{nama_orang_tua_siswa}",
                    "{nama_siswa}",
                    "{nis_siswa}",
                    "{nisn_siswa}",
                    "{kelas_siswa}",
                    "{tautan_laporan_hasil_studi}"
                ], [
                    $student->parent_name,
                    $student->first_name . " " . $student->last_name,
                    $student->nis,
                    $student->nisn,
                    $student->studentClass->class_name,
                    "https://monitoredusystem.com/study-result?id=" . Crypt::encrypt($student->nis),
                ], $message_template);
                $curl = curl_init();



                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://api.fonnte.com/send',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => array(
                        'target' => $student->parent_phone_number,
                        'message' => $message,

                        'delay' => '2',
                        'countryCode' => '62',
                    ),
                    CURLOPT_HTTPHEADER => array(
                        'Authorization: bCaiBK853pCggxr8nLQd'
                    ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);

                dd($response);
            }
        }

        return redirect()->back()->with("status", "success");
        // return redirect()->back()->with("status", $response);
    }
}
