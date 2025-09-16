<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sortBy = $request->query('sort_by');
        $sortDirection = $request->query('sort_direction', 'asc');

        $query = Student::with('user', 'takes.course');

        // Apply search filter
        if ($search) {
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', '%' . $search . '%')
                          ->orWhere('full_name', 'like', '%' . $search . '%')
                          ->orWhere('email', 'like', '%' . $search . '%');
            })->orWhere('entry_year', 'like', '%' . $search . '%');
        }

        // Apply sorting
        if ($sortBy) {
            if (in_array($sortBy, ['name', 'full_name', 'email'])) {
                $query->join('users', 'students.student_id', '=', 'users.id')
                      ->orderBy('users.' . $sortBy, $sortDirection)
                      ->select('students.*'); // Select students.* to avoid ambiguous column issues
            } else {
                $query->orderBy($sortBy, $sortDirection);
            }
        } else {
            // Default sort if none specified
            $query->orderBy('entry_year', 'desc');
        }

        $students = $query->get();

        return view('students.index', compact('students', 'search', 'sortBy', 'sortDirection'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->where(function ($query) use ($request) {
                    return $query->whereRaw('LOWER(name) = ?', [strtolower($request->name)]);
                }),
            ],
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'entry_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
        ]);

        $user = User::create([
            'name' => strtolower($request->name),
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        Student::create([
            'student_id' => $user->id,
            'entry_year' => $request->entry_year,
        ]);

        return redirect()->route('students.index')
                        ->with('success','Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('takes');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($student->user->id)->where(function ($query) use ($request) {
                    return $query->whereRaw('LOWER(name) = ?', [strtolower($request->name)]);
                }),
            ],
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$student->user->id,
            'entry_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
        ]);

        $user = $student->user;
        $user->update([
            'name' => strtolower($request->name),
            'full_name' => $request->full_name,
            'email' => $request->email,
        ]);

        $student->update([
            'entry_year' => $request->entry_year,
        ]);

        return redirect()->route('students.index')
                        ->with('success','Student updated successfully');
    }

    public function destroy(Student $student)
    {
        $user = $student->user;
        $student->delete();
        $user->delete();

        return redirect()->route('students.index')
                        ->with('success','Student deleted successfully');
    }

    public function manageCourses(Student $student)
    {
        $enrolledCourses = $student->takes()->with('course')->get()->map(function ($take) {
            return $take->course;
        });

        $enrolledCourseIds = $enrolledCourses->pluck('course_id')->toArray();

        $availableCourses = \App\Models\Course::whereNotIn('course_id', $enrolledCourseIds)->get();

        return view('students.manage-courses', compact('student', 'enrolledCourses', 'availableCourses'));
    }

    public function enrollCourse(Request $request, Student $student)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,course_id',
        ]);

        // Check if student is already enrolled in this course
        if ($student->takes()->where('course_id', $request->course_id)->exists()) {
            return back()->with('error', 'Student is already enrolled in this course.');
        }

        \App\Models\Take::create([
            'student_id' => $student->student_id,
            'course_id' => $request->course_id,
            'enroll_date' => now(),
        ]);

        return back()->with('success', 'Course enrolled successfully.');
    }

    public function unenrollCourse(Student $student, \App\Models\Course $course)
    {
        $take = \App\Models\Take::where('student_id', $student->student_id)
                                ->where('course_id', $course->course_id)
                                ->first();

        if ($take) {
            $take->delete();
            return back()->with('success', 'Course unenrolled successfully.');
        }

        return back()->with('error', 'Enrollment not found.');
    }
}