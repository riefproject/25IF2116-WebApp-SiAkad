<x-app-layout>
    <x-slot name="title">Manage Student Courses</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold mb-6">Manage Courses for: {{ $student->user->full_name ?? $student->user->name }}</h1>

                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ $message }}</span>
                        </div>
                    @endif

                    @if ($message = Session::get('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ $message }}</span>
                        </div>
                    @endif

                    <div class="mb-8">
                        <h2 class="text-xl font-semibold mb-4">Enrolled Courses</h2>
                        @if ($enrolledCourses->isEmpty())
                            <p class="text-gray-400">This student is not currently enrolled in any courses.</p>
                        @else
                            <ul class="divide-y divide-gray-700">
                                @foreach ($enrolledCourses as $course)
                                    <li class="py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between">
                                        <span>{{ $course->course_name }} ({{ $course->credits }} SKS)</span>
                                        <form action="{{ route('students.unenrollCourse', ['student' => $student->student_id, 'course' => $course->course_id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to unenroll this course from the student?');">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit">Unenroll</x-danger-button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold mb-4">Enroll in New Course</h2>
                        @if ($availableCourses->isEmpty())
                            <p class="text-gray-400">No courses available to enroll this student in.</p>
                        @else
                            <form action="{{ route('students.enrollCourse', $student->student_id) }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                                @csrf
                                <select name="course_id" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                                    <option value="">Select a course</option>
                                    @foreach ($availableCourses as $course)
                                        <option value="{{ $course->course_id }}">{{ $course->course_name }} ({{ $course->credits }} SKS)</option>
                                    @endforeach
                                </select>
                                <x-primary-button type="submit">Enroll Course</x-primary-button>
                            </form>
                        @endif
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('students.index') }}" class="text-indigo-400 hover:text-indigo-300">Back to Student List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
