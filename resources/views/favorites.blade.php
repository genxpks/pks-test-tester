@extends('layouts.app')

@section('title', 'Favorites - Music Website')

@section('content')
<div class="sw-container" style="max-width:960px;">
    <div class="section-header">
        <div>
            <h2 class="section-title">Your Favorites</h2>
            <p class="section-description">Tracks you have saved to your collection</p>
        </div>
    </div>

    @if($favorites->isNotEmpty())
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($favorites as $fav)
                @if($fav->song)
                    <div class="favorite-row">
                        <div style="display:flex;align-items:center;gap:16px;">
                            <img src="{{ asset($fav->song->image) }}" alt="{{ $fav->song->title }}" style="width:64px;height:64px;object-fit:cover;border-radius:10px;border:1px solid var(--sw-border-strong);">
                            <div>
                                <div style="font-size:16px;font-weight:600;color:var(--sw-text);">{{ $fav->song->title }}</div>
                                <div style="font-size:13px;color:var(--sw-muted);">by {{ $fav->song->artist->name ?? 'Unknown' }} &bull; {{ $fav->song->category->category ?? 'Unknown' }}</div>
                            </div>
                        </div>
                        <a href="{{ url('/music-playing/' . $fav->song->slug) }}" class="btn bg-orange"><i class="fas fa-play"></i> Play</a>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="sw-panel">
            <p style="margin:0;color:var(--sw-muted);">You have no favorite songs yet.</p>
        </div>
    @endif
</div>
@endsection
