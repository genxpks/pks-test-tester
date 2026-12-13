@extends('layouts.app')

@section('title', 'Music - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/music.css') }}">
@endpush

@section('content')
<div class="music-container">
    <div class="section-header">
        <h2 class="section-title">Explore Music</h2>
        <p class="section-description">Discover your next favorite songs from our collection ({{ $total }} tracks)</p>
    </div>

    <div class="music-content">
        <div class="music-filter">
            <a href="{{ url('/music') }}" class="filter-item {{ empty($search) ? 'active' : '' }}">All Tracks</a>
            <div class="filter-item">Popular</div>
            <div class="filter-item">New Releases</div>
            <div class="filter-item">Trending</div>
            <form method="get" action="{{ url('/music') }}" class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Tìm kiếm bài hát, nghệ sĩ hoặc lời bài hát..." value="{{ $search }}">
            </form>
        </div>

        @if(!empty($search))
            <div style="margin: 12px 0;">
                <p>Searching for "<strong>{{ $search }}</strong>"</p>
            </div>
        @endif

        @if($songs->isNotEmpty())
            <div class="songs-grid">
                @foreach($songs as $song)
                    @include('partials.music-card', ['song' => $song])
                @endforeach
            </div>
        @else
            <div class="no-songs-message" style="padding:30px;text-align:center;">
                <p>No songs found</p>
            </div>
        @endif

        <div class="pagination" style="display:flex;justify-content:space-between;align-items:center;margin-top:24px;">
            <a href="{{ url('/music?page=' . $prevPage . (!empty($search) ? '&search=' . urlencode($search) : '')) }}">
                <button class="btn bg-orange">Prev</button>
            </a>
            <span>Page {{ $page }} of {{ $totalPages }}</span>
            <a href="{{ url('/music?page=' . $nextPage . (!empty($search) ? '&search=' . urlencode($search) : '')) }}">
                <button class="btn bg-orange">Next</button>
            </a>
        </div>
    </div>
</div>
@endsection

