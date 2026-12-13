@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Artist - Admin')
@section('page-title', $mode === 'edit' ? 'Edit Artist' : 'Add New Artist')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>{{ $mode === 'edit' ? 'Edit Artist' : 'Add New Artist' }}</h3>
    </div>

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label for="name">Artist Name</label>
            <input id="name" type="text" name="name" class="admin-input" placeholder="Artist Name" value="{{ old('name', $artist->name ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="bio">Biography</label>
            <textarea id="bio" name="bio" class="admin-input" rows="4" placeholder="Artist Bio">{{ old('bio', $artist->bio ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="image">Artist Photo</label>
            <input id="image" type="file" name="image" class="admin-input">
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-admin btn-primary">Save</button>
            <a href="{{ url('/admin/artists') }}" class="btn-admin btn-ghost">Back</a>
        </div>
    </form>
</div>
@endsection
