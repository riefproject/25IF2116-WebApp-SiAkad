<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EnrollmentController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth')->group(function () {
    // Get enrollment data for a specific course
    Route::get('/courses/{course}/enrollments', [EnrollmentController::class, 'getEnrollmentsForCourse']);

    // Enroll a student to a course
    Route::post('/courses/{course}/enrollments', [EnrollmentController::class, 'enrollStudentToCourse']);

    // Get enrollment data for a specific student
    Route::get('/students/{student}/enrollments', [EnrollmentController::class, 'getEnrollmentsForStudent']);

    // Enroll a course for a student
    Route::post('/students/{student}/enrollments', [EnrollmentController::class, 'enrollCourseToStudent']);

    // Unenroll a student from a course
    Route::delete('/enrollments/{student}/{course}', [EnrollmentController::class, 'unenroll']);
});
