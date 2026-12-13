<div class="music-card">
    <div class="card-image">
        <img src="{{ asset($song->image) }}" alt="{{ $song->title }}">
        <div class="play-overlay">
            <a href="{{ url('/music-playing/' . $song->slug) }}" class="play-button">
                <i class="fas fa-play"></i>
            </a>
        </div>
    </div>
    <div class="card-content">
        <h3 class="card-title">
            <a href="{{ url('/music-playing/' . $song->slug) }}">{{ $song->title }}</a>
        </h3>
        <div class="card-subtitle">{{ $song->artist->name ?? 'Unknown' }}</div>
        <div class="card-meta" style="font-size:12px;color:#777;margin-top:4px;">
            <span>{{ $song->category->category ?? 'Unknown' }}</span> &bull;
            <span>{{ $song->country ?? 'US-UK' }}</span> &bull;
            <span>{{ $song->views }} views</span>
        </div>
    </div>
</div>

