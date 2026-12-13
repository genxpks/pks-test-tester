@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Song - Admin')

@section('content')
<h3>{{ $mode === 'edit' ? 'Edit Song' : 'Add New Song' }}</h3>
<form method="post" enctype="multipart/form-data" style="max-width:600px;display:flex;flex-direction:column;gap:12px;">
    <input type="text" name="title" class="form-control" placeholder="Song Title" value="{{ old('title', $song->title ?? '') }}" required>
    <select name="artist_id" class="form-control" required>
        <option value="">-- Select Artist --</option>
        @foreach($artists as $a)
            <option value="{{ $a->id }}" {{ old('artist_id', $song->artist_id ?? '') == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>
        @endforeach
    </select>
    <select name="category_id" class="form-control" required>
        <option value="">-- Select Category --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ old('category_id', $song->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->category }}</option>
        @endforeach
    </select>
    <label><input type="checkbox" name="featured" value="1" {{ old('featured', $song->featured ?? false) ? 'checked' : '' }}> Featured</label>
    <textarea name="lyrics" class="form-control" rows="4" placeholder="Lyrics">{{ old('lyrics', $song->lyrics ?? '') }}</textarea>
    <div>
        <label>Cover Image</label>
        <input type="file" name="image" class="form-control" {{ $mode === 'add' ? 'required' : '' }}>
    </div>
    <div>
        <label>Audio File (.mp3)</label>
        <input type="file" name="file" class="form-control" {{ $mode === 'add' ? 'required' : '' }}>
    </div>
    <div style="display:flex;gap:10px;">
        <button type="submit" class="btn bg-blue">Save</button>
        <a href="{{ url('/admin/songs') }}"><button type="button" class="btn">Back</button></a>
    </div>
</form>
@endsection
