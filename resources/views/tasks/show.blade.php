<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Details: {{ $task->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Task Header -->
                    <div class="mb-8">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
                                <div class="flex items-center mt-2 text-sm text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>
                                        Created {{ $task->created_at->diffForHumans() }} • 
                                        Updated {{ $task->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $task->status_classes }}">
                                {{ $task->display_status }}
                            </span>
                        </div>
                    </div>

                    <!-- Task Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- Status Card -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">STATUS</h3>
                            <div class="flex items-center">
                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $task->status_classes }}">
                                    {{ $task->display_status }}
                                </span>
                                @if($task->isCompleted())
                                    <span class="ml-2 text-sm text-gray-500">
                                        on {{ $task->updated_at->format('M j, Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Due Date Card -->
                        <div class="mb-4">
    <h3 class="text-lg font-medium text-gray-900">Due Date</h3>
    <p class="text-gray-700">
        {{ $task->due_date->format('l, F j, Y \a\t g:i A') }}
        @if($task->due_date->isFuture())
            (Due in {{ $task->due_date->diffForHumans() }})
        @else
            (Was due {{ $task->due_date->diffForHumans() }})
        @endif
    </p>
</div>

                    <!-- Description Section -->
                    <div class="mb-8">
                        <h3 class="text-sm font-medium text-gray-500 mb-2">DESCRIPTION</h3>
                        <div class="prose max-w-none bg-gray-50 p-4 rounded-lg">
                            @if($task->description)
                                {!! nl2br(e($task->description)) !!}
                            @else
                                <p class="text-gray-400">No description provided</p>
                            @endif
                        </div>
                    </div>

                    <!-- Attachment Section -->
                    @if($task->attachment_path)
                        <div class="mb-8">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">ATTACHMENT</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    <a href="{{ $task->attachment_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">
                                        {{ basename($task->attachment_path) }}
                                    </a>
                                    <span class="ml-2 text-xs text-gray-500">
                                        ({{ Storage::disk('public')->size($task->attachment_path) }} KB)
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('tasks.index') }}" 
                           class="px-5 py-2.5 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                            Back to Tasks
                        </a>
                        <a href="{{ route('tasks.edit', $task) }}" 
                           class="px-5 py-2.5 bg-blue-600 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                            Edit Task
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>