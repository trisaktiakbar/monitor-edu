<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Maatwebsite\Excel\Concerns\ToCollection;

class StudentImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {

        foreach ($collection as $index => $item) {
            if ($index > 0) {
                $data['nis'] = strval($item[1]);
                $data['nis'] = str_replace('.', '', $data['nis']);

                $data['nisn'] = strval($item[2]);

                $last_space = strrpos($item[3], ' ');
                if ($last_space !== false) {
                    $data['first_name'] = substr($item[3], 0, $last_space);
                    $data['last_name'] = substr($item[3], $last_space + 1);
                } else {
                    $data['first_name'] = $item[3];
                    $data['last_name'] = '';
                }

                $data['birth_place'] = explode(",", $item[4])[0];

                $data['birth_date'] = isset(explode(",", $item[4])[1]) ? trim(explode(",", $item[4])[1]) : null;

                if ($data['birth_date']) {
                    $tanggal = explode(' ', $data['birth_date'])[0];

                    $bulan = explode(' ', $data['birth_date'])[1];

                    if ($bulan === 'Januari' || $bulan === 'January') {
                        $bulan = '01';
                    } else if ($bulan === 'Februari' || $bulan === 'February') {
                        $bulan = '02';
                    } else if ($bulan === 'Maret' || $bulan === 'March') {
                        $bulan = '03';
                    } else if ($bulan === 'April') {
                        $bulan = '04';
                    } else if ($bulan === 'Mei' || $bulan === 'May') {
                        $bulan = '05';
                    } else if ($bulan === 'Juni' || $bulan === 'June') {
                        $bulan = '06';
                    } else if ($bulan === 'Juli' || $bulan === 'July') {
                        $bulan = '07';
                    } else if ($bulan === 'Agustus' || $bulan === 'August') {
                        $bulan = '08';
                    } else if ($bulan === 'September') {
                        $bulan = '09';
                    } else if ($bulan === 'Oktober' || $bulan === 'October') {
                        $bulan = '10';
                    } else if ($bulan === 'November') {
                        $bulan = '11';
                    } else if ($bulan === 'Desember' || $bulan === 'December') {
                        $bulan = '12';
                    }

                    $tahun = explode(' ', $data['birth_date'])[2];

                    $data['birth_date'] = $tanggal . '-' . $bulan . '-' . $tahun;
                    $data['birth_date'] = Carbon::createFromFormat('d-m-Y', $data['birth_date'])->format('Y-m-d');
                }

                $data['student_class_id'] = StudentClass::updateOrCreate(
                    [
                        'class_name' => $item[5],
                    ],
                    [
                        'class_name' => $item[5],
                    ]
                );

                $data['student_class_id'] = $data['student_class_id']->id;

                $data['religion'] = Str::upper($item[6]);
                $data['parent_name'] = $item[7];
                $data['parent_job'] = $item[8];
                $data['parent_phone_number'] = strval($item[9]);
                $data['address'] = strval($item[10]);

                $user = User::updateOrCreate([
                    'username' => Str::lower($data['nis']),
                ], [
                    'nis' => $data['nis'],
                    'nisn' => $data['nisn'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'birth_place' => $data['birth_place'],
                    'birth_date' => $data['birth_date'],
                    'student_class_id' => $data['student_class_id'],
                    'religion' => $data['religion'],
                    'parent_name' => $data['parent_name'],
                    'parent_job' => $data['parent_job'],
                    'parent_phone_number' => $data['parent_phone_number'],
                    'address' => $data['address'],
                    'username' => Str::lower($data['nis']),
                    'password' => Hash::make($data['nis']),
                    'role' => 'student',
                ]);

                event(new Registered($user));
            }
        }
    }
}
