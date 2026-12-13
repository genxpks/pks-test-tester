@extends('admin.layout')

@section('title', 'Confirm Delete - Admin')
@section('page-title', 'Confirm Deletion')

@section('content')
<div class="admin-card" style="max-width:520px;">
    <h3 style="margin-top:0;">Delete "{{ $itemName }}"?</h3>
    <p style="color:#64748b;">This action cannot be undone. Please confirm to remove this record.</p>
    <form method="post" style="display:flex;gap:10px;margin-top:18px;">
        <button type="submit" class="btn-admin btn-danger"><i class="fas fa-trash"></i> Confirm Delete</button>
        <a href="{{ url($backUrl) }}" class="btn-admin btn-ghost">Cancel</a>
    </form>
</div>
@endsection
