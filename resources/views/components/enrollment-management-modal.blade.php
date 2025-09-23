
<x-modal name="enrollment-modal" maxWidth="5xl">
    <div class="p-6 bg-white dark:bg-gray-800" id="enrollment-modal-content">
        <div class="flex justify-between items-start">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100" id="enrollment-modal-title">
                Manage Enrollment
            </h2>
            <button x-on:click="$dispatch('close')" class="text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="enrollment-notification" class="hidden my-4"></div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Available Panel --}}
            <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg shadow-inner flex flex-col">
                <h3 class="text-lg font-semibold text-white" id="available-list-title">Available</h3>
                <div class="mt-4">
                    <x-text-input id="available-search" class="block w-full" type="text" placeholder="Search..." />
                </div>
                <div class="mt-2 border dark:border-gray-700 rounded-lg overflow-hidden flex flex-col flex-grow">
                    <div class="overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead id="available-list-header" class="bg-gray-100 dark:bg-gray-800 sticky top-0">
                                {{-- Header will be injected by JavaScript --}}
                            </thead>
                            <tbody id="available-list" class="divide-y divide-gray-200 dark:divide-gray-700">
                                {{-- Items will be injected by JavaScript --}}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <x-primary-button id="enroll-selected-button" class="w-full justify-center" disabled>
                        Enroll Selected
                    </x-primary-button>
                </div>
            </div>

            {{-- Enrolled Panel --}}
            <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg shadow-inner flex flex-col">
                <h3 class="text-lg font-semibold text-white" id="enrolled-list-title">Enrolled</h3>
                <div class="mt-4 border dark:border-gray-700 rounded-lg overflow-hidden flex flex-col flex-grow">
                    <div class="overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead id="enrolled-list-header" class="bg-gray-100 dark:bg-gray-800 sticky top-0">
                                {{-- Header will be injected by JavaScript --}}
                            </thead>
                            <tbody id="enrolled-list" class="divide-y divide-gray-200 dark:divide-gray-700">
                                {{-- Items will be injected by JavaScript --}}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <x-danger-button id="unenroll-selected-button" class="w-full justify-center" disabled>
                        Unenroll Selected
                    </x-danger-button>
                </div>
            </div>
        </div>
    </div>
</x-modal>
