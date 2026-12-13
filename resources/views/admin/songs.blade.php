@extends('admin.layout')

@section('title', 'Songs - Admin')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h3>Songs</h3>
    <a href="{{ url('/admin/songs/add') }}"><button class="btn bg-purple">Add New</button></a>
</div>

<table class="table">
    <tr>
        <th>ID</th><th>Title</th><th>Artist</th><th>Category</th><th>Views</th><th>Featured</th><th>Action</th>
    </tr>
    @foreach($songs as $song)
        <tr>
            <td>{{ $song->id }}</td>
            <td>{{ $song->title }}</td>
            <td>{{ $song->artist->name ?? 'Unknown' }}</td>
            <td>{{ $song->category->category ?? 'Unknown' }}</td>
            <td>{{ $song->views }}</td>
            <td>{{ $song->featured ? 'Yes' : 'No' }}</td>
            <td>
                <a href="{{ url('/admin/songs/edit/' . $song->id) }}"><button class="btn bg-blue">Edit</button></a>
                <a href="{{ url('/admin/songs/delete/' . $song->id) }}"><button class="btn bg-red">Delete</button></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection
