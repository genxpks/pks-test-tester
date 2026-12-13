@extends('admin.layout')

@section('title', 'Dashboard - Admin')

@section('content')
<h3>Dashboard</h3>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-top:16px;">
    <div style="padding:20px;background:#f8f9fa;border-radius:8px;border:1px solid #ddd;">
        <div style="font-size:28px;font-weight:bold;">{{ $stats['songs'] }}</div>
        <div>Total Songs</div>
    </div>
    <div style="padding:20px;background:#f8f9fa;border-radius:8px;border:1px solid #ddd;">
        <div style="font-size:28px;font-weight:bold;">{{ $stats['artists'] }}</div>
        <div>Total Artists</div>
    </div>
    <div style="padding:20px;background:#f8f9fa;border-radius:8px;border:1px solid #ddd;">
        <div style="font-size:28px;font-weight:bold;">{{ $stats['categories'] }}</div>
        <div>Categories</div>
    </div>
    <div style="padding:20px;background:#f8f9fa;border-radius:8px;border:1px solid #ddd;">
        <div style="font-size:28px;font-weight:bold;">{{ $stats['users'] }}</div>
        <div>Users</div>
    </div>
</div>
@endsection
