<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Take;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Set timezone to WIB
        date_default_timezone_set('Asia/Jakarta');
        $hour = (int)date('H');

        if ($hour >= 5 && $hour < 12) {
            $greetingTime = 'Pagi';
        } elseif ($hour >= 12 && $hour < 15) {
            $greetingTime = 'Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greetingTime = 'Sore';
        } else {
            $greetingTime = 'Malam';
        }

        if ($user->role === 'admin') {
            $totalCourses = Course::count();
            $totalStudents = Student::count();
            $totalEnrollments = Take::count();
            $greeting = "Selamat {$greetingTime}, Admin!";

            return view('dashboard', compact('totalCourses', 'totalStudents', 'totalEnrollments', 'greeting'));
        } elseif ($user->role === 'student') {
            $enrolledCourses = $user->takes()
                                    ->with('course')
                                    ->paginate(6) // Paginate with 6 items per page
                                    ->through(function ($take) {
                                        return $take->course;
                                    });

            $greeting = "Selamat {$greetingTime}";

            return view('students.dashboard', compact('greeting', 'enrolledCourses'));
        }

        // Default for other roles or if role is not set
        $greeting = "Selamat Datang!";
        return view('dashboard', compact('greeting'));
    }
}