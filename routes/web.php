<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('school-profile', SchoolProfileController::class);
    Route::resource('students', StudentController::class);
    Route::get('students/sections/{classId}', [StudentController::class, 'getSections']);
    Route::resource('teachers', TeacherController::class);
    Route::resource('classes', ClassController::class);
    Route::get('classes/sections/{classId}', [ClassController::class, 'getSections']);
    Route::get('classes/students/{classId}', [ClassController::class, 'getStudents']);
    Route::get('classes/subjects/{classId}', [ClassController::class, 'getSubjects']);
});

// Teacher routes
Route::middleware(['auth', 'verified', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/attendance', [App\Http\Controllers\TeacherDashboardController::class, 'attendance'])->name('attendance');
    Route::post('/attendance', [App\Http\Controllers\TeacherDashboardController::class, 'storeAttendance'])->name('attendance.store');
    Route::get('/results', [App\Http\Controllers\TeacherDashboardController::class, 'results'])->name('results');
    Route::get('/results/create', [App\Http\Controllers\TeacherDashboardController::class, 'createResult'])->name('results.create');
    Route::post('/results', [App\Http\Controllers\TeacherDashboardController::class, 'storeResult'])->name('results.store');
    Route::get('/results/{result}/edit', [App\Http\Controllers\TeacherDashboardController::class, 'editResult'])->name('results.edit');
    Route::put('/results/{result}', [App\Http\Controllers\TeacherDashboardController::class, 'updateResult'])->name('results.update');
    Route::delete('/results/{result}', [App\Http\Controllers\TeacherDashboardController::class, 'destroyResult'])->name('results.destroy');
    Route::get('/timetable', [App\Http\Controllers\TeacherDashboardController::class, 'timetable'])->name('timetable');
    Route::get('/students', [App\Http\Controllers\TeacherDashboardController::class, 'students'])->name('students');
    Route::get('/profile', [App\Http\Controllers\TeacherDashboardController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [App\Http\Controllers\TeacherDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\TeacherDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/cv', [App\Http\Controllers\TeacherDashboardController::class, 'downloadCV'])->name('profile.cv');
});

// Student routes
Route::middleware(['auth', 'verified', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/attendance', [App\Http\Controllers\StudentDashboardController::class, 'attendance'])->name('attendance');
    Route::get('/results', [App\Http\Controllers\StudentDashboardController::class, 'results'])->name('results');
    Route::get('/fees', [App\Http\Controllers\StudentDashboardController::class, 'fees'])->name('fees');
    Route::get('/timetable', [App\Http\Controllers\StudentDashboardController::class, 'timetable'])->name('timetable');
    Route::get('/profile', [App\Http\Controllers\StudentDashboardController::class, 'profile'])->name('profile');
});

// Common routes for all authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
