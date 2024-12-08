<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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

        if ($request->students) {
            foreach ($request->students as $student_username) {
                $student = User::where('role', 'student')->where('student_class_id', $student_class->id)->where('username', $student_username)->firstOrFail();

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
                        'message' =>

                        "Kepada Yth. \n"
                            . "Bapak/Ibu \n"
                            . $student->parent_name . "\n" .

                            "Selaku orang tua dari siswa: \n" .
                            "Nama : " . Str::upper($student->first_name) . " " . Str::upper($student->last_name) . "\n" .
                            "NIS : " . $student->nis . "\n" .
                            "NISN : " . $student->nisn . "\n" .
                            "Kelas : " . $student_class->class_name . "\n\n" .

                            "Kami ingin menginformasikan bahwa kami telah memonitoring aktivitas dan perkembangan pembelajaran siswa tersebut sebagai bagian dari upaya kami untuk mendukung kemajuan akademik siswa. Untuk keterbukaan informasi akademik, berikut kami lampirkan tautan laporan aktivitas siswa yang bersangkutan dan tautan untuk memonitoring siswa di kelas " . $student_class->class_name . ".\n\n" .
                            "Tautan Laporan Akademik: \n" .
                            "https://monitoredusystem.com \n\n" .
                            "Tautan Monitoring Kelas: \n" .
                            "https://monitoredusystem.com \n\n" .

                            "Demikian yang dapat kami sampaikan, atas perhatiannya kami ucapkan terima kasih.\n\n" .
                            "Makassar, 9 Desember 2024 \n" .
                            "Admin SMKN 10 Makassar",
                        'delay' => '2',
                        'countryCode' => '62',
                    ),
                    CURLOPT_HTTPHEADER => array(
                        'Authorization: UHsR9JPRPEuxdWvVCXHj'
                    ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
                // echo $response;
            }
        }

        return redirect()->back();
    }
}
