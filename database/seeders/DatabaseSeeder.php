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
            'username' => 'marzidah',
            'gender' => 'female',
            'password' => Hash::make('marzidah'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ASRIANI, S.Pd.',
            'last_name' => '',
            'username' => 'asriani',
            'gender' => 'female',
            'password' => Hash::make('asriani'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ADHE GLEDIS H, S.Pd., Gr.',
            'last_name' => '',
            'username' => 'adhegledish',
            'gender' => 'female',
            'password' => Hash::make('adhegledish'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ALAMSYAH AHMADI JAYA, S.Pd.',
            'last_name' => '',
            'username' => 'alamsyahahmadijaya',
            'gender' => 'female',
            'password' => Hash::make('alamsyahahmadijaya'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'AKMALUDDIN, S.Pd., M.Pd.',
            'last_name' => '',
            'username' => 'akmaluddin',
            'gender' => 'female',
            'password' => Hash::make('akmaluddin'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'ALWANI DM, S.Pd.',
            'last_name' => '',
            'username' => 'alwanidm',
            'gender' => 'female',
            'password' => Hash::make('alwanidm'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'MUHTAR, S.Pd.',
            'last_name' => '',
            'username' => 'muhtar',
            'gender' => 'female',
            'password' => Hash::make('muhtarmuhtar'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'MUH. ALIEF ANUGERAH KASIM, S.Pd.',
            'last_name' => '',
            'username' => 'muhaliefanugerahkasim',
            'gender' => 'female',
            'password' => Hash::make('muhaliefanugerahkasim'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'IKHSAN, S.Pd.',
            'last_name' => '',
            'username' => 'ikhsan',
            'gender' => 'female',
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

        $x_teli = StudentClass::create([
            'class_name' => 'X TELI',
            'slug' => 'x-teli',
            'description' => 'Berisi materi untuk kelas X Teknik Elektronika Industri'
        ]);

        Course::create([
            'title' => 'DASAR TEKNIK ELEKTRONIKA',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'marzidah')->first()->id,
            'student_class_id' => $x_teli->id,
        ]);

        $x_tav = StudentClass::create([
            'class_name' => 'X TAV',
            'slug' => 'x-tav',
            'description' => 'Berisi materi untuk kelas X Teknik Audio Video'
        ]);

        Course::create([
            'title' => 'DASAR TEKNIK ELEKTRONIKA',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'asriani')->first()->id,
            'student_class_id' => $x_tav->id,
        ]);

        $xi_teli = StudentClass::create([
            'class_name' => 'XI TELI',
            'slug' => 'xi-teli',
            'description' => 'Berisi materi untuk kelas XI Teknik Elektronika Industri'
        ]);

        Course::create([
            'title' => 'PENERAPAN RANGKAIAN ELEKTRONIKA',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'adhegledish')->first()->id,
            'student_class_id' => $xi_teli->id,
        ]);

        Course::create([
            'title' => 'SISTEM KENDALI ELEKTRONIK',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'alamsyahahmadijaya')->first()->id,
            'student_class_id' => $xi_teli->id,
        ]);

        Course::create([
            'title' => 'PEMROGRAMAN SISTEM EMBEDDED',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'akmaluddin')->first()->id,
            'student_class_id' => $xi_teli->id,
        ]);

        $xi_tav = StudentClass::create([
            'class_name' => 'XI TAV',
            'slug' => 'xi-tav',
            'description' => 'Berisi materi untuk kelas XI Teknik Audio Video'
        ]);

        Course::create([
            'title' => 'PENERAPAN RANGKAIAN ELEKTRONIKA',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'adhegledish')->first()->id,
            'student_class_id' => $xi_tav->id,
        ]);

        Course::create([
            'title' => 'PENERAPAN DAN APLIKASI MIKROKONTROLER',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'alwanidm')->first()->id,
            'student_class_id' => $xi_tav->id,
        ]);

        Course::create([
            'title' => 'PERENCANAAN DAN INSTALASI SISTEM AUDIO',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'alwanidm')->first()->id,
            'student_class_id' => $xi_tav->id,
        ]);

        $xii_teli = StudentClass::create([
            'class_name' => 'XII TELI',
            'slug' => 'xii-teli',
            'description' => 'Berisi materi untuk kelas XII Teknik Elektronika Industri'
        ]);

        Course::create([
            'title' => 'ANTARMUKA DAN KOMUNIKASI DATA',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'adhegledish')->first()->id,
            'student_class_id' => $xii_teli->id,
        ]);

        Course::create([
            'title' => 'SISTEM KENDALI INDUSTRI',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'muhaliefanugerahkasim')->first()->id,
            'student_class_id' => $xii_teli->id,
        ]);

        Course::create([
            'title' => 'PEMELIHARAAN DAN PERBAIKAN PERALATAN ELEKTRONIKA INDUSTRI',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'ikhsan')->first()->id,
            'student_class_id' => $xii_teli->id,
        ]);

        $xii_tav = StudentClass::create([
            'class_name' => 'XII TAV',
            'slug' => 'xii-tav',
            'description' => 'Berisi materi untuk kelas XII Teknik Audio Video'
        ]);

        Course::create([
            'title' => 'PENERAPAN SISTEM RADIO DAN TELEVISI',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'muhtar')->first()->id,
            'student_class_id' => $xii_tav->id,
        ]);

        Course::create([
            'title' => 'PERAWATAN DAN PERBAIKAN PERALATAN ELEKTRONIKA AUDIO VIDEO',
            'description' => '',
            'academic_year' => '2024/2025',
            'teacher_id' => User::where('username', 'muhtar')->first()->id,
            'student_class_id' => $xii_tav->id,
        ]);

        $courses = Course::get();
        foreach ($courses as $course) {
            for ($i = 1; $i <= 16; $i++) {
                $course_entry = CourseEntry::create([
                    'title' => 'Pertemuan ' . $i,
                    'course_id' => $course->id
                ]);

                $num_tasks = 0;
                $num_modules = 0;

                for ($j = 0; $j <= rand(3, 6); $j++) {
                    if ($j % 2 != 0) {
                        $num_tasks++;

                        ContentEntry::create([
                            'course_entry_id' => $course_entry->id,
                            'title' => 'Tugas ' . $num_tasks,
                            'description' => '',
                            'enable_submission' => 1,
                            'deadline' => Carbon::parse('2024-12-28 19:00:00')->format('Y-m-d H:i:s'),
                        ]);
                    } else {
                        $num_modules++;
                        ContentEntry::create([
                            'course_entry_id' => $course_entry->id,
                            'title' => 'Materi ' . $num_tasks,
                            'description' => '',
                            'enable_submission' => 0,
                            'deadline' => null,
                        ]);
                    }
                }
            }
        }


        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253008',
            'nisn' => '23253008',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Erica Jesica Stevani',
            'last_name' => 'Ayawaila',
            'username' => '23253008',
            'gender' => 'female',
            'password' => Hash::make('23253008'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253009',
            'nisn' => '23253009',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Fahril',
            'last_name' => '',
            'username' => '23253009',
            'gender' => 'male',
            'password' => Hash::make('23253009'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253011',
            'nisn' => '23253011',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Ikhlas M',
            'last_name' => 'Akbar',
            'username' => '23253011',
            'gender' => 'male',
            'password' => Hash::make('23253011'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253013',
            'nisn' => '23253013',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Khairil Ramadhan',
            'last_name' => 'Hamka',
            'username' => '23253013',
            'gender' => 'male',
            'password' => Hash::make('23253013'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253014',
            'nisn' => '23253014',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Maghaly',
            'last_name' => 'Mughits',
            'username' => '23253014',
            'gender' => 'male',
            'password' => Hash::make('23253014'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253015',
            'nisn' => '23253015',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Mahmoud',
            'last_name' => 'Ahmadinejad',
            'username' => '23253015',
            'gender' => 'male',
            'password' => Hash::make('23253015'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253016',
            'nisn' => '23253016',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Marianus',
            'last_name' => 'Samri',
            'username' => '23253016',
            'gender' => 'male',
            'password' => Hash::make('23253016'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253018',
            'nisn' => '23253018',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Fauzi',
            'last_name' => 'Saputra',
            'username' => '23253018',
            'gender' => 'male',
            'password' => Hash::make('23253018'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253019',
            'nisn' => '23253019',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Anas Zuhair',
            'last_name' => 'Ramadhan',
            'username' => '23253019',
            'gender' => 'male',
            'password' => Hash::make('23253019'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253020',
            'nisn' => '23253020',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Arifin',
            'last_name' => 'Faisal',
            'username' => '23253020',
            'gender' => 'male',
            'password' => Hash::make('23253020'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253026',
            'nisn' => '23253026',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Nuraeny',
            'last_name' => '',
            'username' => '23253026',
            'gender' => 'female',
            'password' => Hash::make('23253026'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253027',
            'nisn' => '23253027',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Nurul Annisya Tri',
            'last_name' => 'Juliani',
            'username' => '23253027',
            'gender' => 'female',
            'password' => Hash::make('23253027'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253031',
            'nisn' => '23253031',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Safaruddin',
            'last_name' => '',
            'username' => '23253031',
            'gender' => 'male',
            'password' => Hash::make('23253031'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253033',
            'nisn' => '23253033',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Sazkia',
            'last_name' => 'Apriliah',
            'username' => '23253033',
            'gender' => 'female',
            'password' => Hash::make('23253033'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253035',
            'nisn' => '23253035',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Siti',
            'last_name' => 'Nurhalisa',
            'username' => '23253035',
            'gender' => 'female',
            'password' => Hash::make('23253035'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253037',
            'nisn' => '23253037',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Zahra',
            'last_name' => 'Afifa',
            'username' => '23253037',
            'gender' => 'female',
            'password' => Hash::make('23253037'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253042',
            'nisn' => '23253042',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Abdul Fadhl',
            'last_name' => 'Ahmad R',
            'username' => '23253042',
            'gender' => 'male',
            'password' => Hash::make('23253042'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253048',
            'nisn' => '23253048',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Ismail',
            'last_name' => 'Herman',
            'username' => '23253048',
            'gender' => 'male',
            'password' => Hash::make('23253048'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253050',
            'nisn' => '23253050',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'M Arief',
            'last_name' => 'Ilham',
            'username' => '23253050',
            'gender' => 'male',
            'password' => Hash::make('23253050'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253054',
            'nisn' => '23253054',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Al Qadri',
            'last_name' => '',
            'username' => '23253054',
            'gender' => 'male',
            'password' => Hash::make('23253054'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253056',
            'nisn' => '23253056',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Anugra',
            'last_name' => 'Pratama',
            'username' => '23253056',
            'gender' => 'male',
            'password' => Hash::make('23253056'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253058',
            'nisn' => '23253058',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh Akram',
            'last_name' => 'Al Faridzi',
            'username' => '23253058',
            'gender' => 'male',
            'password' => Hash::make('23253058'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253059',
            'nisn' => '23253059',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh',
            'last_name' => 'Farhan',
            'username' => '23253059',
            'gender' => 'male',
            'password' => Hash::make('23253059'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253060',
            'nisn' => '23253060',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muh',
            'last_name' => 'Hidaya',
            'username' => '23253060',
            'gender' => 'male',
            'password' => Hash::make('23253060'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253063',
            'nisn' => '23253063',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muhammad',
            'last_name' => 'Alrijal',
            'username' => '23253063',
            'gender' => 'male',
            'password' => Hash::make('23253063'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253064',
            'nisn' => '23253064',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muhammad Arwin',
            'last_name' => 'Firdaus',
            'username' => '23253064',
            'gender' => 'male',
            'password' => Hash::make('23253064'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253065',
            'nisn' => '23253065',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muhammad Fahri Sadiq',
            'last_name' => 'Lahami',
            'username' => '23253065',
            'gender' => 'male',
            'password' => Hash::make('23253065'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253066',
            'nisn' => '23253066',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muhammad Maqbul',
            'last_name' => 'Gifari',
            'username' => '23253066',
            'gender' => 'male',
            'password' => Hash::make('23253066'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253067',
            'nisn' => '23253067',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Muhammad Takbir',
            'last_name' => 'Ramadhani',
            'username' => '23253067',
            'gender' => 'male',
            'password' => Hash::make('23253067'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253071',
            'nisn' => '23253071',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Rayhansyah',
            'last_name' => 'Putra',
            'username' => '23253071',
            'gender' => 'male',
            'password' => Hash::make('23253071'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $phone_number = Str::replace(' ', '', $faker->phoneNumber());
        $phone_number = Str::replace('(+62)', '0', $phone_number);
        User::create([
            'nis' => '23253072',
            'nisn' => '23253072',
            'student_class_id' =>  $xi_teli->id,
            'first_name' => 'Razya',
            'last_name' => 'Alkadafi',
            'username' => '23253072',
            'gender' => 'male',
            'password' => Hash::make('23253072'),
            'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
            'parent_phone_number' => $phone_number,
            'role' => 'student',
        ]);

        $student_classes = StudentClass::where('slug', '<>', 'xi-teli')->get();
        foreach ($student_classes as $student_class) {

            for ($i = 0; $i < rand(2, 5); $i++) {
                $faker_first_name = $faker->firstName('female');
                $faker_last_name = $faker->lastName('female');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                $nis = rand(23200000, 23299999);
                if (User::where('nis', $nis)->first()) {
                    $nis = rand(23200000, 23299999);
                }

                $phone_number = Str::replace(' ', '', $faker->phoneNumber());
                $phone_number = Str::replace('(+62)', '0', $phone_number);
                User::create([
                    'nis' => $nis,
                    'nisn' => $nis,
                    'student_class_id' =>  $student_class->id,
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower($nis),
                    'gender' => 'female',
                    'password' => Hash::make($nis),
                    'parent_name' => $faker->firstName('female') . ' ' . $faker->firstName('female'),
                    'parent_phone_number' => $phone_number,
                    'role' => 'student',
                ]);
            }

            for ($i = 0; $i < rand(18, 23); $i++) {
                $faker_first_name = $faker->firstName('male');
                $faker_last_name = $faker->lastName('male');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                $nis = rand(23200000, 23299999);
                if (User::where('nis', $nis)->first()) {
                    $nis = rand(23200000, 23299999);
                }

                $phone_number = Str::replace(' ', '', $faker->phoneNumber());
                $phone_number = Str::replace('(+62)', '0', $phone_number);
                User::create([
                    'nis' => $nis,
                    'nisn' => $nis,
                    'student_class_id' =>  $student_class->id,
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower($nis),
                    'gender' => 'male',
                    'password' => Hash::make($nis),
                    'parent_name' => $faker->firstName('male') . ' ' . $faker->firstName('male'),
                    'parent_phone_number' => $phone_number,
                    'role' => 'student',
                ]);
            }
        }

        $students = User::where('role', 'student')->get();
        foreach ($students as $student) {
            StudentActivityPoint::create([
                'student_id' => $student->id,
                'points' => rand(0, 100)
            ]);
        }

        $students = User::where('role', 'student')->get();
        foreach ($students as $student) {
            foreach ($student->studentClass->course as $course) {
                foreach ($course->courseEntry as $course_entry) {
                    foreach ($course_entry->contentEntry as $content_entry) {
                        StudentSubmission::create([
                            'student_id' => $student->id,
                            'content_entry_id' => $content_entry->id,
                            'submission_status' => 'submitted',
                            'submission_time' => Carbon::now(),
                            'submission_description' => '',
                            'score' => rand(78, 100),
                            'last_updated' => Carbon::now(),
                        ]);
                    }
                }
            }
        }

        // User::create([
        //     'first_name' => 'Bukhari',
        //     'last_name' => 'Naufal',
        //     'username' => 'bukharinaufal',
        //     'email' => 'bukharinaufal@gmail.com',
        //     'gender' => 'male',
        //     'password' => Hash::make('bukharinaufal'),
        //     'role' => 'teacher',
        // ]);

        // $cantikazahra = User::create([
        //     'first_name' => 'Cantika',
        //     'last_name' => 'Zahra',
        //     'username' => 'cantikazahra',
        //     'email' => 'cantikazahra@gmail.com',
        //     'gender' => 'female',
        //     'password' => Hash::make('cantikazahra'),
        //     'student_class_id' => 1,
        //     'role' => 'student',
        // ]);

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
