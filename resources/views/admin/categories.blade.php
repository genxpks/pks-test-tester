@extends('admin.layout')

@section('title', 'Categories - Admin')
@section('page-title', 'Manage Categories')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Categories ({{ $categories->count() }})</h3>
        <a href="{{ url('/admin/categories/add') }}" class="btn-admin btn-primary"><i class="fas fa-plus"></i> Add New</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th><th>Category</th><th>Status</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td>#{{ $cat->id }}</td>
                        <td><strong>{{ $cat->category }}</strong></td>
                        <td>
                            @if($cat->disabled)
                                <span class="badge badge-danger">Disabled</span>
                            @else
                                <span class="badge badge-success">Active</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ url('/admin/categories/edit/' . $cat->id) }}" class="btn-admin btn-primary" style="padding:6px 10px;min-height:30px;">Edit</a>
                            <a href="{{ url('/admin/categories/delete/' . $cat->id) }}" class="btn-admin btn-danger" style="padding:6px 10px;min-height:30px;">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
