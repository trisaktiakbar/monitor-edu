<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\RegisteredStudent;
use App\Models\StudentClass;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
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
            'first_name' => 'Nurul',
            'last_name' => 'Amanda',
            'username' => 'nurulamanda',
            'email' => 'nurulamanda@gmail.com',
            'gender' => 'female',
            'password' => Hash::make('nurulamanda'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'Andi',
            'last_name' => 'Ferry',
            'username' => 'andiferry',
            'email' => 'andiferry@gmail.com',
            'gender' => 'male',
            'password' => Hash::make('andiferry'),
            'role' => 'teacher',
        ]);

        User::create([
            'first_name' => 'Budi',
            'last_name' => 'Ferdi',
            'username' => 'budiferdi',
            'email' => 'budiferdi@gmail.com',
            'gender' => 'male',
            'password' => Hash::make('budiferdi'),
            'student_class_id' => 1,
            'role' => 'student',
        ]);

        User::create([
            'first_name' => 'Wahda',
            'last_name' => 'Arfiana',
            'username' => 'wahdaarfiana',
            'email' => 'wahdaarfiana@gmail.com',
            'gender' => 'female',
            'password' => Hash::make('wahdaarfiana'),
            'student_class_id' => 1,
            'role' => 'student',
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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
