<x-app-layout>
    <x-slot name="title">Courses</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Mata Kuliah</h1>
        <x-primary-button id="add-course-button">{{ __('Tambah Mata Kuliah') }}</x-primary-button>
    </div>

    <div id="notification" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline"></span>
    </div>

    <div class="mb-4">
        <x-text-input id="course-search-input" type="text" name="search" placeholder="Search courses by name or credits..." class="w-full md:w-1/2"/>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left">Nama Mata Kuliah</th>
                    <th scope="col" class="px-6 py-3 text-center">SKS</th>
                    <th scope="col" class="px-6 py-3 text-center">Mahasiswa Terdaftar</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="courses-table-body" data-courses="{{ json_encode($courses) }}">
                @forelse ($courses as $course)
                    <tr id="course-row-{{ $course->course_id }}" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="course-name px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-left">
                            {{ $course->course_name }}
                        </th>
                        <td class="course-credits px-6 py-4 text-center">
                            {{ $course->credits }}
                        </td>
                        <td class="course-students px-6 py-4 text-center">
                            {{ $course->takes_count }} Mahasiswa
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('courses.show', $course->course_id) }}">
                                    <x-secondary-button>{{ __('Lihat') }}</x-secondary-button>
                                </a>
                                <x-primary-button class="edit-course-button" data-course-id="{{ $course->course_id }}">{{ __('Ubah') }}</x-primary-button>
                                <x-danger-button class="delete-course-button" data-course-id="{{ $course->course_id }}" data-course-name="{{ $course->course_name }}">{{ __('Hapus') }}</x-danger-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="no-courses-row">
                        <td colspan="4" class="px-6 py-4 text-center">
                            Tidak ada data mata kuliah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Container -->
    <div id="modal-container" class="fixed inset-0 bg-gray-900 bg-opacity-50 dark:bg-opacity-80 flex items-center justify-center hidden">
        <div id="modal-content" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-lg mx-auto">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>
</x-app-layout>
