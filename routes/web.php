<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CourseBrowseController;
use App\Http\Controllers\Student\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return view('welcome');
});

Route::get('/dashboard', function () {
	return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
	Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Instructor routes
Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
	Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
	Route::resource('courses', InstructorCourseController::class);
});

// Student routes
Route::middleware(['auth', 'role:student'])->group(function () {
	Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
	Route::get('/courses', [CourseBrowseController::class, 'index'])->name('courses.index');
	Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
});

require __DIR__.'/auth.php';
