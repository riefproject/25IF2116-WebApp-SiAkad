<x-app-layout>
    <x-slot name="title">Manage Enrollment</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold mb-6">Manage Enrollment for: {{ $course->course_name }}</h1>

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
                        <h2 class="text-xl font-semibold mb-4">Enrolled Students</h2>
                        @if ($enrolledStudents->isEmpty())
                            <p class="text-gray-400">No students are currently enrolled in this course.</p>
                        @else
                            <ul class="divide-y divide-gray-700">
                                @foreach ($enrolledStudents as $student)
                                    <li class="py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between">
                                        <span>{{ $student->user->full_name }} (NIM: {{ $student->user->name }})</span>
                                        <form action="{{ route('courses.unenrollStudent', ['course' => $course->course_id, 'student' => $student->student_id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to unenroll this student?');">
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
                        <h2 class="text-xl font-semibold mb-4">Enroll New Student</h2>
                        @if ($availableStudents->isEmpty())
                            <p class="text-gray-400">No students available to enroll.</p>
                        @else
                            <form action="{{ route('courses.enrollStudent', $course->course_id) }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                                @csrf
                                <select name="student_id" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                                    <option value="">Select a student</option>
                                    @foreach ($availableStudents as $student)
                                        <option value="{{ $student->student_id }}">{{ $student->user->full_name }} (NIM: {{ $student->user->name }})</option>
                                    @endforeach
                                </select>
                                <x-primary-button type="submit">Enroll Student</x-primary-button>
                            </form>
                        @endif
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('courses.index') }}" class="text-indigo-400 hover:text-indigo-300">Back to Course List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
