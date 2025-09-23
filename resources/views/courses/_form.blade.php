<form id="course-form" action="{{ $course ? route('courses.update', $course->course_id) : route('courses.store') }}" method="POST" class="p-6">
    @csrf
    @if($course)
        @method('PUT')
    @endif
    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
        {{ $course ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru' }}
    </h2>

    <div class="mb-4">
        <x-input-label for="course_name" :value="__('Nama Mata Kuliah')" />
        <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full" :value="old('course_name', $course ? $course->course_name : '')" required autofocus />
        <x-input-error :messages="$errors->get('course_name')" class="mt-2" />
        <span id="course_name_error" class="text-sm text-red-600"></span>
    </div>

    <div class="mb-6">
        <x-input-label for="credits" :value="__('SKS')" />
        <x-text-input id="credits" name="credits" type="number" class="mt-1 block w-full" :value="old('credits', $course ? $course->credits : '')" required />
        <x-input-error :messages="$errors->get('credits')" class="mt-2" />
        <span id="credits_error" class="text-sm text-red-600"></span>
    </div>

    <div class="flex justify-end">
        <x-secondary-button id="cancel-button">{{ __('Batal') }}</x-secondary-button>
        <x-primary-button type="submit" class="ms-3">{{ __('Simpan') }}</x-primary-button>
    </div>
</form>
