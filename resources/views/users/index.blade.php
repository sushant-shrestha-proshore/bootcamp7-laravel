@extends('layouts.app')

@section('title', 'Users List')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .page-header h1 {
        margin: 0;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #f4f4f4;
    }
    .action-link {
        color: #0066cc;
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 3px;
    }
    .action-link:hover {
        text-decoration: underline;
    }
    .total-count {
        margin-top: 20px;
        font-weight: bold;
        color: #333;
    }
</style>
@endsection

@section('content')
    <div class="page-header">
        <h1>Users List</h1>
        <a href="{{ route('users.create') }}" class="create-btn"> Create New User</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user['id'] }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>{{ $user['role'] }}</td>
                    <td>{{ $user['joined_date'] }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user['id']) }}" class="action-link">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <p class="total-count">Total Users: {{ count($users) }}</p>
@endsection

