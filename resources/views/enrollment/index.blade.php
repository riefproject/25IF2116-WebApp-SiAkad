<x-app-layout>
    <x-slot name="title">Enrollment</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">
                    <h1 class="text-2xl font-bold mb-6">Course Enrollment</h1>

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <div class="font-bold">{{ __('Whoops! Something went wrong.') }}</div>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="bg-green-500 text-white font-bold py-2 px-4 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-500 text-white font-bold py-2 px-4 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div x-data="{ tab: 'my_enrollment' }">
                        <div class="border-b border-gray-700">
                            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                <button @click="tab = 'my_enrollment'"
                                    :class="{ 'border-indigo-500 text-indigo-400': tab === 'my_enrollment', 'border-transparent text-gray-400 hover:text-gray-200 hover:border-gray-500': tab !== 'my_enrollment' }"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                    My Enrollment
                                </button>
                                <button @click="tab = 'enrollment_list'"
                                    :class="{ 'border-indigo-500 text-indigo-400': tab === 'enrollment_list', 'border-transparent text-gray-400 hover:text-gray-200 hover:border-gray-500': tab !== 'enrollment_list' }"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                    Enrollment List
                                </button>
                            </nav>
                        </div>

                        <div x-show="tab === 'my_enrollment'" class="mt-8">
                            {{-- My Enrolled Courses Section --}}
                            <h2 class="text-xl font-bold mb-4">My Enrolled Courses</h2>
                            @if ($enrolledCoursesWithPivot->isEmpty())
                                <p class="text-gray-400">You are not currently enrolled in any courses.</p>
                            @else
                                <div class="mt-6 overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-700">
                                        <thead class="bg-gray-700">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">
                                                    <a href="{{ route('enroll.index', array_merge(request()->query(), ['sort_by' => 'course_name', 'sort_direction' => (request('sort_by') === 'course_name' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                                                        Course Name
                                                        @if (request('sort_by') === 'course_name')
                                                            @if (request('sort_direction') === 'asc')
                                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                                            @else
                                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                            @endif
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">
                                                    <a href="{{ route('enroll.index', array_merge(request()->query(), ['sort_by' => 'credits', 'sort_direction' => (request('sort_by') === 'credits' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                                                        Credits
                                                        @if (request('sort_by') === 'credits')
                                                            @if (request('sort_direction') === 'asc')
                                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                                            @else
                                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                            @endif
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">Enroll Date</th>
                                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                                            @foreach ($enrolledCoursesWithPivot as $course)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-left">{{ $course->course_name }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-center">{{ $course->credits }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-center">{{ $course->pivot->enroll_date }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                                        <a href="{{ route('courses.show', $course->course_id) }}" class="text-indigo-400 hover:text-indigo-300">View Details</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <div x-show="tab === 'enrollment_list'" class="mt-8">
                            {{-- Available Courses Section --}}
                            <h2 class="text-xl font-bold mb-4">Available Courses</h2>
                            <div class="mb-4">
                                <form action="{{ route('enroll.index') }}" method="GET" class="flex items-center space-x-2">
                                    <x-text-input type="text" name="search" placeholder="Search courses..." value="{{ request('search') }}" class="flex-grow"/>
                                    <x-primary-button type="submit">Search</x-primary-button>
                                    @if(request('search'))
                                        <a href="{{ route('enroll.index', request()->except('search')) }}" class="text-sm text-gray-400 hover:text-gray-200">Clear</a>
                                    @endif
                                </form>
                            </div>

                            @if ($availableCourses->isEmpty())
                                <p class="text-gray-400">No new courses available for enrollment.</p>
                            @else
                                <form action="{{ route('enroll.store') }}" method="POST" class="mt-6">
                                    @csrf
                                    <div class="mt-6 overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-700">
                                            <thead class="bg-gray-700">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">
                                                        <input type="checkbox" id="selectAllCourses" class="form-checkbox h-5 w-5 text-indigo-600 transition duration-150 ease-in-out">
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">
                                                        <a href="{{ route('enroll.index', array_merge(request()->query(), ['sort_by' => 'course_name', 'sort_direction' => (request('sort_by') === 'course_name' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                                                            Course Name
                                                            @if (request('sort_by') === 'course_name')
                                                                @if (request('sort_direction') === 'asc')
                                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                                                @else
                                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                                @endif
                                                            @endif
                                                        </a>
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">
                                                        <a href="{{ route('enroll.index', array_merge(request()->query(), ['sort_by' => 'credits', 'sort_direction' => (request('sort_by') === 'credits' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                                                            Credits
                                                            @if (request('sort_by') === 'credits')
                                                                @if (request('sort_direction') === 'asc')
                                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                                                @else
                                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                                @endif
                                                            @endif
                                                        </a>
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-200 uppercase tracking-wider">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                                @foreach ($availableCourses as $course)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                                            <input type="checkbox" name="courses[]" value="{{ $course->course_id }}"
                                                                class="course-checkbox form-checkbox h-5 w-5 text-indigo-600 transition duration-150 ease-in-out">
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-left">{{ $course->course_name }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-center">{{ $course->credits }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-gray-100 text-center">
                                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                                Available
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-6">
                                        <x-primary-button type="submit">Enroll Selected Courses</x-primary-button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('selectAllCourses').addEventListener('change', function(e) {
                let checkboxes = document.querySelectorAll('.course-checkbox:not(:disabled)');
                for (let i = 0; i < checkboxes.length; i++) {
                    checkboxes[i].checked = e.target.checked;
                }
            });
        </script>
    @endpush
</x-app-layout>