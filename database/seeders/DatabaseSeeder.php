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
    }
}
