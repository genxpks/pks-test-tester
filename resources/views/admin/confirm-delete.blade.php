@extends('admin.layout')

@section('title', 'Confirm Delete - Admin')

@section('content')
<h3>Are you sure you want to delete "{{ $itemName }}"?</h3>
<form method="post" style="display:flex;gap:10px;margin-top:16px;">
    <button type="submit" class="btn bg-red">Delete</button>
    <a href="{{ url($backUrl) }}"><button type="button" class="btn">Cancel</button></a>
</form>
@endsection
