<x-modal name="enrollment-modal" maxWidth="4xl">
    <div class="p-6 bg-white dark:bg-gray-800" id="enrollment-modal-content">
        <div class="flex justify-between items-start">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100" id="enrollment-modal-title">Manage Enrollment</h2>
            <button @click="show = false" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="enrollment-notification" class="hidden my-4 px-4 py-2 rounded-md text-sm"></div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Available Items Panel -->
            <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg shadow-inner">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3" id="available-list-title">Available</h3>
                <input type="text" id="available-search" placeholder="Search..." class="w-full mb-3 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm text-gray-900 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500">
                <div id="available-list" class="h-64 overflow-y-auto space-y-2 pr-2"></div>
            </div>

            <!-- Enrolled Items Panel -->
            <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg shadow-inner">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3" id="enrolled-list-title">Currently Enrolled</h3>
                <div id="enrolled-list" class="h-64 overflow-y-auto space-y-2 pr-2"></div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <x-secondary-button @click="show = false">
                Done
            </x-secondary-button>
        </div>
    </div>
</x-modal>
