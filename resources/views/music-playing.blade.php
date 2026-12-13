@extends('layouts.app')

@section('title', $song->title . ' - Music Website')

@section('content')
<div class="sw-container" style="max-width:1000px;">
    <div class="sw-panel" style="position:relative;overflow:hidden;">
        <div style="position:absolute;inset:0;background:url('{{ asset($song->image) }}') center/cover;filter:blur(48px) saturate(1.4);opacity:0.22;pointer-events:none;"></div>
        <div class="player-grid" style="position:relative;z-index:1;">
            <div>
                <img src="{{ asset($song->image) }}" alt="{{ $song->title }}" class="player-cover">
            </div>
            <div style="flex:1;min-width:260px;">
                <span style="display:inline-block;padding:4px 12px;border-radius:999px;background:rgba(249,115,22,0.18);color:#fdba74;font-size:12px;font-weight:600;margin-bottom:10px;">
                    {{ $song->category->category ?? 'Unknown' }} &bull; {{ $song->country ?? 'US-UK' }}
                </span>
                <h1 class="music-title" style="font-family:'Righteous',sans-serif;font-size:32px;margin:0 0 6px 0;">{{ $song->title }}</h1>
                <p style="color:var(--sw-muted);margin:4px 0;">Artist: <strong style="color:var(--sw-text);">{{ $song->artist->name ?? 'Unknown' }}</strong></p>
                <p style="color:var(--sw-muted);margin:4px 0;font-variant-numeric:tabular-nums;">{{ number_format($song->views) }} views &bull; {{ $song->created_at?->format('jS M, Y') ?? '2024' }}</p>

                <div style="margin:20px 0;">
                    <audio controls style="width:100%;border-radius:8px;">
                        <source src="{{ asset($song->file) }}" type="audio/mpeg">
                    </audio>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <button type="button" class="btn favorite-btn {{ $isFavorited ? 'active' : '' }}" data-song-id="{{ $song->id }}" style="background:{{ $isFavorited ? '#dc2626' : 'var(--sw-surface-2)' }};color:#fff;border:1px solid var(--sw-border-strong);">
                        <i class="{{ $isFavorited ? 'fas' : 'far' }} fa-heart"></i>
                        <span>{{ $isFavorited ? 'Added to Favorites' : 'Add to Favorites' }}</span>
                    </button>

                    <a href="{{ url('/download/' . $song->slug) }}" class="btn bg-orange">
                        <i class="fas fa-download"></i> Download MP3
                    </a>
                </div>
            </div>
        </div>

        <div class="lyrics-box" style="position:relative;z-index:1;">
            <h3 style="margin:0 0 8px 0;font-size:16px;"><i class="fas fa-music" style="color:var(--sw-accent);"></i> Lyrics</h3>
            <div style="white-space:pre-line;color:#cbd5e1;max-width:65ch;">{{ $song->lyrics ?: 'Lyrics not available for this song.' }}</div>
        </div>
    </div>

    <div class="sw-panel" style="margin-top:24px;">
        <h2 style="font-family:'Righteous',sans-serif;margin:0 0 16px 0;"><i class="fas fa-comments" style="color:var(--sw-accent);"></i> Comments ({{ $song->comments->count() }})</h2>

        @auth
            <form method="post" action="{{ url('/songs/' . $song->slug . '/comments') }}" style="margin-bottom:20px;display:flex;flex-direction:column;gap:12px;">
                @csrf
                <input type="text" name="user_name" class="form-control" value="{{ auth()->user()->username }}" placeholder="Your Name" required>
                <textarea name="comment" class="form-control" rows="3" placeholder="Share your thoughts on this song..." required></textarea>
                <button type="submit" class="btn bg-orange" style="align-self:flex-start;">Post Comment</button>
            </form>
        @else
            <p style="margin:12px 0;color:var(--sw-muted);">You need to be logged in to post comments. <a href="{{ url('/login') }}" style="color:var(--sw-accent);font-weight:600;">Login to Comment</a></p>
        @endauth

        <div style="display:flex;flex-direction:column;gap:12px;">
            @forelse($song->comments as $cm)
                <div class="comment-item">
                    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--sw-muted);margin-bottom:6px;">
                        <strong style="color:var(--sw-text);"><i class="fas fa-user-circle" style="color:var(--sw-accent);"></i> {{ $cm->user_name }}</strong>
                        <span>{{ $cm->created_at?->format('F j, Y, g:i a') }}</span>
                    </div>
                    <div style="color:#e2e8f0;">{{ $cm->comment }}</div>
                </div>
            @empty
                <p style="color:var(--sw-muted);">No comments yet. Be the first to comment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.favorite-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const songId = this.getAttribute('data-song-id');
            const icon = btn.querySelector('i');
            const text = btn.querySelector('span');

            btn.classList.toggle('active');
            const active = btn.classList.contains('active');
            btn.style.background = active ? '#dc2626' : 'var(--sw-surface-2)';
            icon.className = active ? 'fas fa-heart' : 'far fa-heart';
            text.textContent = active ? 'Added to Favorites' : 'Add to Favorites';

            fetch('{{ url("/favorites/toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json'
                },
                body: new URLSearchParams({ song_id: songId })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status !== 'success') {
                    console.error('Toggle favorite failed:', data);
                }
            })
            .catch(err => console.error('Network error:', err));
        });
    });
});
</script>
@endpush
