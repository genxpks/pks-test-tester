@extends('layouts.app')

@section('title', 'Search - Music Website')

@section('content')
<div class="sw-container">
    <div class="section-header">
        <h2 class="section-title">Search for: {!! $find !!}</h2>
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
