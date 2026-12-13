@extends('layouts.app')

@section('title', ($name ?? 'Category') . ' - Music Website')

@section('content')
<div class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Category: {{ $name }}</h2>
            <p class="section-description" style="font-variant-numeric:tabular-nums;">{{ $songs->count() }} Songs &bull; {{ number_format($totalViews) }} Total Views</p>
        </div>
    </div>

    @if($songs->isNotEmpty())
        <div class="songs-grid">
            @foreach($songs as $song)
                @include('partials.music-card', ['song' => $song])
            @endforeach
        </div>
    @else
        <div class="sw-panel"><p style="margin:0;color:var(--sw-muted);">No songs found</p></div>
    @endif
</div>
@endsection
