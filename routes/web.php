<?php

use App\Http\Controllers\Guest\CctvController;
use App\Http\Controllers\Guest\StudyResultController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('guest.home');
});

Route::get('/home', function () {
    return view('guest.home');
});

Route::get('/about', function () {
    return view('guest.about');
});

Route::get('/services', function () {
    return view('guest.services');
});

Route::get('/contact', function () {
    return view('guest.contact');
});

Route::get('/cctv', [CctvController::class, 'index']);

Route::get('/study-result', [StudyResultController::class, 'index']);

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/teacher.php';
require __DIR__ . '/student.php';
require __DIR__ . '/api.php';
