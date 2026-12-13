@extends('layouts.app')

@section('title', ($artist->name ?? 'Artist') . ' - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/artist-detail.css') }}">
@endpush

@section('content')
<div style="max-width:1100px;margin:24px auto;padding:0 20px;">
    @if($artist)
        <div style="display:flex;gap:24px;flex-wrap:wrap;align-items:center;background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
            <img src="{{ asset($artist->image) }}" alt="{{ $artist->name }}" style="width:200px;height:200px;object-fit:cover;border-radius:50%;">
            <div style="flex:1;min-width:240px;">
                <h1>{{ $artist->name }}</h1>
                <p style="color:#555;line-height:1.6;">{{ $artist->bio }}</p>
            </div>
        </div>

        <h2 style="margin:24px 0 12px;">Songs by {{ $artist->name }}</h2>
        <div class="songs-grid">
            @forelse($songs as $song)
                @include('partials.music-card', ['song' => $song])
            @empty
                <p>No songs found for this artist.</p>
            @endforelse
        </div>
    @else
        <p>Artist not found.</p>
    @endif
</div>
@endsection

