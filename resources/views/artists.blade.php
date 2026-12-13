@extends('layouts.app')

@section('title', 'Artists - Music Website')

@section('content')
<div style="max-width:1200px;margin:24px auto;padding:0 20px;">
    <h2 class="section-title">Featured Artists</h2>
    <div class="songs-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;margin-top:16px;">
        @forelse($artists as $artist)
            <div class="music-card" style="text-align:center;padding:12px;">
                <a href="{{ url('/artist-detail/' . $artist->id) }}">
                    <img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:100%;height:200px;object-fit:cover;border-radius:8px;">
                </a>
                <h3 class="card-title" style="margin-top:10px;">
                    <a href="{{ url('/artist-detail/' . $artist->id) }}">{{ $artist->name }}</a>
                </h3>
            </div>
        @empty
            <p>No artists found.</p>
        @endforelse
    </div>
</div>
@endsection

