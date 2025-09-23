<x-app-layout>
    <x-slot name="title">Course Details</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 id="course-show-name" class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">{{ $course->course_name }}</h1>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Mata Kuliah</p>
                            <p id="course-show-name-p" class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $course->course_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">SKS</p>
                            <p id="course-show-credits" class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $course->credits }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Jumlah Mahasiswa Terdaftar</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $course->takes->count() }} Mahasiswa</p>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center gap-4">
                        <a href="{{ route('courses.index') }}">
                            <x-secondary-button>{{ __('Kembali ke Daftar Mata Kuliah') }}</x-secondary-button>
                        </a>
                        <x-primary-button
                            data-modal-trigger="enrollment"
                            data-context="courses"
                            data-id="{{ $course->course_id }}"
                            data-name="{{ $course->course_name }}">
                            {{ __('Kelola Mahasiswa') }}
                        </x-primary-button>
                        <x-primary-button
                            class="edit-course-button"
                            data-course-id="{{ $course->course_id }}">
                            {{ __('Ubah') }}
                        </x-primary-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
