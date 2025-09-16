<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sortBy = $request->query('sort_by');
        $sortDirection = $request->query('sort_direction', 'asc');

        $query = Course::with('takes.student.user');

        // Apply search filter
        if ($search) {
            $query->where('course_name', 'like', '%' . $search . '%');
        }

        // Apply sorting
        if ($sortBy) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            // Default sort if none specified
            $query->orderBy('course_name', 'asc');
        }

        $courses = $query->get();

        return view('courses.index', compact('courses', 'search', 'sortBy', 'sortDirection'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses')->where(function ($query) use ($request) {
                    return $query->where('course_name', $request->course_name)
                                 ->where('credits', $request->credits);
                }),
            ],
            'credits' => 'required|integer',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
                        ->with('success','Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load('takes');
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'course_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses')->ignore($course->id)->where(function ($query) use ($request) {
                    return $query->where('course_name', $request->course_name)
                                 ->where('credits', $request->credits);
                }),
            ],
            'credits' => 'required|integer',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
                        ->with('success','Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
                        ->with('success','Course deleted successfully');
    }

    public function manageEnrollment(Course $course)
    {
        $enrolledStudents = $course->takes()->with('student.user')->get()->map(function ($take) {
            return $take->student;
        });

        $enrolledStudentIds = $enrolledStudents->pluck('student_id')->toArray();

        $availableStudents = \App\Models\Student::whereNotIn('student_id', $enrolledStudentIds)
                                            ->with('user')
                                            ->get();

        return view('courses.manage-enrollment', compact('course', 'enrolledStudents', 'availableStudents'));
    }

    public function enrollStudent(Request $request, Course $course)
    {
        $request->validate([
            'student_id' => 'required|exists:students,student_id',
        ]);

        // Check if student is already enrolled
        if ($course->takes()->where('student_id', $request->student_id)->exists()) {
            return back()->with('error', 'Student is already enrolled in this course.');
        }

        \App\Models\Take::create([
            'student_id' => $request->student_id,
            'course_id' => $course->course_id,
            'enroll_date' => now(),
        ]);

        return back()->with('success', 'Student enrolled successfully.');
    }

    public function unenrollStudent(Course $course, \App\Models\Student $student)
    {
        $take = \App\Models\Take::where('course_id', $course->course_id)
                                ->where('student_id', $student->student_id)
                                ->first();

        if ($take) {
            $take->delete();
            return back()->with('success', 'Student unenrolled successfully.');
        }

        return back()->with('error', 'Enrollment not found.');
    }
}