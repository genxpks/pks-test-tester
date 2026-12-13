<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Music Website')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header style="background:#222;color:#fff;padding:12px 24px;display:flex;justify-content:space-between;align-items:center;">
        <div style="font-weight:bold;font-size:18px;">ADMIN PANEL</div>
        <nav style="display:flex;gap:16px;">
            <a href="{{ url('/admin') }}" style="color:#fff;">Dashboard</a>
            <a href="{{ url('/admin/users') }}" style="color:#fff;">Users</a>
            <a href="{{ url('/admin/categories') }}" style="color:#fff;">Categories</a>
            <a href="{{ url('/admin/artists') }}" style="color:#fff;">Artists</a>
            <a href="{{ url('/admin/songs') }}" style="color:#fff;">Songs</a>
            <a href="{{ url('/') }}" style="color:#ffc107;">Front End</a>
            <a href="{{ url('/logout') }}" style="color:#ff6b6b;">Logout</a>
        </nav>
    </header>

    <main style="max-width:1200px;margin:24px auto;padding:0 20px;">
        @if(session('success'))
            <div class="alert" style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert" style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
