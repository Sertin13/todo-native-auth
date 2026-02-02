@extends('layouts.app')

@section('title', 'Edit Task')

@section('styles')
<style>
    .form-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .form-header {
        margin-bottom: 30px;
    }

    .form-header h1 {
        font-size: 32px;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #718096;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .form-actions .btn {
        flex: 1;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px;
        background: #f7fafc;
        border-radius: 10px;
        margin-bottom: 25px;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 24px;
        height: 24px;
        cursor: pointer;
    }

    .checkbox-wrapper label {
        margin: 0;
        cursor: pointer;
        font-weight: 500;
        color: #2d3748;
        font-size: 16px;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <div class="content-card">
        <div class="form-header">
            <h1>Edit Task</h1>
            <p>Update your task details</p>
        </div>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Task Title *</label>
                <input type="text" name="title" id="title" class="form-control" 
                    value="{{ old('title', $task->title) }}" required autofocus>
                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="checkbox-wrapper">
                <input type="checkbox" name="completed" id="completed" 
                    {{ old('completed', $task->completed) ? 'checked' : '' }}>
                <label for="completed">Mark this task as completed</label>
            </div>

            <div class="form-actions">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Task</button>
            </div>
        </form>
    </div>
</div>
@endsection