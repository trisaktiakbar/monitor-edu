<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\CourseEntry;
use Faker\Factory as Faker;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use App\Models\StudentClass;
use Illuminate\Database\Seeder;
use App\Models\RegisteredStudent;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create("id_ID");

        StudentClass::create([
            'class_name' => 'VII 3',
            'slug' => 'vii-3',
            'description' => 'Berisi materi untuk kelas VII 3'
        ]);

        StudentClass::create([
            'class_name' => 'VIII 3',
            'slug' => 'viii-3',
            'description' => 'Berisi materi untuk kelas VIII 3'
        ]);
        StudentClass::create([
            'class_name' => 'IX 3',
            'slug' => 'ix-3',
            'description' => 'Berisi materi untuk kelas IX 3'
        ]);
        StudentClass::create([
            'class_name' => 'IX 2',
            'slug' => 'ix-2',
            'description' => 'Berisi materi untuk kelas IX 2'
        ]);

        StudentClass::create([
            'class_name' => 'IX 1',
            'slug' => 'ix-1',
            'description' => 'Berisi materi untuk kelas IX 1'
        ]);
        StudentClass::create([
            'class_name' => 'VIII 1',
            'slug' => 'viii-1',
            'description' => 'Berisi materi untuk kelas VIII 1'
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

        User::create([
            'first_name' => 'Bukhari',
            'last_name' => 'Naufal',
            'username' => 'bukharinaufal',
            'email' => 'bukharinaufal@gmail.com',
            'gender' => 'male',
            'password' => Hash::make('bukharinaufal'),
            'role' => 'admin',
        ]);

        User::create([
            'first_name' => 'Cantika',
            'last_name' => 'Zahra',
            'username' => 'cantikazahra',
            'email' => 'cantikazahra@gmail.com',
            'gender' => 'female',
            'password' => Hash::make('cantikazahra'),
            'student_class_id' => 1,
            'role' => 'student',
        ]);

        for ($i = 0; $i <= 5; $i++) {
            $faker_first_name = $faker->firstName('female');
            $faker_last_name = $faker->lastName('female');
            $faker_full_name = $faker_first_name . " " . $faker_last_name;

            User::create([
                'first_name' => $faker_first_name,
                'last_name' => $faker_last_name,
                'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
                'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                'gender' => 'female',
                'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
                'role' => 'teacher',
            ]);
        }

        for ($i = 0; $i <= 5; $i++) {
            $faker_first_name = $faker->firstName('male');
            $faker_last_name = $faker->lastName('male');
            $faker_full_name = $faker_first_name . " " . $faker_last_name;

            User::create([
                'first_name' => $faker_first_name,
                'last_name' => $faker_last_name,
                'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
                'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                'gender' => 'male',
                'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
                'role' => 'teacher',
            ]);
        }

        for ($i = 1; $i <= 6; $i++) {
            for ($j = 1; $j <= rand(18, 24); $j++) {
                $faker_first_name = $faker->firstName('male');
                $faker_last_name = $faker->lastName('male');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                User::create([
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
                    'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                    'gender' => 'male',
                    'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
                    'student_class_id' => $i,
                    'role' => 'student',
                ]);
            }

            for ($j = 1; $j <= rand(18, 24); $j++) {
                $faker_first_name = $faker->firstName('female');
                $faker_last_name = $faker->lastName('female');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                User::create([
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower(str_replace(' ', '', $faker_full_name)) . rand(1, 100),
                    'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                    'gender' => 'female',
                    'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
                    'student_class_id' => $i,
                    'role' => 'student',
                ]);
            }
        }

        Course::create([
            'teacher_id' => 1,
            'student_class_id' => 1,
            'slug' => 'pemrograman-mobile',
            'title' => 'Pemrograman Mobile',
            'description' => 'Pemrograman mobile adalah proses membuat aplikasi menggunakan bahasa pemrograman, teknologi, dan standar mobile development. Aplikasi mobile app dapat diakses melalui smartphone dan memungkinkan pengguna untuk berinteraksi dengan konten dan layanan yang disediakan. Pemrograman mobile adalah salah satu cabang ilmu dari pemrograman komputer dan erat kaitannya dengan perangkat mobile.',
            'academic_year' => '2023/2024',
        ]);

        Course::create([
            'teacher_id' => 1,
            'student_class_id' => 1,
            'slug' => 'pemrograman-web',
            'title' => 'Pemrograman Web',
            'description' => 'Pemrograman web adalah proses membuat aplikasi web menggunakan bahasa pemrograman, teknologi, dan standar web. Aplikasi web dapat diakses melalui browser web dan memungkinkan pengguna untuk berinteraksi dengan konten dan layanan yang disediakan. Pemrograman web adalah salah satu cabang ilmu dari pemrograman komputer dan erat kaitannya dengan internet dan website.',
            'academic_year' => '2023/2024',
        ]);

        Course::create([
            'teacher_id' => 3,
            'student_class_id' => 2,
            'slug' => 'pemrograman-lanjut',
            'title' => 'Pemrograman Lanjut',
            'description' => 'Pemrograman tingkat lanjut adalah suatu cabang dalam pengembangan perangkat lunak yang melibatkan teknik-teknik dan konsep-konsep kompleks untuk merancang dan mengimplementasikan solusi yang efisien dan scalable. Dalam pemrograman ini, pengembang tidak hanya fokus pada sintaks dasar bahasa pemrograman, tetapi juga memanfaatkan pola desain perangkat lunak, struktur data yang canggih, dan algoritma optimasi untuk menyelesaikan masalah yang lebih rumit. Teknik-teknik seperti pemrograman paralel, pemrograman berorientasi objek tingkat lanjut, dan pengelolaan memori yang efisien sering kali diterapkan untuk menangani aplikasi yang membutuhkan performa tinggi dan skalabilitas, seperti sistem distribusi, aplikasi web besar, dan perangkat lunak sistem. Kemampuan untuk memahami dan menerapkan prinsip-prinsip ini memungkinkan pengembang untuk membangun aplikasi yang lebih tangguh dan mampu beradaptasi dengan kebutuhan yang berkembang seiring waktu.',
            'academic_year' => '2023/2024',
        ]);

        for ($i = 1; $i <= 16; $i++) {
            CourseEntry::create([
                'title' => 'Pertemuan ' . $i,
                'course_id' => 1
            ]);
        }
    }
}
