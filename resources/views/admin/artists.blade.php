@extends('admin.layout')

@section('title', 'Artists - Admin')
@section('page-title', 'Manage Artists')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Artists ({{ $artists->count() }})</h3>
        <a href="{{ url('/admin/artists/add') }}" class="btn-admin btn-primary"><i class="fas fa-plus"></i> Add New</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th><th>Photo</th><th>Artist</th><th>Bio</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($artists as $artist)
                    <tr>
                        <td>#{{ $artist->id }}</td>
                        <td><img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:44px;height:44px;object-fit:cover;border-radius:50%;"></td>
                        <td><strong>{{ $artist->name }}</strong></td>
                        <td style="max-width:380px;color:#64748b;">{{ \Illuminate\Support\Str::limit($artist->bio, 80) }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ url('/admin/artists/edit/' . $artist->id) }}" class="btn-admin btn-primary" style="padding:6px 10px;min-height:30px;">Edit</a>
                            <a href="{{ url('/admin/artists/delete/' . $artist->id) }}" class="btn-admin btn-danger" style="padding:6px 10px;min-height:30px;">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
