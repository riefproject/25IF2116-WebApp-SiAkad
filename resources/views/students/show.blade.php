<x-app-layout>
    <x-slot name="title">Student Details</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">{{ $student->user->full_name }} (NIM: {{ $student->user->name }})</h1>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">NIM</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $student->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $student->user->full_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $student->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tahun Masuk</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $student->entry_year }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Jumlah Mata Kuliah Diambil</p>
                            <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $student->takes->count() }} Mata Kuliah</p>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center gap-4">
                        <a href="{{ route('students.index') }}">
                            <x-secondary-button>{{ __('Kembali ke Daftar Mahasiswa') }}</x-secondary-button>
                        </a>
                        <a href="{{ route('students.manageCourses', $student->student_id) }}">
                            <x-secondary-button>Kelola Mata Kuliah</x-secondary-button>
                        </a>
                        <a href="{{ route('students.edit', $student->student_id) }}">
                            <x-primary-button>{{ __('Ubah') }}</x-primary-button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
