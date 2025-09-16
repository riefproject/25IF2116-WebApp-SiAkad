<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('courses', CourseController::class);
    Route::get('courses/{course}/manage-enrollment', [CourseController::class, 'manageEnrollment'])->name('courses.manageEnrollment');
    Route::post('courses/{course}/enroll-student', [CourseController::class, 'enrollStudent'])->name('courses.enrollStudent');
    Route::delete('courses/{course}/unenroll-student/{student}', [CourseController::class, 'unenrollStudent'])->name('courses.unenrollStudent');
    Route::resource('students', StudentController::class);
    Route::get('students/{student}/manage-courses', [StudentController::class, 'manageCourses'])->name('students.manageCourses');
    Route::post('students/{student}/enroll-course', [StudentController::class, 'enrollCourse'])->name('students.enrollCourse');
    Route::delete('students/{student}/unenroll-course/{course}', [StudentController::class, 'unenrollCourse'])->name('students.unenrollCourse');
});

Route::middleware('auth')->group(function () {
    Route::get('enroll', [EnrollmentController::class, 'index'])->name('enroll.index');
    Route::post('enroll', [EnrollmentController::class, 'enroll'])->name('enroll.store');
});


require __DIR__.'/auth.php';
