@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Song - Admin')
@section('page-title', $mode === 'edit' ? 'Edit Song' : 'Add New Song')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>{{ $mode === 'edit' ? 'Edit Song' : 'Add New Song' }}</h3>
    </div>

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label for="title">Song Title</label>
            <input id="title" type="text" name="title" class="admin-input" placeholder="Song Title" value="{{ old('title', $song->title ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="artist_id">Artist</label>
            <select id="artist_id" name="artist_id" class="admin-input" required>
                <option value="">-- Select Artist --</option>
                @foreach($artists as $a)
                    <option value="{{ $a->id }}" {{ old('artist_id', $song->artist_id ?? '') == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="admin-input" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id', $song->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->category }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="country">Country</label>
            <select id="country" name="country" class="admin-input" required>
                @foreach(['Việt Nam', 'US-UK', 'Hàn Quốc', 'Nhật Bản', 'Châu Phi', 'Châu Âu'] as $ct)
                    <option value="{{ $ct }}" {{ old('country', $song->country ?? 'Việt Nam') == $ct ? 'selected' : '' }}>{{ $ct }}</option>
                @endforeach
            </select>
        </div>

        <label style="display:flex;align-items:center;gap:8px;font-weight:600;font-size:14px;">
            <input type="checkbox" name="featured" value="1" {{ old('featured', $song->featured ?? false) ? 'checked' : '' }}> Mark as Featured
        </label>

        <div class="form-group">
            <label for="lyrics">Lyrics</label>
            <textarea id="lyrics" name="lyrics" class="admin-input" rows="4" placeholder="Lyrics">{{ old('lyrics', $song->lyrics ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="image">Cover Image</label>
            <input id="image" type="file" name="image" class="admin-input" {{ $mode === 'add' ? 'required' : '' }}>
        </div>

        <div class="form-group">
            <label for="file">Audio File (.mp3)</label>
            <input id="file" type="file" name="file" class="admin-input" {{ $mode === 'add' ? 'required' : '' }}>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-admin btn-primary">Save Song</button>
            <a href="{{ url('/admin/songs') }}" class="btn-admin btn-ghost">Back</a>
        </div>
    </form>
</div>
@endsection
