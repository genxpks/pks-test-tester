@extends('admin.layout')

@section('title', ($mode === 'edit' ? 'Edit' : 'Add') . ' Category - Admin')

@section('content')
<h3>{{ $mode === 'edit' ? 'Edit Category' : 'Add New Category' }}</h3>
<form method="post" style="max-width:450px;display:flex;flex-direction:column;gap:12px;">
    <input type="text" name="category" class="form-control" placeholder="Category Name" value="{{ old('category', $category->category ?? '') }}" required>
    <select name="disabled" class="form-control">
        <option value="0" {{ old('disabled', $category->disabled ?? 0) == 0 ? 'selected' : '' }}>Active</option>
        <option value="1" {{ old('disabled', $category->disabled ?? 0) == 1 ? 'selected' : '' }}>Disabled</option>
    </select>
    <div style="display:flex;gap:10px;">
        <button type="submit" class="btn bg-blue">Save</button>
        <a href="{{ url('/admin/categories') }}"><button type="button" class="btn">Back</button></a>
    </div>
</form>
@endsection
