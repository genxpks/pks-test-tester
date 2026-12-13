@extends('layouts.app')

@section('title', 'Artists - Music Website')

@section('content')
<div class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Featured Artists</h2>
            <p class="section-description">Explore creators and performers across all genres</p>
        </div>
    </div>

    <div class="songs-grid">
        @forelse($artists as $artist)
            <div class="music-card" style="text-align:center;padding:18px;">
                <a href="{{ url('/artist-detail/' . $artist->id) }}" style="display:block;margin:0 auto 12px;width:140px;height:140px;">
                    <img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:140px;height:140px;object-fit:cover;border-radius:50%;border:2px solid var(--sw-border-strong);">
                </a>
                <h3 class="card-title">
                    <a href="{{ url('/artist-detail/' . $artist->id) }}">{{ $artist->name }}</a>
                </h3>
                <div style="font-size:12px;color:var(--sw-accent);font-weight:600;margin-bottom:4px;">{{ $artist->country ?? 'US-UK' }}</div>
                <div class="card-subtitle">{{ \Illuminate\Support\Str::limit($artist->bio, 48) }}</div>
            </div>
        @empty
            <p style="color:var(--sw-muted);">No artists found.</p>
        @endforelse
    </div>
</div>
@endsection
