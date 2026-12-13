@extends('admin.layout')

@section('title', 'Songs - Admin')
@section('page-title', 'Manage Songs')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>All Songs ({{ $songs->count() }})</h3>
        <a href="{{ url('/admin/songs/add') }}" class="btn-admin btn-primary"><i class="fas fa-plus"></i> Add New</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th><th>Cover</th><th>Title</th><th>Artist</th><th>Category</th><th>Country</th><th>Views</th><th>Featured</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($songs as $song)
                    <tr>
                        <td>#{{ $song->id }}</td>
                        <td><img src="{{ asset($song->image) }}" alt="{{ $song->title }}" style="width:42px;height:42px;object-fit:cover;border-radius:6px;"></td>
                        <td><strong>{{ $song->title }}</strong></td>
                        <td>{{ $song->artist->name ?? 'Unknown' }}</td>
                        <td><span class="badge badge-neutral">{{ $song->category->category ?? 'Unknown' }}</span></td>
                        <td><span class="badge badge-info">{{ $song->country ?? 'US-UK' }}</span></td>
                        <td>{{ number_format($song->views) }}</td>
                        <td>
                            @if($song->featured)
                                <span class="badge badge-success">Featured</span>
                            @else
                                <span class="badge badge-neutral">Standard</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ url('/admin/songs/edit/' . $song->id) }}" class="btn-admin btn-primary" style="padding:6px 10px;min-height:30px;">Edit</a>
                            <a href="{{ url('/admin/songs/delete/' . $song->id) }}" class="btn-admin btn-danger" style="padding:6px 10px;min-height:30px;">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
