@extends('layouts.app')

@section('title', ($name ?? 'Category') . ' - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/category.css') }}">
@endpush

@section('content')
<div class="category-container" style="max-width:1200px;margin:20px auto;padding:0 20px;">
    <div class="category-header" style="margin-bottom:20px;">
        <h2>Category: {{ $name }}</h2>
        <p>{{ $songs->count() }} Songs &bull; {{ $totalViews }} Total Views</p>
    </div>

    @if($songs->isNotEmpty())
        <div class="songs-grid">
            @foreach($songs as $song)
                @include('partials.music-card', ['song' => $song])
            @endforeach
        </div>
    @else
        <div class="m-2">No songs found</div>
    @endif
</div>
@endsection

