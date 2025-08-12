<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-xl font-semibold mb-4">Recent Tasks</h2>
        @if($recentTasks->isEmpty())
            <p class="text-gray-500">No recent tasks found.</p>
        @else
            <div class="space-y-4">
                @foreach($recentTasks as $task)
                    <!-- Task item -->
                @endforeach
            </div>
        @endif
    </div>
</div>