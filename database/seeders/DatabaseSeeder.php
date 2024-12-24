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

        StudentClass::create([
            'class_name' => 'IX 1',
            'slug' => 'ix-1',
            'description' => 'Berisi materi untuk kelas XI 1'
        ]);

        StudentClass::create([
            'class_name' => 'IX 2',
            'slug' => 'ix-2',
            'description' => 'Berisi materi untuk kelas XI 2'
        ]);

        StudentClass::create([
            'class_name' => 'IX 3',
            'slug' => 'ix-3',
            'description' => 'Berisi materi untuk kelas XI 3'
        ]);

        StudentClass::create([
            'class_name' => 'IX 4',
            'slug' => 'ix-4',
            'description' => 'Berisi materi untuk kelas XI 4'
        ]);

        StudentClass::create([
            'class_name' => 'VIII 1',
            'slug' => 'viii-1',
            'description' => 'Berisi materi untuk kelas VIII 1'
        ]);

        StudentClass::create([
            'class_name' => 'VIII 2',
            'slug' => 'viii-2',
            'description' => 'Berisi materi untuk kelas VIII 2'
        ]);

        StudentClass::create([
            'class_name' => 'VIII 3',
            'slug' => 'viii-3',
            'description' => 'Berisi materi untuk kelas VIII 3'
        ]);

        StudentClass::create([
            'class_name' => 'VIII 4',
            'slug' => 'viii-4',
            'description' => 'Berisi materi untuk kelas VIII 4'
        ]);

        StudentClass::create([
            'class_name' => 'VII 1',
            'slug' => 'vii-1',
            'description' => 'Berisi materi untuk kelas VII 1'
        ]);

        StudentClass::create([
            'class_name' => 'VII 2',
            'slug' => 'vii-2',
            'description' => 'Berisi materi untuk kelas VII 2'
        ]);

        StudentClass::create([
            'class_name' => 'VII 3',
            'slug' => 'vii-3',
            'description' => 'Berisi materi untuk kelas VII 3'
        ]);

        StudentClass::create([
            'class_name' => 'VII 4',
            'slug' => 'vii-4',
            'description' => 'Berisi materi untuk kelas VII 4'
        ]);

        $student_classes = StudentClass::get();
        foreach ($student_classes as $student_class) {
            for ($i = 0; $i < rand(5, 10); $i++) {
                $faker_first_name = $faker->firstName('female');
                $faker_last_name = $faker->lastName('female');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                User::create([
                    'student_class_id' =>  $student_class->id,
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
                    'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                    'gender' => 'female',
                    'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
                    'role' => 'student',
                ]);
            }

            for ($i = 0; $i < rand(5, 10); $i++) {
                $faker_first_name = $faker->firstName('male');
                $faker_last_name = $faker->lastName('male');
                $faker_full_name = $faker_first_name . " " . $faker_last_name;

                User::create([
                    'student_class_id' =>  $student_class->id,
                    'first_name' => $faker_first_name,
                    'last_name' => $faker_last_name,
                    'username' => Str::lower(str_replace(' ', '', $faker_full_name))  . rand(1, 100),
                    'email' => Str::lower(str_replace(' ', '', $faker_full_name)) . "@gmail.com",
                    'gender' => 'male',
                    'password' => Hash::make(Str::lower(str_replace(' ', '', $faker_full_name))),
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
            'role' => 'teacher',
        ]);

        $cantikazahra = User::create([
            'first_name' => 'Cantika',
            'last_name' => 'Zahra',
            'username' => 'cantikazahra',
            'email' => 'cantikazahra@gmail.com',
            'gender' => 'female',
            'password' => Hash::make('cantikazahra'),
            'student_class_id' => 1,
            'role' => 'student',
        ]);

        StudentActivityPoint::create([
            'student_id' => $cantikazahra->id,
            'points' => rand(0, 100)
        ]);

        for ($i = 0; $i < 10; $i++) {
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

        for ($i = 0; $i < 10; $i++) {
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
    }
}
