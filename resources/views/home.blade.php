@extends('layouts.app')

@section('title', 'Home - Music Website')

@section('content')
<section class="hero-section">
    <div class="hero-container" style="min-height: 360px;">
        <img class="hero-image" src="{{ asset('assets/images/background.jpg') }}" alt="SoundWave">
        <div class="hero-overlay" style="background: linear-gradient(115deg, rgba(29, 185, 84, 0.35), rgba(139, 92, 246, 0.32), rgba(22, 25, 37, 0.88));"></div>
        <div class="hero-content">
            <span style="display:inline-block;padding:5px 14px;border-radius:999px;background:rgba(29,185,84,0.22);border:1px solid rgba(29,185,84,0.5);color:#86efac;font-size:12px;font-weight:600;margin-bottom:12px;">
                STREAMING NOW &bull; 36+ CURATED TRACKS
            </span>
            <h1>Welcome to <span>SOUND<span class="highlight">WAVE</span></span></h1>
            <p>Stream vibrant playlists, discover independent artists, and save your favorite tracks.</p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ url('/music') }}" class="hero-button" style="color:#0b0f14;">
                    <i class="fas fa-play" style="margin-right:8px;"></i> Explore Music
                </a>
                <a href="{{ url('/artists') }}" class="btn" style="background:rgba(255,255,255,0.14);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:999px;padding:13px 24px;">
                    Browse Artists
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Trending Quick-Pick Grid (Spotify Style) -->
<section class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Trending Now</h2>
            <p class="section-description">Most played tracks across SoundWave</p>
        </div>
        <a href="{{ url('/music') }}" class="section-link">See All <i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="quick-picks-grid">
        @foreach($trendingSongs as $tSong)
            <a href="{{ url('/music-playing/' . $tSong->slug) }}" class="quick-pick-item">
                <img src="{{ asset($tSong->image) }}" alt="{{ $tSong->title }}">
                <div style="min-width:0;">
                    <div style="font-weight:600;font-size:14.5px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tSong->title }}</div>
                    <div style="font-size:12.5px;color:var(--sw-muted);">{{ $tSong->artist->name ?? 'Unknown' }} &bull; {{ number_format($tSong->views) }} plays</div>
                </div>
                <span class="quick-pick-play"><i class="fas fa-play"></i></span>
            </a>
        @endforeach
    </div>
</section>

<!-- Browse by Country -->
<section class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Browse by Country</h2>
            <p class="section-description">Explore music by region &amp; culture</p>
        </div>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:10px;">
        @foreach($countries as $ct)
            <a href="{{ url('/music?country=' . urlencode($ct->country)) }}" class="filter-item" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;font-size:14px;">
                <i class="fas fa-globe-asia" style="color:var(--sw-accent);"></i>
                <span>{{ $ct->country }}</span>
                <span style="opacity:0.7;font-size:12px;">({{ $ct->total }})</span>
            </a>
        @endforeach
    </div>
</section>

<!-- Vibrant Browse by Genre Tiles -->
@php
    $genreGradients = [
        'linear-gradient(135deg, #ec4899, #f43f5e)',
        'linear-gradient(135deg, #f97316, #eab308)',
        'linear-gradient(135deg, #8b5cf6, #6366f1)',
        'linear-gradient(135deg, #10b981, #059669)',
        'linear-gradient(135deg, #ef4444, #b91c1c)',
        'linear-gradient(135deg, #06b6d4, #2563eb)',
        'linear-gradient(135deg, #14b8a6, #0d9488)',
        'linear-gradient(135deg, #a855f7, #ec4899)',
    ];
@endphp
<section class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Browse Genres</h2>
            <p class="section-description">Jump into vibrant playlists by mood &amp; style</p>
        </div>
    </div>

    <div class="genre-grid">
        @foreach($categories as $idx => $cat)
            <a href="{{ url('/category/' . $cat->category) }}" class="genre-tile" style="background: {{ $genreGradients[$idx % count($genreGradients)] }};">
                <span class="genre-name">{{ $cat->category }}</span>
                <span class="genre-count">{{ $cat->songs_count }} tracks</span>
                <i class="fas fa-headphones genre-icon"></i>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Section -->
<section class="featured-section">
    <div class="section-header">
        <div>
            <h2 class="section-title">Featured</h2>
            <p class="section-description">Fresh releases and handpicked tracks</p>
        </div>
        <a href="{{ url('/music') }}" class="section-link">View All <i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="songs-container">
        @if($songs->isNotEmpty())
            <div class="songs-grid">
                @foreach($songs as $song)
                    @include('partials.music-card', ['song' => $song])
                @endforeach
            </div>
        @else
            <div class="sw-panel">
                <p>No songs found</p>
            </div>
        @endif
    </div>
</section>

<!-- Popular Artists Row -->
<section class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Popular Artists</h2>
            <p class="section-description">Follow your favorite creators</p>
        </div>
        <a href="{{ url('/artists') }}" class="section-link">All Artists <i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="songs-grid">
        @foreach($artists as $artist)
            <a href="{{ url('/artist-detail/' . $artist->id) }}" class="music-card" style="text-align:center;padding:16px;text-decoration:none;">
                <img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:120px;height:120px;object-fit:cover;border-radius:50%;margin:0 auto 10px;border:2px solid var(--sw-accent);">
                <div class="card-title">{{ $artist->name }}</div>
                <div class="card-subtitle">Artist</div>
            </a>
        @endforeach
    </div>
</section>

@if($trendingSongs->isNotEmpty())
    @php $lead = $trendingSongs->first(); @endphp
    <div class="spotify-mini-bar">
        <div style="display:flex;align-items:center;gap:12px;">
            <img src="{{ asset($lead->image) }}" alt="{{ $lead->title }}" style="width:46px;height:46px;border-radius:8px;object-fit:cover;">
            <div>
                <div style="font-weight:600;font-size:13.5px;color:#fff;">{{ $lead->title }}</div>
                <div style="font-size:12px;color:var(--sw-muted);">{{ $lead->artist->name ?? 'Unknown' }}</div>
            </div>
        </div>
        <audio controls style="height:36px;max-width:420px;flex:1;">
            <source src="{{ asset($lead->file) }}" type="audio/mpeg">
        </audio>
        <a href="{{ url('/music-playing/' . $lead->slug) }}" class="btn bg-orange" style="color:#0b0f14;border-radius:999px;padding:7px 16px;min-height:34px;font-size:12.5px;">
            Open Player
        </a>
    </div>
@endif
@endsection
