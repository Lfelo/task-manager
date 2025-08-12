<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Tasks Card -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Tasks</p>
                <p class="text-2xl font-semibold">{{ $stats['total'] }}</p>
            </div>
        </div>
    </div>

    <!-- Other stat cards (completed, overdue, productivity) -->
    <!-- ... -->
</div>