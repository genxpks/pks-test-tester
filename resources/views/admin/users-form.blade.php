@extends('admin.layout')

@section('title', 'Edit User - Admin')
@section('page-title', 'Edit User')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Edit User: {{ $user->username }}</h3>
    </div>

    <form method="post" class="admin-form" style="max-width:460px;">
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" class="admin-input" value="{{ old('username', $user->username) }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" class="admin-input" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" class="admin-input">
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>user</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
            </select>
        </div>

        <div class="form-group">
            <label for="password">Password (leave empty to keep current)</label>
            <input id="password" type="password" name="password" class="admin-input" placeholder="New password">
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-admin btn-primary">Save</button>
            <a href="{{ url('/admin/users') }}" class="btn-admin btn-ghost">Back</a>
        </div>
    </form>
</div>
@endsection
