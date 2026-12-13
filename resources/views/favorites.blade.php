@extends('layouts.app')

@section('title', 'Favorites - Music Website')

@section('content')
<div style="max-width:1000px;margin:24px auto;padding:0 20px;">
    <h2>Your Favorites</h2>

    @if($favorites->isNotEmpty())
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:16px;">
            @foreach($favorites as $fav)
                @if($fav->song)
                    <div class="favorite-item" style="display:flex;align-items:center;justify-content:space-between;padding:14px;border:1px solid #ddd;border-radius:8px;background:#fff;">
                        <div style="display:flex;align-items:center;gap:14px;">
                            <img src="{{ asset($fav->song->image) }}" alt="{{ $fav->song->title }}" style="width:72px;height:72px;object-fit:cover;border-radius:6px;">
                            <div>
                                <div style="font-size:18px;font-weight:bold;">{{ $fav->song->title }}</div>
                                <div style="color:#666;">by: {{ $fav->song->artist->name ?? 'Unknown' }}</div>
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ url('/music-playing/' . $fav->song->slug) }}" class="btn bg-blue">Play</a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <p style="margin-top:12px;">You have no favorite songs yet.</p>
    @endif
</div>
@endsection

