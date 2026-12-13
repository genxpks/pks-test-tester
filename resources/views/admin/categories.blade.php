@extends('admin.layout')

@section('title', 'Categories - Admin')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h3>Categories</h3>
    <a href="{{ url('/admin/categories/add') }}"><button class="btn bg-purple">Add New</button></a>
</div>

<table class="table">
    <tr>
        <th>ID</th><th>Category</th><th>Active</th><th>Action</th>
    </tr>
    @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->id }}</td>
            <td>{{ $cat->category }}</td>
            <td>{{ $cat->disabled ? 'No' : 'Yes' }}</td>
            <td>
                <a href="{{ url('/admin/categories/edit/' . $cat->id) }}"><button class="btn bg-blue">Edit</button></a>
                <a href="{{ url('/admin/categories/delete/' . $cat->id) }}"><button class="btn bg-red">Delete</button></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection
