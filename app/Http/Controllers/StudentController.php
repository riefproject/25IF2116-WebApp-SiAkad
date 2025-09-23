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
        $students = Student::with('user')->withCount('takes')->get();
        return view('students.index', compact('students'));
    }

    public function create(Request $request)
    {
        $student = null;
        if ($request->ajax()) {
            return view('students._form', compact('student'));
        }
        return view('students.create', compact('student'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users')->where(fn ($query) => $query->whereRaw('LOWER(name) = ?', [strtolower($request->name)]))],
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'entry_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
        ]);

        $user = User::create([
            'name' => strtolower($validatedData['name']),
            'full_name' => $validatedData['full_name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'student',
        ]);

        $student = Student::create([
            'student_id' => $user->id,
            'entry_year' => $validatedData['entry_year'],
        ]);

        if ($request->ajax()) {
            $student->load('user'); // Eager load user relationship
            $student->takes_count = 0; // Manually set count for the new student
            return response()->json(['success' => 'Student created successfully.', 'student' => $student]);
        }

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('takes');
        return view('students.show', compact('student'));
    }

    public function edit(Request $request, Student $student)
    {
        $student->load('user');
        if ($request->ajax()) {
            return view('students._form', compact('student'));
        }
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $user = $student->user;
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)->where(fn ($query) => $query->whereRaw('LOWER(name) = ?', [strtolower($request->name)]))],
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'entry_year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')+1),
        ]);

        $user->update([
            'name' => strtolower($validatedData['name']),
            'full_name' => $validatedData['full_name'],
            'email' => $validatedData['email'],
        ]);

        $student->update(['entry_year' => $validatedData['entry_year']]);

        if ($request->ajax()) {
            // Re-fetch the model from the database to ensure all data is fresh.
            $freshStudent = Student::with('user')->find($student->student_id);
            return response()->json(['success' => 'Student updated successfully.', 'student' => $freshStudent]);
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function destroy(Request $request, Student $student)
    {
        try {
            $user = $student->user;
            $student->delete();
            $user->delete();

            if ($request->ajax()) {
                return response()->json(['success' => 'Student deleted successfully.']);
            }

            return redirect()->route('students.index')->with('success', 'Student deleted successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to delete student.'], 500);
            }
            return redirect()->route('students.index')->with('error', 'Failed to delete student.');
        }
    }
}