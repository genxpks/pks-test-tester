@extends('admin.layout')

@section('title', 'Users - Admin')

@section('content')
<h3>Users</h3>
<table class="table" style="margin-top:12px;">
    <tr>
        <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th>
    </tr>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->id }}</td>
            <td>{{ $u->username }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->role }}</td>
            <td>
                <a href="{{ url('/admin/users/edit/' . $u->id) }}"><button class="btn bg-blue">Edit</button></a>
                <a href="{{ url('/admin/users/delete/' . $u->id) }}"><button class="btn bg-red">Delete</button></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection
