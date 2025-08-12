<!DOCTYPE html>
<html>
<head>
    <title>Task Notification</title>
</head>
<body>
    <h1>Task {{ ucfirst($action) }}</h1>
    
    <p>Your task "{{ $task->title }}" has been {{ $action }}.</p>
    
    <h2>Task Details:</h2>
    <ul>
        <li><strong>Title:</strong> {{ $task->title }}</li>
        <li><strong>Description:</strong> {{ $task->description ?? 'N/A' }}</li>
        <li><strong>Due Date:</strong> {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A' }}</li>
        <li><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</li>
    </ul>
    
    <p>Thank you for using our application!</p>
</body>
</html>