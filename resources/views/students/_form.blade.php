<form id="student-form" action="{{ $student ? route('students.update', $student->student_id) : route('students.store') }}" method="POST" class="p-6">
    @csrf
    @if($student)
        @method('PUT')
    @endif
    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
        {{ $student ? 'Edit Mahasiswa' : 'Tambah Mahasiswa Baru' }}
    </h2>

    <div class="space-y-4">
        <div>
            <x-input-label for="name" :value="__('NIM')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $student->user->name ?? '')" required autofocus />
            <span id="name_error" class="text-sm text-red-600"></span>
        </div>

        <div>
            <x-input-label for="full_name" :value="__('Nama Lengkap')" />
            <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $student->user->full_name ?? '')" required />
            <span id="full_name_error" class="text-sm text-red-600"></span>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $student->user->email ?? '')" required />
            <span id="email_error" class="text-sm text-red-600"></span>
        </div>

        @if(!$student)
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
            <span id="password_error" class="text-sm text-red-600"></span>
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
        </div>
        @endif

        <div>
            <x-input-label for="entry_year" :value="__('Tahun Masuk')" />
            <x-text-input id="entry_year" name="entry_year" type="number" class="mt-1 block w-full" :value="old('entry_year', $student->entry_year ?? '')" required />
            <span id="entry_year_error" class="text-sm text-red-600"></span>
        </div>
    </div>

    <div class="flex justify-end mt-6">
        <x-secondary-button id="cancel-button">{{ __('Batal') }}</x-secondary-button>
        <x-primary-button type="submit" class="ms-3">{{ __('Simpan') }}</x-primary-button>
    </div>
</form>
