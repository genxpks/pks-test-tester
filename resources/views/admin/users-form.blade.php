@extends('admin.layout')

@section('title', 'Edit User - Admin')

@section('content')
<h3>Edit User</h3>
<form method="post" style="max-width:450px;display:flex;flex-direction:column;gap:12px;">
    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
    <select name="role" class="form-control">
        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>user</option>
        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
    </select>
    <input type="password" name="password" class="form-control" placeholder="Password (leave empty to keep current)">
    <div style="display:flex;gap:10px;">
        <button type="submit" class="btn bg-blue">Save</button>
        <a href="{{ url('/admin/users') }}"><button type="button" class="btn">Back</button></a>
    </div>
</form>
@endsection
