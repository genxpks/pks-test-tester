@extends('layouts.app')

@section('title', ($artist->name ?? 'Artist') . ' - Music Website')

@section('content')
<div class="sw-container">
    @if($artist)
        <div class="sw-panel" style="display:flex;gap:28px;flex-wrap:wrap;align-items:center;">
            <img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:180px;height:180px;object-fit:cover;border-radius:50%;border:3px solid var(--sw-accent);">
            <div style="flex:1;min-width:240px;">
                <span style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:var(--sw-accent);font-weight:600;">Artist Profile</span>
                <h1 style="font-family:'Righteous',sans-serif;margin:4px 0 10px;">{{ $artist->name }}</h1>
                <p style="color:#cbd5e1;max-width:65ch;margin:0;">{{ $artist->bio }}</p>
            </div>
        </div>

        <div class="section-header" style="margin-top:32px;">
            <h2 class="section-title">Songs by {{ $artist->name }}</h2>
        </div>
        <div class="songs-grid">
            @forelse($songs as $song)
                @include('partials.music-card', ['song' => $song])
            @empty
                <p style="color:var(--sw-muted);">No songs found for this artist.</p>
            @endforelse
        </div>
    @else
        <div class="sw-panel"><p>Artist not found.</p></div>
    @endif
</div>
@endsection
