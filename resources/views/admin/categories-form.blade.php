@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Category - Admin')
@section('page-title', $mode === 'edit' ? 'Edit Category' : 'Add New Category')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3>{{ $mode === 'edit' ? 'Edit Category' : 'Add New Category' }}</h3>
    </div>

    <form method="post" class="admin-form" style="max-width:460px;">
        <div class="form-group">
            <label for="category">Category Name</label>
            <input id="category" type="text" name="category" class="admin-input" placeholder="Category Name" value="{{ old('category', $category->category ?? '') }}" required>
        </div>

        <div class="form-group">
            <label for="disabled">Status</label>
            <select id="disabled" name="disabled" class="admin-input">
                <option value="0" {{ old('disabled', $category->disabled ?? 0) == 0 ? 'selected' : '' }}>Active</option>
                <option value="1" {{ old('disabled', $category->disabled ?? 0) == 1 ? 'selected' : '' }}>Disabled</option>
            </select>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-admin btn-primary">Save</button>
            <a href="{{ url('/admin/categories') }}" class="btn-admin btn-ghost">Back</a>
        </div>
    </form>
</div>
@endsection
