<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoundWave - Music Website')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/header.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/music-card.css') }}">
    @stack('styles')
</head>
<body>
    <header>
        <div class="logo-holder">
            <a href="{{ url('/') }}"><img class="logo" src="{{ asset('assets/images/logo.jpg') }}" alt="SoundWave"></a>
        </div>
        <div class="header-div">
            <div class="main-title">
                SOUNDWAVE MUSIC
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <nav class="main-nav">
                <div class="nav-item"><a href="{{ url('/') }}">Home</a></div>
                <div class="nav-item"><a href="{{ url('/music') }}">Music</a></div>
                <div class="nav-item dropdown">
                    <a href="#">Category</a>
                    <div class="dropdown-list">
                        @foreach($navCategories as $cat)
                            <div class="nav-item2">
                                <a href="{{ url('/category/' . $cat->category) }}">{{ $cat->category }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="nav-item"><a href="{{ url('/artists') }}">Artists</a></div>
                <div class="nav-item"><a href="{{ url('/favorites') }}">Favorites</a></div>
                <div class="nav-item"><a href="{{ url('/about') }}">About us</a></div>
                <div class="nav-item"><a href="{{ url('/contact') }}">Contact us</a></div>

                @auth
                    <div class="nav-item dropdown">
                        <a href="#">Hi, {{ auth()->user()->username }}</a>
                        <div class="dropdown-list">
                            <div class="nav-item2"><a href="{{ url('/profile') }}">Profile</a></div>
                            @if(auth()->user()->isAdmin())
                                <div class="nav-item2"><a href="{{ url('/admin') }}">Admin</a></div>
                            @endif
                            <div class="nav-item2"><a href="{{ url('/logout') }}">Logout</a></div>
                        </div>
                    </div>
                @else
                    <div class="nav-item"><a href="{{ url('/login') }}">Login</a></div>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="alert" style="background:#d4edda;color:#155724;padding:10px 16px;margin:10px auto;max-width:1100px;border-radius:6px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert" style="background:#f8d7da;color:#721c24;padding:10px 16px;margin:10px auto;max-width:1100px;border-radius:6px;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="footer-content" style="display:flex;justify-content:space-between;flex-wrap:wrap;padding:24px;max-width:1200px;margin:0 auto;gap:20px;">
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul style="list-style:none;padding:0;margin:8px 0;">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/music') }}">Music</a></li>
                    <li><a href="{{ url('/about') }}">About us</a></li>
                    <li><a href="{{ url('/contact') }}">Contact us</a></li>
                    <li><a href="{{ url('/login') }}">Login</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Search Music</h3>
                <form action="{{ url('/search') }}" method="get" style="display:flex;gap:8px;margin-top:8px;">
                    <input type="text" name="find" placeholder="Search for music..." style="padding:8px 12px;border-radius:4px;border:1px solid #ccc;">
                    <button type="submit" class="btn bg-orange">Search</button>
                </form>
            </div>
            <div class="footer-col">
                <h3>Connect With Us</h3>
                <p>Email: contact@pkstech.com.vn</p>
                <p>&copy; {{ date('Y') }} SoundWave Music</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/menu.js') }}"></script>
    @stack('scripts')
</body>
</html>
