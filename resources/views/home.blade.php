@extends('layouts.app')

@section('title', 'Home - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/home.css') }}">
@endpush

@section('content')
<section class="hero-section">
    <div class="hero-container">
        <img class="hero-image" src="{{ asset('assets/images/background.jpg') }}" alt="SoundWave">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Welcome to <span>SOUND<span class="highlight">WAVE</span></span></h1>
            <p>Discover and enjoy your favorite music</p>
            <a href="{{ url('/music') }}" class="hero-button">Explore Music</a>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="section-header">
        <h2 class="section-title">Featured</h2>
        <a href="{{ url('/music') }}" class="section-link">View All <i class="fas fa-chevron-right"></i></a>
    </div>

    <div class="songs-container">
        @if($songs->isNotEmpty())
            <div class="songs-grid">
                @foreach($songs as $song)
                    @include('partials.music-card', ['song' => $song])
                @endforeach
            </div>
        @else
            <div class="no-songs-message">
                <i class="fas fa-music"></i>
                <p>No songs found</p>
            </div>
        @endif
    </div>
</section>
@endsection

