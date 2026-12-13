@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Artist - Admin')

@section('content')
<h3>{{ $mode === 'edit' ? 'Edit Artist' : 'Add New Artist' }}</h3>
<form method="post" enctype="multipart/form-data" style="max-width:500px;display:flex;flex-direction:column;gap:12px;">
    <input type="text" name="name" class="form-control" placeholder="Artist Name" value="{{ old('name', $artist->name ?? '') }}" required>
    <textarea name="bio" class="form-control" rows="4" placeholder="Artist Bio">{{ old('bio', $artist->bio ?? '') }}</textarea>
    <input type="file" name="image" class="form-control">
    <div style="display:flex;gap:10px;">
        <button type="submit" class="btn bg-blue">Save</button>
        <a href="{{ url('/admin/artists') }}"><button type="button" class="btn">Back</button></a>
    </div>
</form>
@endsection
