<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Api\EnrollmentController as ApiEnrollmentController;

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
    Route::resource('students', StudentController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('enroll', [EnrollmentController::class, 'index'])->name('enroll.index');
    Route::post('enroll', [EnrollmentController::class, 'enroll'])->name('enroll.store');
});

// API routes for enrollment management modal
Route::middleware(['auth', 'admin'])->prefix('api')->group(function () {
    Route::get('/courses/{course}/enrollments', [ApiEnrollmentController::class, 'getEnrollmentsForCourse']);
    Route::post('/courses/{course}/enrollments', [ApiEnrollmentController::class, 'enrollStudentToCourse']);
    Route::get('/students/{student}/enrollments', [ApiEnrollmentController::class, 'getEnrollmentsForStudent']);
    Route::post('/students/{student}/enrollments', [ApiEnrollmentController::class, 'enrollCourseToStudent']);
    Route::post('/enrollments/bulk-unenroll', [ApiEnrollmentController::class, 'bulkUnenroll']);
});


require __DIR__.'/auth.php';
