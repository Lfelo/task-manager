<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Mail\TaskNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    // Web Methods
    
    public function index()
    {
        $tasks = Auth::user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateTaskRequest($request);
        
        // Combine date and time
        $dueDateTime = Carbon::createFromFormat(
            'Y-m-d H:i',
            $request->due_date.' '.$request->due_time
        );

        $task = new Task([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $dueDateTime,
            'status' => $validated['status'],
            'user_id' => auth()->id()
        ]);

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $task->attachment_path = $this->handleFileUpload($request);
        }

        $task->save();

        $this->logTaskAction($task, 'created');
        $this->sendNotification($task, 'created');

        return redirect()->route('tasks.index')
                       ->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        
        // Split the due_date into date and time components for the form
        $task->due_date_only = $task->due_date ? $task->due_date->format('Y-m-d') : null;
        $task->due_time_only = $task->due_date ? $task->due_date->format('H:i') : null;
        
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'required|date',
        'due_time' => 'required|date_format:H:i',
        'status' => 'required|in:pending,in_progress,completed',
    ]);

    // Combine date and time
    $task->due_date = Carbon::createFromFormat(
        'Y-m-d H:i',
        $request->due_date.' '.$request->due_time,
        config('app.timezone')
    )->setTimezone('UTC'); // Store in UTC

    
    $task->save();

    return redirect()->route('tasks.show', $task)
                   ->with('success', 'Task updated successfully!');
}

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $this->deleteAttachment($task);
        $task->delete();

        $this->logTaskAction($task, 'deleted');
        
        return redirect()->route('tasks.index')
               ->with('success', 'Task deleted successfully!');
    }

    // API Methods

    public function apiIndex()
    {
        $tasks = Auth::user()->tasks()->latest()->get();
        return $this->apiResponse($tasks);
    }

    public function apiShow(Task $task)
    {
        $this->authorize('view', $task);
        return $this->apiResponse($task);
    }

    public function apiStore(Request $request)
    {
        $validated = $this->validateApiTaskRequest($request);
        
        // For API, we expect a combined datetime string
        $taskData = $validated;
        $taskData['user_id'] = Auth::id();
        
        $task = Auth::user()->tasks()->create($taskData);
        
        $this->logTaskAction($task, 'api_created');
        $this->sendNotification($task, 'created');

        return $this->apiResponse($task, 201);
    }

    public function apiUpdate(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $this->validateApiTaskRequest($request);
        $task->update($validated);
        
        $this->logTaskAction($task, 'api_updated');
        $this->sendNotification($task, 'updated');

        return $this->apiResponse($task);
    }

    public function apiDestroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $this->deleteAttachment($task);
        $task->delete();
        
        $this->logTaskAction($task, 'api_deleted');
        
        return $this->apiResponse(null, 204);
    }

    // Helper Methods

    protected function validateTaskRequest(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'due_time' => 'required|date_format:H:i',
            'status' => 'required|in:pending,in_progress,completed',
            'attachment' => 'nullable|file|max:5120',
            'remove_attachment' => 'nullable|boolean'
        ]);
    }

    protected function validateApiTaskRequest(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
        ]);
    }

    protected function handleFileUpload(Request $request, Task $task = null)
    {
        if (!$request->hasFile('attachment')) {
            return $task->attachment_path ?? null;
        }

        // Delete old attachment if exists
        if ($task && $task->attachment_path) {
            Storage::disk('public')->delete($task->attachment_path);
        }

        return $request->file('attachment')->store('tasks/attachments', 'public');
    }

    protected function logTaskAction(Task $task, string $action)
    {
        Log::info("Task {$action}", [
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => $action
        ]);
    }

    protected function sendNotification(Task $task, string $action)
    {
        if (Auth::user()->email) {
            Mail::to(Auth::user()->email)
                ->queue(new TaskNotification($task, $action));
        }
    }

    protected function deleteAttachment(Task $task)
    {
        if ($task->attachment_path) {
            Storage::disk('public')->delete($task->attachment_path);
        }
    }

    protected function apiResponse($data, int $status = 200)
    {
        return response()->json([
            'success' => $status >= 200 && $status < 300,
            'data' => $data
        ], $status);
    }
}