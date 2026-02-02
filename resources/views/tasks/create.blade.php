@extends('layouts.app')

@section('title', 'Create New Task')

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
</style>
@endsection

@section('content')
<div class="form-container">
    <div class="content-card">
        <div class="form-header">
            <h1>Create New Task</h1>
            <p>Add a new task to your to-do list</p>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="title">Task Title *</label>
                <input type="text" name="title" id="title" class="form-control" 
                    value="{{ old('title') }}" required autofocus 
                    placeholder="Enter task title...">
                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" 
                        placeholder="Add more details about this task...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Task</button>
            </div>
        </form>
    </div>
</div>
@endsection