<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\Take;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EnrollmentController extends Controller
{
    public function getEnrollmentsForCourse(Course $course)
    {
        $enrolledStudents = $course->students()->with('user')->get();
        $enrolledStudentIds = $enrolledStudents->pluck('student_id');
        $availableStudents = Student::whereNotIn('student_id', $enrolledStudentIds)->with('user')->get();

        return response()->json([
            'enrolled' => $enrolledStudents,
            'available' => $availableStudents,
        ]);
    }

    public function enrollStudentToCourse(Request $request, Course $course)
    {
        $request->validate(['student_ids' => 'required|array']);
        $studentIds = $request->input('student_ids');

        $studentsToAttach = [];
        foreach ($studentIds as $studentId) {
            $studentsToAttach[$studentId] = ['enroll_date' => now()];
        }
        $course->students()->attach($studentsToAttach);

        $enrolledStudents = Student::with('user')->whereIn('student_id', $studentIds)->get();

        return response()->json([
            'message' => 'Student(s) enrolled successfully!',
            'items' => $enrolledStudents,
        ]);
    }

    public function getEnrollmentsForStudent(Student $student)
    {
        $enrolledCourses = $student->courses()->get();
        $enrolledCourseIds = $enrolledCourses->pluck('course_id');
        $availableCourses = Course::whereNotIn('course_id', $enrolledCourseIds)->get();

        return response()->json([
            'enrolled' => $enrolledCourses,
            'available' => $availableCourses,
        ]);
    }

    public function enrollCourseToStudent(Request $request, Student $student)
    {
        $request->validate(['course_ids' => 'required|array']);
        $courseIds = $request->input('course_ids');

        $coursesToAttach = [];
        foreach ($courseIds as $courseId) {
            $coursesToAttach[$courseId] = ['enroll_date' => now()];
        }
        $student->courses()->attach($coursesToAttach);

        $enrolledCourses = Course::whereIn('course_id', $courseIds)->get();

        return response()->json([
            'message' => 'Course(s) enrolled successfully!',
            'items' => $enrolledCourses,
        ]);
    }

    public function bulkUnenroll(Request $request)
    {
        $request->validate([
            'context' => 'required|string|in:courses,students',
            'context_id' => 'required|integer',
            'item_ids' => 'required|array',
        ]);

        $context = $request->input('context');
        $contextId = $request->input('context_id');
        $itemIds = $request->input('item_ids');

        if ($context === 'courses') {
            // Unenroll multiple students from one course
            $course = Course::findOrFail($contextId);
            $course->students()->detach($itemIds);
        } else { // context === 'students'
            // Unenroll multiple courses from one student
            $student = Student::findOrFail($contextId);
            $student->courses()->detach($itemIds);
        }

        return response()->json(['message' => 'Unenrollment successful!']);
    }
}
