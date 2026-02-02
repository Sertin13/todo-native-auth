@extends('layouts.app')

@section('title', 'My Tasks')

@section('styles')
<style>
    .tasks-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .tasks-header h1 {
        font-size: 32px;
        color: #2d3748;
    }

    .tasks-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .task-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 5px solid #667eea;
        transition: all 0.3s;
    }

    .task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .task-card.completed {
        border-left-color: #48bb78;
        opacity: 0.7;
    }

    .task-title {
        font-size: 20px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 10px;
    }

    .task-card.completed .task-title {
        text-decoration: line-through;
    }

    .task-description {
        color: #718096;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .task-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
    }

    .task-date {
        font-size: 13px;
        color: #a0aec0;
    }

    .task-actions {
        display: flex;
        gap: 10px;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 14px;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #a0aec0;
    }

    .empty-state h3 {
        font-size: 24px;
        color: #4a5568;
        margin-bottom: 15px;
    }

    .task-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .task-status.pending {
        background: #fed7d7;
        color: #742a2a;
    }

    .task-status.completed {
        background: #c6f6d5;
        color: #22543d;
    }
</style>
@endsection

@section('content')
<div class="content-card">
    <div class="tasks-header">
        <h1>My Tasks ({{ $tasks->count() }})</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
    </div>

    @if($tasks->count() > 0)
        <div class="tasks-grid">
            @foreach($tasks as $task)
                <div class="task-card {{ $task->completed ? 'completed' : '' }}">
                    <span class="task-status {{ $task->completed ? 'completed' : 'pending' }}">
                        {{ $task->completed ? 'Completed' : 'Pending' }}
                    </span>
                    <div class="task-title">{{ $task->title }}</div>
                    <div class="task-description">
                        {{ $task->description ?? 'No description provided.' }}
                    </div>
                    <div class="task-footer">
                        <div class="task-date">
                            {{ $task->created_at->format('M d, Y') }}
                        </div>
                        <div class="task-actions">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-secondary btn-sm">
                                Edit
                            </a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" 
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <h3>No tasks yet!</h3>
            <p>Create your first task to get started.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary" style="margin-top: 20px;">
                Create First Task
            </a>
        </div>
    @endif
</div>
@endsection