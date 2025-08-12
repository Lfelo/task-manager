@foreach($tasks as $task)
<div class="mb-4 border-b pb-4 last:border-b-0">
    <a href="{{ route('tasks.show', $task) }}" class="block group">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-medium text-lg group-hover:text-blue-600">{{ $task->title }}</h3>
                @if($task->description)
                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($task->description, 50) }}</p>
                @endif
            </div>
            <span class="px-3 py-1 rounded-full text-xs {{ $task->status_classes }}">
                {{ $task->display_status }}
            </span>
        </div>
        
        <div class="mt-2 flex items-center text-sm text-gray-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>
                Due: {{ $task->due_date->format('M j, Y \a\t g:i A') }}
                @if($task->isOverdue())
                    <span class="text-red-500">(Overdue)</span>
                @elseif($task->isCompleted())
                    <span class="text-green-500">(Completed)</span>
                @endif
            </span>
        </div>
    </a>
</div>
@endforeach