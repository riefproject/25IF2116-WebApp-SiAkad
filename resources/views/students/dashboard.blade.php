<x-app-layout>
    <x-slot name="title">Student Dashboard</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">
                    <h1 class="text-3xl font-bold mb-8">{{ $greeting }}, {{ Auth::user()->full_name }}!</h1>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <a href="{{ route('enroll.index') }}" class="block bg-gray-700 p-6 rounded-lg shadow-md hover:bg-gray-600 transition duration-200">
                            <h2 class="text-xl font-semibold text-gray-200 mb-2">Total Mata Kuliah Diambil</h2>
                            <p class="text-4xl font-bold text-indigo-400">{{ $enrolledCourses->count() }}</p>
                        </a>
                    </div>

                    <div class="mt-8">
                        <h2 class="text-2xl font-bold mb-4">Mata Kuliah Anda</h2>
                        @if ($enrolledCourses->isEmpty())
                            <p class="text-gray-400">Anda belum mengambil mata kuliah apapun. <a href="{{ route('enroll.index') }}" class="text-indigo-400 hover:text-indigo-300">Ambil mata kuliah sekarang!</a></p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($enrolledCourses as $course)
                                    <div class="bg-gray-700 rounded-lg shadow-md p-4 flex flex-col">
                                        <h3 class="text-xl font-bold text-indigo-300 mb-2">{{ $course->course_name }}</h3>
                                        <p class="text-gray-300 text-sm mb-4">Jumlah SKS: {{ $course->credits }}</p>
                                        <div class="mt-auto">
                                            <a href="{{ route('courses.show', $course->course_id) }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-3 rounded text-center transition duration-200 text-sm w-full">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-6">
                                {{ $enrolledCourses->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
