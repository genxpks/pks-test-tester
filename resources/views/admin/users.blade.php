@extends('admin.layout')

@section('title', 'Users - Admin')
@section('page-title', 'Manage Users')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Users ({{ $users->count() }})</h3>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>#{{ $u->id }}</td>
                        <td><strong>{{ $u->username }}</strong></td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge badge-info">Admin</span>
                            @else
                                <span class="badge badge-neutral">User</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ url('/admin/users/edit/' . $u->id) }}" class="btn-admin btn-primary" style="padding:6px 10px;min-height:30px;">Edit</a>
                            <a href="{{ url('/admin/users/delete/' . $u->id) }}" class="btn-admin btn-danger" style="padding:6px 10px;min-height:30px;">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
