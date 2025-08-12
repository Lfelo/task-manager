<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Your Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="btn-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                New Task
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Task Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tasks as $task)
                <a href="{{ route('tasks.show', $task) }}" class="block">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 border-l-4 @if($task->status == 'completed') border-green-500 @elseif($task->status == 'in_progress') border-blue-500 @else border-yellow-500 @endif">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-bold text-gray-800">{{ $task->title }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold @if($task->status == 'completed') bg-green-100 text-green-800 @elseif($task->status == 'in_progress') bg-blue-100 text-blue-800 @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </div>
                            
                            @if($task->description)
                            <p class="mt-3 text-gray-600">{{ Str::limit($task->description, 100) }}</p>
                            @endif
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center text-sm text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>
                                        @if($task->due_date)
                                            {{ $task->due_date->setTimezone('Asia/Kuala_Lumpur')->format('l, j F Y \a\t g:i A') }}
                                        @else
                                            Tiada tarikh akhir
                                        @endif
                                    </span>
                                </div>
                                @if($task->due_date)
                                <div class="text-xs @if($task->isOverdue()) text-red-500 @else text-gray-500 @endif">
                                    ({{ $task->time_remaining }})
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            
            @if($tasks->isEmpty())
            <div class="text-center py-12 bg-white rounded-lg shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No tasks yet</h3>
                <p class="mt-1 text-gray-500">Get started by creating your first task</p>
                <div class="mt-6">
                    <a href="{{ route('tasks.create') }}" class="btn-primary inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Create Task
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>