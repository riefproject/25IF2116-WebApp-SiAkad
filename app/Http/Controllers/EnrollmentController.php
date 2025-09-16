<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sortBy = $request->query('sort_by');
        $sortDirection = $request->query('sort_direction', 'asc');

        $query = Course::query();

        // Apply search filter
        if ($search) {
            $query->where('course_name', 'like', '%' . $search . '%');
        }

        $allCourses = $query->get();
        $student = Auth::user()->student;

        $enrolledCoursesWithPivot = $student ? $student->courses : collect();
        $enrolledCourseIds = $enrolledCoursesWithPivot->pluck('course_id')->toArray();

        $availableCourses = $allCourses->filter(function ($course) use ($enrolledCourseIds) {
            return !in_array($course->course_id, $enrolledCourseIds);
        });

        // Apply sorting to available courses
        if ($sortBy) {
            $availableCourses = $availableCourses->sortBy($sortBy, SORT_REGULAR, $sortDirection === 'desc');
        }

        // Apply sorting to enrolled courses
        if ($sortBy) {
            $enrolledCoursesWithPivot = $enrolledCoursesWithPivot->sortBy($sortBy, SORT_REGULAR, $sortDirection === 'desc');
        }

        return view('enrollment.index', compact('availableCourses', 'enrolledCoursesWithPivot', 'enrolledCourseIds', 'search', 'sortBy', 'sortDirection'));
    }

    public function enroll(Request $request)
    {
        $request->validate([
            'courses' => 'required|array',
            'courses.*' => 'exists:courses,course_id',
        ]);

        $student = Auth::user()->student;
        $enrolledCount = 0;
        $skippedCount = 0;

        foreach ($request->courses as $courseId) {
            if (!$student->courses()->wherePivot('course_id', $courseId)->exists()) {
                $student->courses()->attach($courseId, ['enroll_date' => now()->toDateString()]);
                $enrolledCount++;
            } else {
                $skippedCount++;
            }
        }

        $message = '';
        if ($enrolledCount > 0) {
            $message .= "Berhasil mendaftar {$enrolledCount} mata kuliah. ";
        }
        if ($skippedCount > 0) {
            $message .= "Melewatkan {$skippedCount} mata kuliah karena sudah terdaftar.";
        }
        if ($enrolledCount === 0 && $skippedCount === 0) {
            $message = "Tidak ada mata kuliah yang dipilih atau semua sudah terdaftar.";
        }

        return redirect()->route('enroll.index')->with('success', $message);
    }
}