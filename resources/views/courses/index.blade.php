<x-app-layout>
    <x-slot name="title">Courses</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Mata Kuliah</h1>
        <a href="{{ route('courses.create') }}">
            <x-primary-button>{{ __('Tambah Mata Kuliah') }}</x-primary-button>
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $message }}</span>
        </div>
    @endif

    <div class="mb-4">
        <form action="{{ route('courses.index') }}" method="GET" class="flex items-center space-x-2">
            <x-text-input type="text" name="search" placeholder="Search courses..." value="{{ request('search') }}" class="flex-grow"/>
            <x-primary-button type="submit">Search</x-primary-button>
            @if(request('search'))
                <a href="{{ route('courses.index', request()->except('search', 'page')) }}" class="text-sm text-gray-400 hover:text-gray-200">Clear</a>
            @endif
        </form>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center">
                        <a href="{{ route('courses.index', array_merge(request()->query(), ['sort_by' => 'course_name', 'sort_direction' => (request('sort_by') === 'course_name' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                            Nama Mata Kuliah
                            @if (request('sort_by') === 'course_name')
                                @if (request('sort_direction') === 'asc')
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                @else
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col" class="px-6 py-3 text-center">
                        <a href="{{ route('courses.index', array_merge(request()->query(), ['sort_by' => 'credits', 'sort_direction' => (request('sort_by') === 'credits' && request('sort_direction') === 'asc' ? 'desc' : 'asc')])) }}" class="flex items-center justify-center">
                            SKS
                            @if (request('sort_by') === 'credits')
                                @if (request('sort_direction') === 'asc')
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                @else
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col" class="px-6 py-3 text-center">
                        Mahasiswa Terdaftar
                    </th>
                    <th scope="col" class="px-6 py-3 text-center">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-left">
                            {{ $course->course_name }}
                        </th>
                        <td class="px-6 py-4 text-center">
                            {{ $course->credits }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $course->takes->count() }} Mahasiswa
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('courses.show', $course->course_id) }}">
                                    <x-secondary-button>{{ __('Lihat') }}</x-secondary-button>
                                </a>
                                <a href="{{ route('courses.edit', $course->course_id) }}">
                                    <x-primary-button>{{ __('Ubah') }}</x-primary-button>
                                </a>
                                <form action="{{ route('courses.destroy', $course->course_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata kuliah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-danger-button type="submit">{{ __('Hapus') }}</x-danger-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td colspan="4" class="px-6 py-4 text-center">
                            Tidak ada data mata kuliah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
