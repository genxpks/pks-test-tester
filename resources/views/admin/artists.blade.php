@extends('admin.layout')

@section('title', 'Artists - Admin')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h3>Artists</h3>
    <a href="{{ url('/admin/artists/add') }}"><button class="btn bg-purple">Add New</button></a>
</div>

<table class="table">
    <tr>
        <th>ID</th><th>Artist</th><th>Image</th><th>Action</th>
    </tr>
    @foreach($artists as $artist)
        <tr>
            <td>{{ $artist->id }}</td>
            <td>{{ $artist->name }}</td>
            <td><img src="{{ asset($artist->image) }}" style="width:50px;height:50px;object-fit:cover;"></td>
            <td>
                <a href="{{ url('/admin/artists/edit/' . $artist->id) }}"><button class="btn bg-blue">Edit</button></a>
                <a href="{{ url('/admin/artists/delete/' . $artist->id) }}"><button class="btn bg-red">Delete</button></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection
