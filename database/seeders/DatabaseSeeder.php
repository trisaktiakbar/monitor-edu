<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseEntry;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use App\Models\ContentEntry;
use App\Models\CourseDayTime;
use App\Models\StudentClass;
use Illuminate\Database\Seeder;
use App\Models\RegisteredStudent;
use App\Models\StudentSubmission;
use App\Models\StudentActivityPoint;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create("id_ID");

        User::create([
            'first_name' => 'HJ. MARZIDAH, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'marzidah',
            'password' => Hash::make('marzidah'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ASRIANI, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'asriani',
            'password' => Hash::make('asriani'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ADHE GLEDIS H, S.Pd., Gr.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'adhegledish',
            'password' => Hash::make('adhegledish'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ALAMSYAH AHMADI JAYA, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'alamsyahahmadijaya',
            'password' => Hash::make('alamsyahahmadijaya'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'AKMALUDDIN, S.Pd., M.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'akmaluddin',
            'password' => Hash::make('akmaluddin'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ALWANI DM, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'alwanidm',
            'password' => Hash::make('alwanidm'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'Rina',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'rina',
            'password' => Hash::make('rina'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'Ikram Andi Tanda, S.Pd',
            'last_name' => '',
            'gender' => 'male',
            'username' => 'ikramanditanda',
            'password' => Hash::make('ikramanditanda'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'MUHTAR, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'muhtar',
            'password' => Hash::make('muhtarmuhtar'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'MUH. ALIEF ANUGERAH KASIM, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'muhaliefanugerahkasim',
            'password' => Hash::make('muhaliefanugerahkasim'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'IKHSAN, S.Pd.',
            'last_name' => '',
            'gender' => 'female',
            'username' => 'ikhsan',
            'password' => Hash::make('ikhsanikhsan'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'Trisakti',
            'last_name' => 'Akbar',
            'username' => 'trisaktiakbar',
            'email' => 'trisaktiakbar@gmail.com',
            'gender' => 'male',
            'password' => Hash::make('trisaktiakbar'),
            'role' => 'admin',
        ]);

        // $x_teli = StudentClass::create([
        //     'class_name' => 'X TELI',
        //     'slug' => 'x-teli',
        //     'description' => 'Berisi materi untuk kelas X Teknik Elektronika Industri'
        // ]);

        // Course::create([
        //     'title' => 'DASAR TEKNIK ELEKTRONIKA',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'marzidah')->first()->id,
        //     'student_class_id' => $x_teli->id,
        // ]);
        //
        // $x_tav = StudentClass::create([
        //     'class_name' => 'X TAV',
        //     'slug' => 'x-tav',
        //     'description' => 'Berisi materi untuk kelas X Teknik Audio Video'
        // ]);

        // Course::create([
        //     'title' => 'DASAR TEKNIK ELEKTRONIKA',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'asriani')->first()->id,
        //     'student_class_id' => $x_tav->id,
        // ]);

        // $x_teli_1 = StudentClass::create([
        //     'class_name' => 'X TELI 1',
        //     'slug' => 'x-teli-1',
        //     'description' => 'Berisi materi untuk kelas XI Teknik Elektronika Industri 1'
        // ]);

        // $x_teli_2 = StudentClass::create([
        //     'class_name' => 'X TELI 2',
        //     'slug' => 'x-teli-2',
        //     'description' => 'Berisi materi untuk kelas XI Teknik Elektronika Industri 2'
        // ]);

        $xi_teli_3 = StudentClass::create([
            'class_name' => 'XI TELI 3',
            'slug' => 'xi-teli-3',
            'description' => 'Berisi materi untuk kelas XI Teknik Elektronika Industri 3'
        ]);

        $course = Course::create([
            'title' => 'PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => NULL,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Monday',
            'start_time' => '07:15:00',
            'end_time' => '08:45:00',
        ]);

        $course = Course::create([
            'title' => 'SEJARAH',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => NULL,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Monday',
            'start_time' => '08:45:00',
            'end_time' => '10:30:00',
        ]);

        $course = Course::create([
            'title' => 'PENDIDIKAN KEWARGANEGARAAN',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => User::where('username', 'rina')->first()->id,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Monday',
            'start_time' => '10:30:00',
            'end_time' => '12:00:00',
        ]);

        $course = Course::create([
            'title' => 'BAHASA INGGRIS',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => User::where('username', 'rina')->first()->id,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Monday',
            'start_time' => '12:00:00',
            'end_time' => '15:35:00',
        ]);

        $course = Course::create([
            'title' => 'MPK',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => User::where('username', 'alwanidm')->first()->id,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Tuesday',
            'start_time' => '07:15:00',
            'end_time' => '15:35:00',
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Wednesday',
            'start_time' => '07:15:00',
            'end_time' => '12:45:00',
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Thursday',
            'start_time' => '07:15:00',
            'end_time' => '12:45:00',
        ]);

        $course = Course::create([
            'title' => 'BAHASA INDONESIA',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => NULL,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Thursday',
            'start_time' => '13:15:00',
            'end_time' => '15:30:00',
        ]);

        $course = Course::create([
            'title' => 'MATEMATIKA',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => NULL,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Friday',
            'start_time' => '07:15:00',
            'end_time' => '09:30:00',
        ]);

        $course = Course::create([
            'title' => 'AGAMA',
            'description' => '',
            'academic_year' => '2025/2026',
            'teacher_id' => NULL,
            'student_class_id' => $xi_teli_3->id,
        ]);

        CourseDayTime::create([
            'course_id' => $course->id,
            'day' => 'Friday',
            'start_time' => '09:45:00',
            'end_time' => '11:30:00',
        ]);


        // $xi_tav = StudentClass::create([
        //     'class_name' => 'XI TAV',
        //     'slug' => 'xi-tav',
        //     'description' => 'Berisi materi untuk kelas XI Teknik Audio Video'
        // ]);

        // Course::create([
        //     'title' => 'PENERAPAN RANGKAIAN ELEKTRONIKA',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'adhegledish')->first()->id,
        //     'student_class_id' => $xi_tav->id,
        // ]);

        // Course::create([
        //     'title' => 'PENERAPAN DAN APLIKASI MIKROKONTROLER',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'alwanidm')->first()->id,
        //     'student_class_id' => $xi_tav->id,
        // ]);

        // Course::create([
        //     'title' => 'PERENCANAAN DAN INSTALASI SISTEM AUDIO',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'alwanidm')->first()->id,
        //     'student_class_id' => $xi_tav->id,
        // ]);

        // $xii_teli = StudentClass::create([
        //     'class_name' => 'XII TELI',
        //     'slug' => 'xii-teli',
        //     'description' => 'Berisi materi untuk kelas XII Teknik Elektronika Industri'
        // ]);

        // Course::create([
        //     'title' => 'ANTARMUKA DAN KOMUNIKASI DATA',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'adhegledish')->first()->id,
        //     'student_class_id' => $xii_teli->id,
        // ]);

        // Course::create([
        //     'title' => 'SISTEM KENDALI INDUSTRI',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'muhaliefanugerahkasim')->first()->id,
        //     'student_class_id' => $xii_teli->id,
        // ]);

        // Course::create([
        //     'title' => 'PEMELIHARAAN DAN PERBAIKAN PERALATAN ELEKTRONIKA INDUSTRI',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'ikhsan')->first()->id,
        //     'student_class_id' => $xii_teli->id,
        // ]);

        // $xii_tav = StudentClass::create([
        //     'class_name' => 'XII TAV',
        //     'slug' => 'xii-tav',
        //     'description' => 'Berisi materi untuk kelas XII Teknik Audio Video'
        // ]);

        // Course::create([
        //     'title' => 'PENERAPAN SISTEM RADIO DAN TELEVISI',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'muhtar')->first()->id,
        //     'student_class_id' => $xii_tav->id,
        // ]);

        // Course::create([
        //     'title' => 'PERAWATAN DAN PERBAIKAN PERALATAN ELEKTRONIKA AUDIO VIDEO',
        //     'description' => '',
        //     'academic_year' => '2025/2026',
        //     'teacher_id' => User::where('username', 'muhtar')->first()->id,
        //     'student_class_id' => $xii_tav->id,
        // ]);

        // $courses = Course::get();
        // foreach ($courses as $course) {
        //     for ($i = 1; $i <= 16; $i++) {
        //         $course_entry = CourseEntry::create([
        //             'title' => 'Pertemuan ' . $i,
        //             'course_id' => $course->id
        //         ]);

        //         $num_tasks = 0;
        //         $num_modules = 0;

        //         for ($j = 0; $j <= rand(3, 6); $j++) {
        //             if ($j % 2 != 0) {
        //                 $num_tasks++;

        //                 ContentEntry::create([
        //                     'course_entry_id' => $course_entry->id,
        //                     'title' => 'Tugas ' . $num_tasks,
        //                     'description' => '',
        //                     'enable_submission' => 1,
        //                     'deadline' => Carbon::parse('2024-12-28 19:00:00')->format('Y-m-d H:i:s'),
        //                 ]);
        //             } else {
        //                 $num_modules++;
        //                 ContentEntry::create([
        //                     'course_entry_id' => $course_entry->id,
        //                     'title' => 'Materi ' . $num_tasks,
        //                     'description' => '',
        //                     'enable_submission' => 0,
        //                     'deadline' => null,
        //                 ]);
        //             }
        //         }
        //     }
        // }

        $xi_teli_3_students = [
            [
                'student_face_id' => 'Agusfina',
                'first_name' => 'Agusfina',
                'last_name' => '',
                'gender' => 'female'
            ],
            [
                'student_face_id' => 'Andi_Aisyah_R_I',
                'first_name' => 'Andi Aisyah',
                'last_name' => 'RI',
                'gender' => 'female'
            ],
            [
                'student_face_id' => 'Andini_Apriliya',
                'first_name' => 'Andini',
                'last_name' => 'Apriliya',
                'gender' => 'female'
            ],
            [
                'student_face_id' => 'Angga_Permana_R_A',
                'first_name' => 'Angga Permana',
                'last_name' => 'RA',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Ayman_Fayyaz_P',
                'first_name' => 'Ayman Fayyaz',
                'last_name' => 'P',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Bernadinus_Realino_J',
                'first_name' => 'Bernadinus Realino',
                'last_name' => 'J',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Enrique_Christy_S',
                'first_name' => 'Enrique Christy',
                'last_name' => 'S',
                'gender' => 'female'
            ],
            [
                'student_face_id' => 'George_Andre_W',
                'first_name' => 'George Andre',
                'last_name' => 'W',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Hilayatul_Jannah',
                'first_name' => 'Hilayatul',
                'last_name' => 'Jannah',
                'gender' => 'female'
            ],
            [
                'student_face_id' => 'Kevin_Yohanis_A',
                'first_name' => 'Kevin Yohanis',
                'last_name' => 'A',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Adira_S',
                'first_name' => 'Muh Adira',
                'last_name' => 'S',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Arif_R_A',
                'first_name' => 'Muh Arif',
                'last_name' => 'RA',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Fahri',
                'first_name' => 'Muh',
                'last_name' => 'Fahri',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Ferdiansyah',
                'first_name' => 'Muh',
                'last_name' => 'Ferdiansyah',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Hairul_H',
                'first_name' => 'Muh Hairul',
                'last_name' => 'H',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Harlan',
                'first_name' => 'Muh',
                'last_name' => 'Harlan',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Kaysan_Ar_Ridho',
                'first_name' => 'Muh Kaysan',
                'last_name' => 'Ar Ridho',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Ryan_A',
                'first_name' => 'Muh Ryan',
                'last_name' => 'A',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muh_Yusril',
                'first_name' => 'Muh',
                'last_name' => 'Yusril',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muhammad_Abdullah_Z',
                'first_name' => 'Muhammad Abdullah',
                'last_name' => 'Z',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muhammad_Alif_A',
                'first_name' => 'Muhammad Alif',
                'last_name' => 'A',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Muhammad_Faiz_A',
                'first_name' => 'Muhammad Faiz',
                'last_name' => 'A',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Nurul_Apriana',
                'first_name' => 'Nurul',
                'last_name' => 'Apriana',
                'gender' => 'male'
            ],
            [
                'student_face_id' => 'Rasya',
                'first_name' => 'Rasya',
                'last_name' => '',
                'gender' => 'male'
            ],
        ];

        foreach ($xi_teli_3_students as $xi_teli_3_student) {

            $nis = rand(23200000, 23299999);
            while (User::where('nis', $nis)->first()) {
                $nis = rand(23200000, 23299999);
            }
            $phone_number = Str::replace(' ', '', $faker->phoneNumber());
            $phone_number = Str::replace('(+62)', '0', $phone_number);
            User::create([
                'nis' => $nis,
                'nisn' => $nis,
                'student_class_id' =>  $xi_teli_3->id,
                'student_face_id' => $xi_teli_3_student['student_face_id'],
                'first_name' => $xi_teli_3_student['first_name'],
                'last_name' => $xi_teli_3_student['last_name'],
                'username' => $nis,
                'gender' => $xi_teli_3_student['gender'],
                'password' => Hash::make($nis),
                'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
                'parent_phone_number' => $phone_number,
                'role' => 'student',
            ]);
        }

        // $student_classes = StudentClass::where('slug', '<>', 'xi-teli-3')->get();
        // foreach ($student_classes as $student_class) {

        //     for ($i = 0; $i < rand(2, 5); $i++) {
        //         $faker_first_name = $faker->firstName('female');
        //         $faker_last_name = $faker->lastName('female');
        //         $faker_full_name = $faker_first_name . " " . $faker_last_name;

        //         $nis = rand(23200000, 23299999);
        //         while (User::where('nis', $nis)->first()) {
        //             $nis = rand(23200000, 23299999);
        //         }

        //         $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        //         $phone_number = Str::replace('(+62)', '0', $phone_number);
        //         User::create([
        //             'nis' => $nis,
        //             'nisn' => $nis,
        //             'student_class_id' =>  $student_class->id,
        //             'first_name' => $faker_first_name,
        //             'last_name' => $faker_last_name,
        //             'username' => Str::lower($nis),
        //             'gender' => 'female',
        //             'password' => Hash::make($nis),
        //             'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
        //             'parent_phone_number' => $phone_number,
        //             'role' => 'student',
        //         ]);
        //     }

        //     for ($i = 0; $i < rand(18, 23); $i++) {
        //         $faker_first_name = $faker->firstName('male');
        //         $faker_last_name = $faker->lastName('male');
        //         $faker_full_name = $faker_first_name . " " . $faker_last_name;

        //         $nis = rand(23200000, 23299999);
        //         if (User::where('nis', $nis)->first()) {
        //             $nis = rand(23200000, 23299999);
        //         }

        //         $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        //         $phone_number = Str::replace('(+62)', '0', $phone_number);
        //         User::create([
        //             'nis' => $nis,
        //             'nisn' => $nis,
        //             'student_class_id' =>  $student_class->id,
        //             'first_name' => $faker_first_name,
        //             'last_name' => $faker_last_name,
        //             'username' => Str::lower($nis),
        //             'gender' => 'male',
        //             'password' => Hash::make($nis),
        //             'parent_name' => $faker->firstName('male') . ' ' . $faker->firstName('male'),
        //             'parent_phone_number' => $phone_number,
        //             'role' => 'student',
        //         ]);
        //     }
        // }

        // $students = User::where('role', 'student')->get();
        // foreach ($students as $student) {
        //     StudentActivityPoint::create([
        //         'student_id' => $student->id,
        //         'points' => rand(0, 100)
        //     ]);
        // }

        // $students = User::where('role', 'student')->get();
        // foreach ($students as $student) {
        //     foreach ($student->studentClass->course as $course) {
        //         foreach ($course->courseEntry as $course_entry) {
        //             foreach ($course_entry->contentEntry as $content_entry) {
        //                 StudentSubmission::create([
        //                     'student_id' => $student->id,
        //                     'content_entry_id' => $content_entry->id,
        //                     'submission_status' => 'submitted',
        //                     'submission_time' => Carbon::now(),
        //                     'submission_description' => '',
        //                     'score' => rand(78, 100),
        //                     'last_updated' => Carbon::now(),
        //                 ]);
        //             }
        //         }
        //     }
        // }

        // ]
        // StudentActivityPoint::create([
        //     'student_id' => $cantikazahra->id,
        //     'points' => rand(0, 100)
        // ]);

        // for ($i = 0; $i < 10; $i++) {
        //     $faker_first_name = $faker->firstName('male');
        //     $faker_last_name = $faker->lastName('male');
        //     $faker_full_name = $faker_first_name . " " . $faker_last_name;

        //     User::create([
        //         'first_name' => $faker_first_name,
        //         'last_name' => $faker_last_name,
        //         'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
        //         'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
        //         'gender' => 'male',
        //         'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
        //         'role' => 'teacher',
        //     ]);
        // }

        // for ($i = 0; $i < 10; $i++) {
        //     $faker_first_name = $faker->firstName('female');
        //     $faker_last_name = $faker->lastName('female');
        //     $faker_full_name = $faker_first_name . " " . $faker_last_name;

        //     User::create([
        //         'first_name' => $faker_first_name,
        //         'last_name' => $faker_last_name,
        //         'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
        //         'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
        //         'gender' => 'female',
        //         'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
        //         'role' => 'teacher',
        //     ]);
        // }
    }
}
