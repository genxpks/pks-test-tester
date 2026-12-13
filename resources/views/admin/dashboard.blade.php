@extends('admin.layout')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <div class="kpi-value">{{ $stats['songs'] }}</div>
            <div class="kpi-label">Total Songs</div>
        </div>
        <div class="kpi-icon"><i class="fas fa-music"></i></div>
    </div>
    <div class="kpi-card">
        <div>
            <div class="kpi-value">{{ $stats['artists'] }}</div>
            <div class="kpi-label">Total Artists</div>
        </div>
        <div class="kpi-icon" style="background:#fff7ed;color:#ea580c;"><i class="fas fa-microphone-alt"></i></div>
    </div>
    <div class="kpi-card">
        <div>
            <div class="kpi-value">{{ $stats['categories'] }}</div>
            <div class="kpi-label">Categories</div>
        </div>
        <div class="kpi-icon" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-tags"></i></div>
    </div>
    <div class="kpi-card">
        <div>
            <div class="kpi-value">{{ $stats['users'] }}</div>
            <div class="kpi-label">Registered Users</div>
        </div>
        <div class="kpi-icon" style="background:#faf5ff;color:#9333ea;"><i class="fas fa-users"></i></div>
    </div>
</div>

<div class="admin-card" style="margin-top:24px;">
    <div class="admin-card-header">
        <h3>Quick Actions</h3>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="{{ url('/admin/songs/add') }}" class="btn-admin btn-primary"><i class="fas fa-plus"></i> Add Song</a>
        <a href="{{ url('/admin/artists/add') }}" class="btn-admin btn-ghost"><i class="fas fa-user-plus"></i> Add Artist</a>
        <a href="{{ url('/admin/categories/add') }}" class="btn-admin btn-ghost"><i class="fas fa-folder-plus"></i> Add Category</a>
        <a href="{{ url('/admin/users') }}" class="btn-admin btn-ghost"><i class="fas fa-users-cog"></i> Manage Users</a>
    </div>
</div>
@endsection
