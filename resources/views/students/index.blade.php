<x-app-layout>
    <x-slot name="title">Students</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Mahasiswa</h1>
                        <x-primary-button id="add-student-button">{{ __('Tambah Mahasiswa') }}</x-primary-button>
                    </div>

                    <div id="notification-student" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"></span>
                    </div>

                    <div class="mb-4">
                        <x-text-input id="student-search-input" type="text" name="search" placeholder="Search students by NIM, name, email, or year..." class="w-full md:w-1/2"/>
                    </div>

                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-center">NIM</th>
                                    <th scope="col" class="px-6 py-3 text-left">Nama Lengkap</th>
                                    <th scope="col" class="px-6 py-3 text-center">Email</th>
                                    <th scope="col" class="px-6 py-3 text-center">Tahun Masuk</th>
                                    <th scope="col" class="px-6 py-3 text-center">Mata Kuliah Diambil</th>
                                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="students-table-body" data-students="{{ json_encode($students) }}">
                                @forelse ($students as $student)
                                    <tr id="student-row-{{ $student->student_id }}" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <th scope="row" class="student-nim px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                            {{ $student->user->name }}
                                        </th>
                                        <td class="student-full_name px-6 py-4 text-left">
                                            {{ $student->user->full_name }}
                                        </td>
                                        <td class="student-email px-6 py-4 text-center">
                                            {{ $student->user->email }}
                                        </td>
                                        <td class="student-entry_year px-6 py-4 text-center">
                                            {{ $student->entry_year }}
                                        </td>
                                        <td class="student-courses px-6 py-4 text-center">
                                            {{ $student->takes_count }} Mata Kuliah
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('students.show', $student->student_id) }}">
                                                    <x-secondary-button>{{ __('Lihat') }}</x-secondary-button>
                                                </a>
                                                <x-primary-button class="edit-student-button" data-student-id="{{ $student->student_id }}">{{ __('Ubah') }}</x-primary-button>
                                                <x-danger-button class="delete-student-button" data-student-id="{{ $student->student_id }}" data-student-name="{{ $student->user->full_name }}">{{ __('Hapus') }}</x-danger-button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="no-students-row">
                                        <td colspan="6" class="px-6 py-4 text-center">
                                            Tidak ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Modal Container -->
                    <div id="modal-container-student" class="fixed inset-0 bg-gray-900 bg-opacity-50 dark:bg-opacity-80 flex items-center justify-center hidden">
                        <div id="modal-content-student" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-lg mx-auto">
                            <!-- Content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
