<x-app-layout>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold mb-6">{{ $greeting }}</h1>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-gray-700 p-4 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-200">Total Mata Kuliah</h2>
                            <p class="text-3xl font-bold text-indigo-400">{{ $totalCourses }}</p>
                        </div>
                        <div class="bg-gray-700 p-4 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-200">Total Mahasiswa</h2>
                            <p class="text-3xl font-bold text-indigo-400">{{ $totalStudents }}</p>
                        </div>
                        <div class="bg-gray-700 p-4 rounded-lg shadow">
                            <h2 class="text-lg font-semibold text-gray-200">Total Enrollment</h2>
                            <p class="text-3xl font-bold text-indigo-400">{{ $totalEnrollments }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-4">Aksi Cepat</h2>
                        <div class="flex space-x-4">
                            <a href="{{ route('courses.create') }}">
                                <x-primary-button>Tambah Mata Kuliah Baru</x-primary-button>
                            </a>
                            <a href="{{ route('students.create') }}">
                                <x-primary-button>Tambah Mahasiswa Baru</x-primary-button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
