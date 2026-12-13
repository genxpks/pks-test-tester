<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - SoundWave')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <div class="admin-brand-icon"><i class="fas fa-wave-square"></i></div>
            <div>
                <div class="admin-brand-text">SoundWave</div>
                <div style="font-size:11px;color:#94a3b8;">Admin Console</div>
            </div>
        </div>

        <nav class="admin-nav">
            <a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ url('/admin/songs') }}" class="{{ request()->is('admin/songs*') ? 'active' : '' }}">
                <i class="fas fa-music"></i> Songs
            </a>
            <a href="{{ url('/admin/artists') }}" class="{{ request()->is('admin/artists*') ? 'active' : '' }}">
                <i class="fas fa-microphone"></i> Artists
            </a>
            <a href="{{ url('/admin/categories') }}" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Categories
            </a>
            <a href="{{ url('/admin/users') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Users
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="{{ url('/') }}"><i class="fas fa-globe"></i> View Storefront</a>
            <a href="{{ url('/logout') }}" style="color:#fca5a5;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1 class="admin-topbar-title">@yield('page-title', 'Admin Panel')</h1>
            <div class="admin-user-pill">
                <i class="fas fa-user-shield" style="color:#f97316;"></i>
                <span>{{ auth()->user()->username ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="admin-alert admin-alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="admin-alert admin-alert-error">
                    <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            @yield('content')

            <footer style="margin-top:32px;padding-top:16px;border-top:1px solid #e2e8f0;font-size:12.5px;color:#64748b;text-align:center;">
                &copy; 2026 Bản quyền tại PKS (Công ty TNHH Công nghệ &amp; Giáo dục PKS)
            </footer>
        </main>
    </div>
</body>
</html>
