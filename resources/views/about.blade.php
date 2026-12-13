@extends('layouts.app')

@section('title', 'About Us - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/about.css') }}">
@endpush

@section('content')
<div style="max-width:1000px;margin:30px auto;padding:24px;background:#fff;border-radius:12px;">
    <h1>About SoundWave</h1>
    <p>Welcome to SoundWave Music — your modern platform for discovering independent artists, curated genres, and high-quality audio streaming.</p>
    <h3>Our Story</h3>
    <p>Built to connect listeners and creators through seamless audio discovery, favorites management, and community feedback.</p>
</div>
@endsection

