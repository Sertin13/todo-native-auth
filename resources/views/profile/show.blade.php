@extends('layouts.app')

@section('title', 'My Profile')

@section('styles')
<style>
    .profile-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .profile-avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 42px;
        margin: 0 auto 20px;
    }

    .profile-header h1 {
        font-size: 32px;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .profile-header p {
        color: #718096;
        font-size: 16px;
    }
</style>
@endsection

@section('content')
<div class="profile-container">
    <div class="content-card">
        <div class="profile-header">
            <div class="profile-avatar-large">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h1>{{ $user->name }}</h1>
            <p>{{ $user->email }}</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">New Password (leave blank to keep current)</label>
                <input type="password" name="password" id="password" class="form-control">
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" name="password_confirmation" 
                       id="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Update Profile
            </button>
        </form>
    </div>
</div>
@endsection