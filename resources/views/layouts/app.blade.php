<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SiAkad | {{ $title ?? 'Dashboard' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/courses-ajax.js', 'resources/js/students-ajax.js', 'resources/js/ui-helpers.js', 'resources/js/enrollment-modal.js'])
    </head>
    <body class="font-sans antialiased">
        <x-enrollment-management-modal />
        <div id="notification-container" class="fixed top-5 right-5 z-50 space-y-2"></div>

        <!-- Form Modal -->
        <div id="form-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 dark:bg-opacity-80 flex items-center justify-center hidden z-50">
            <div id="form-modal-content" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-2xl mx-auto">
                <!-- Content will be loaded here via AJAX -->
            </div>
        </div>

        <!-- Confirmation Modal -->
        <div id="confirmation-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 dark:bg-opacity-80 flex items-center justify-center hidden z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-md mx-auto p-6">
                <h3 id="confirmation-modal-title" class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4"></h3>
                <div id="confirmation-modal-body" class="text-sm text-gray-600 dark:text-gray-300 mb-6"></div>
                <div class="flex justify-end space-x-4">
                    <x-secondary-button id="confirmation-modal-cancel-btn">Batal</x-secondary-button>
                    <x-danger-button id="confirmation-modal-confirm-btn">Ya</x-danger-button>
                </div>
            </div>
        </div>

        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
