@extends('layouts.app')

@section('title', 'Search - Music Website')

@section('content')
<div class="section-title" style="max-width:1200px;margin:20px auto;padding:0 20px;">
    Search for: {!! $find !!}
</div>

<section class="content" style="max-width:1200px;margin:0 auto;padding:0 20px;">
    @if($songs->isNotEmpty())
        <div class="songs-grid">
            @foreach($songs as $song)
                @include('partials.music-card', ['song' => $song])
            @endforeach
        </div>
    @else
        <div class="m-2">No songs found</div>
    @endif
</section>
@endsection

