<x-app-layout>
    <x-slot name="title">Students</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Mahasiswa</h1>
                        <a href="{{ route('students.create') }}">
                            <x-primary-button>{{ __('Tambah Mahasiswa') }}</x-primary-button>
                        </a>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ $message }}</span>
                        </div>
                    @endif

                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        NIM
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Nama Lengkap
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Email
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Tahun Masuk
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Mata Kuliah Diambil
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">
                                            {{ $student->user->name }}
                                        </th>
                                        <td class="px-6 py-4 text-left">
                                            {{ $student->user->full_name }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $student->user->email }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $student->entry_year }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $student->takes->count() }} Mata Kuliah
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('students.show', $student->student_id) }}">
                                                    <x-secondary-button>{{ __('Lihat') }}</x-secondary-button>
                                                </a>
                                                <a href="{{ route('students.edit', $student->student_id) }}">
                                                    <x-primary-button>{{ __('Ubah') }}</x-primary-button>
                                                </a>
                                                <form action="{{ route('students.destroy', $student->student_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button type="submit">{{ __('Hapus') }}</x-danger-button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td colspan="6" class="px-6 py-4 text-center">
                                            Tidak ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
