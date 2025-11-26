@extends('layouts.app')

@section('title', 'Edit User')

@section('styles')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
    }
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #0066cc;
        text-decoration: none;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    h1 {
        margin-bottom: 20px;
    }
    .user-info {
        background-color: #f0f0f0;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .user-info p {
        margin: 5px 0;
        color: #555;
    }
    form {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    input, select {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .button-group {
        display: flex;
        gap: 10px;
    }
    button {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover {
        background-color: #45a049;
    }
    .cancel-btn {
        background-color: #999;
    }
    .cancel-btn:hover {
        background-color: #777;
    }
</style>
@endsection

@section('content')
    <div class="form-container">
        <a href="{{ route('users.index') }}" class="back-link">← Back to Users List</a>
        
        <h1>Edit User</h1>
        
        <div class="user-info">
            <p><strong>Editing:</strong> {{ $user['name'] }}</p>
            <p><strong>User ID:</strong> #{{ $user['id'] }}</p>
        </div>
        
        <form action="{{ route('users.update', $user['id']) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="{{ $user['name'] }}">
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ $user['email'] }}">
            </div>
            
            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role">
                    <option value="">Select Role</option>
                    <option value="Administrator" {{ $user['role'] == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="Developer" {{ $user['role'] == 'Developer' ? 'selected' : '' }}>Developer</option>
                    <option value="Designer" {{ $user['role'] == 'Designer' ? 'selected' : '' }}>Designer</option>
                    <option value="Project Manager" {{ $user['role'] == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="joined_date">Joined Date:</label>
                <input type="date" id="joined_date" name="joined_date" value="{{ $user['joined_date'] }}">
            </div>
            
            <div class="button-group">
                <button type="submit">Update User</button>
                <a href="{{ route('users.index') }}" style="text-decoration: none;">
                    <button type="button" class="cancel-btn">Cancel</button>
                </a>
            </div>
        </form>
    </div>
@endsection

