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

        $query = Course::withCount('takes');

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

    public function create(Request $request)
    {
        $course = null;
        if ($request->ajax()) {
            return view('courses._form', compact('course'));
        }
        return view('courses.create', compact('course'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_name' => [
                'required', 'string', 'max:255',
                Rule::unique('courses')->where(function ($query) use ($request) {
                    return $query->where('course_name', $request->course_name)
                                 ->where('credits', $request->credits);
                }),
            ],
            'credits' => 'required|integer|min:1',
        ]);

        $course = Course::create($validatedData);

        if ($request->ajax()) {
            $course->takes_count = 0; // Manually set count for the new course
            return response()->json(['success' => 'Course created successfully.', 'course' => $course]);
        }

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load('takes');
        return view('courses.show', compact('course'));
    }

    public function edit(Request $request, Course $course)
    {
        if ($request->ajax()) {
            return view('courses._form', compact('course'));
        }
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validatedData = $request->validate([
            'course_name' => [
                'required', 'string', 'max:255',
                Rule::unique('courses')->ignore($course->id, 'course_id')->where(function ($query) use ($request) {
                    return $query->where('course_name', $request->course_name)
                                 ->where('credits', $request->credits);
                }),
            ],
            'credits' => 'required|integer|min:1',
        ]);

        $course->update($validatedData);
        $course->refresh(); // Refresh to get the latest data included computed properties if any

        if ($request->ajax()) {
            return response()->json(['success' => 'Course updated successfully.', 'course' => $course]);
        }

        return redirect()->route('courses.index')->with('success', 'Course updated successfully');
    }

    public function destroy(Request $request, Course $course)
    {
        try {
            $course->delete();
            if ($request->ajax()) {
                return response()->json(['success' => 'Course deleted successfully.']);
            }
            return redirect()->route('courses.index')->with('success', 'Course deleted successfully');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to delete course.'], 500);
            }
            return redirect()->route('courses.index')->with('error', 'Failed to delete course.');
        }
    }
}