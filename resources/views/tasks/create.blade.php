@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Create New Task</h1>

        <form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Title Field -->
            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-medium mb-2">Title*</label>
                <input type="text" id="title" name="title" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="{{ old('title') }}">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description Field -->
            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <!-- Due Date & Time Fields -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Due Date & Time*</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Date Input -->
                    <div>
                        <input type="date" id="due_date" name="due_date" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('due_date') }}">
                        @error('due_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Time Input -->
                    <div>
                        <input type="time" id="due_time" name="due_time" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('due_time', '00:00') }}">
                        @error('due_time')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Status Field -->
            <div class="mb-6">
                <label for="status" class="block text-gray-700 font-medium mb-2">Status</label>
                <select id="status" name="status"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <!-- File Upload Field -->
            <div class="mb-6">
                <label for="attachment" class="block text-gray-700 font-medium mb-2">Attachment</label>
                <input type="file" id="attachment" name="attachment"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-gray-500 text-sm mt-1">Max file size: 5MB (Images, PDF, Word, Excel)</p>
                @error('attachment')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('tasks.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    Create Task
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Format the date display to match dd/mm/yyyy while still storing as yyyy-mm-dd
    document.getElementById('due_date').addEventListener('change', function(e) {
        if (e.target.value) {
            const [year, month, day] = e.target.value.split('-');
            e.target.value = `${year}-${month}-${day}`; // Still maintains proper format for form submission
        }
    });
</script>
@endsection