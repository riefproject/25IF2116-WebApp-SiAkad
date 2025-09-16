<x-app-layout>
    <x-slot name="title">Edit Course</x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">Ubah Mata Kuliah: {{ $course->course_name }}</h1>

                    @if ($errors->any())
                        <div class="mb-4">
                            <div class="font-medium text-red-600 dark:text-red-400">{{ __('Whoops! Something went wrong.') }}</div>
                            <ul class="mt-3 list-disc list-inside text-sm text-red-600 dark:text-red-400">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('courses.update', $course->course_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            <div>
                                <x-input-label for="course_name" :value="__('Nama Mata Kuliah')" />
                                <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full" :value="old('course_name', $course->course_name)" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('course_name')" />
                            </div>

                            <div>
                                <x-input-label for="credits" :value="__('SKS')" />
                                <x-text-input id="credits" name="credits" type="number" class="mt-1 block w-full" :value="old('credits', $course->credits)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('credits')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                                <a href="{{ route('courses.index') }}">
                                    <x-secondary-button>{{ __('Batal') }}</x-secondary-button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
