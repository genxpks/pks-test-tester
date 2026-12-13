@extends('layouts.app')

@section('title', 'Music - Music Website')

@section('content')
<div class="sw-container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Explore Music</h2>
            <p class="section-description">Discover your next favorite songs from our collection ({{ $total }} tracks)</p>
        </div>
    </div>

    <div class="music-content">
        <div class="music-filter">
            <a href="{{ url('/music') }}" class="filter-item {{ empty($search) && empty($country) && empty($categoryFilter) ? 'active' : '' }}">All Tracks</a>
            <div class="filter-item">Popular</div>
            <div class="filter-item">New Releases</div>
            <div class="filter-item">Trending</div>
            <form method="get" action="{{ url('/music') }}" class="search-box" style="gap:8px;">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Tìm bài hát, nghệ sĩ, lyrics..." value="{{ $search }}">
                @if(!empty($country))
                    <input type="hidden" name="country" value="{{ $country }}">
                @endif
                @if(!empty($categoryFilter))
                    <input type="hidden" name="category" value="{{ $categoryFilter }}">
                @endif
            </form>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;align-items:center;">
            <span style="font-size:12.5px;color:var(--sw-muted);margin-right:4px;"><i class="fas fa-globe"></i> Quốc gia:</span>
            <a href="{{ url('/music' . (!empty($categoryFilter) ? '?category=' . $categoryFilter : '')) }}" class="filter-item {{ empty($country) ? 'active' : '' }}">Tất cả</a>
            @foreach($countries as $ct)
                <a href="{{ url('/music?country=' . urlencode($ct) . (!empty($categoryFilter) ? '&category=' . $categoryFilter : '')) }}" class="filter-item {{ $country === $ct ? 'active' : '' }}">{{ $ct }}</a>
            @endforeach
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px;align-items:center;">
            <span style="font-size:12.5px;color:var(--sw-muted);margin-right:4px;"><i class="fas fa-tags"></i> Thể loại:</span>
            <a href="{{ url('/music' . (!empty($country) ? '?country=' . urlencode($country) : '')) }}" class="filter-item {{ empty($categoryFilter) ? 'active' : '' }}">Tất cả</a>
            @foreach($categories as $cat)
                <a href="{{ url('/music?category=' . $cat->id . (!empty($country) ? '&country=' . urlencode($country) : '')) }}" class="filter-item {{ (string)$categoryFilter === (string)$cat->id ? 'active' : '' }}">{{ $cat->category }}</a>
            @endforeach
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

