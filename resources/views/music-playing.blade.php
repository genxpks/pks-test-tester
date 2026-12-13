@extends('layouts.app')

@section('title', $song->title . ' - Music Website')

@section('content')
<div class="music-playing-container" style="max-width:960px;margin:24px auto;padding:20px;background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.06);">
    <div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start;">
        <div style="width:260px;flex-shrink:0;">
            <img src="{{ asset($song->image) }}" alt="{{ $song->title }}" style="width:100%;height:260px;object-fit:cover;border-radius:10px;">
        </div>
        <div style="flex:1;min-width:260px;">
            <h1 class="music-title" style="margin:0 0 8px 0;">{{ $song->title }}</h1>
            <p style="color:#666;margin:4px 0;">Artist: <strong>{{ $song->artist->name ?? 'Unknown' }}</strong></p>
            <p style="color:#666;margin:4px 0;">Category: <strong>{{ $song->category->category ?? 'Unknown' }}</strong></p>
            <p style="color:#666;margin:4px 0;">{{ $song->views }} views &bull; {{ $song->created_at?->format('jS M, Y') ?? '2024' }}</p>

            <div style="margin:18px 0;">
                <audio controls style="width:100%;">
                    <source src="{{ asset($song->file) }}" type="audio/mpeg">
                </audio>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button type="button" class="btn favorite-btn {{ $isFavorited ? 'active' : '' }}" data-song-id="{{ $song->id }}" style="background:{{ $isFavorited ? '#dc3545' : '#eee' }};color:{{ $isFavorited ? '#fff' : '#333' }};padding:10px 16px;border:none;border-radius:6px;cursor:pointer;">
                    <i class="{{ $isFavorited ? 'fas' : 'far' }} fa-heart"></i>
                    <span>{{ $isFavorited ? 'Added to Favorites' : 'Add to Favorites' }}</span>
                </button>

                <a href="{{ url('/download/' . $song->slug) }}" class="btn bg-orange" style="padding:10px 16px;text-decoration:none;border-radius:6px;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>

    <div class="lyrics-container" style="margin-top:24px;padding:16px;background:#f8f9fa;border-radius:8px;">
        <h3><i class="fas fa-music"></i> Lyrics</h3>
        <div style="white-space:pre-line;color:#444;">{{ $song->lyrics ?: 'Lyrics not available for this song.' }}</div>
    </div>

    <div class="comment-section" style="margin-top:28px;">
        <h2><i class="fas fa-comments"></i> Comments ({{ $song->comments->count() }})</h2>

        @auth
            <form method="post" action="{{ url('/songs/' . $song->slug . '/comments') }}" style="margin:16px 0;display:flex;flex-direction:column;gap:10px;">
                @csrf
                <input type="text" name="user_name" class="form-control" value="{{ auth()->user()->username }}" placeholder="Your Name" required>
                <textarea name="comment" class="form-control" rows="3" placeholder="Share your thoughts on this song..." required></textarea>
                <button type="submit" class="btn bg-blue" style="align-self:flex-start;">Post Comment</button>
            </form>
        @else
            <p style="margin:12px 0;">You need to be logged in to post comments. <a href="{{ url('/login') }}">Login to Comment</a></p>
        @endauth

        <div class="comment-list" style="margin-top:16px;display:flex;flex-direction:column;gap:12px;">
            @forelse($song->comments as $cm)
                <div class="comment-item" style="padding:12px;border:1px solid #e5e5e5;border-radius:8px;">
                    <div style="display:flex;justify-content:space-between;font-size:13px;color:#666;margin-bottom:6px;">
                        <strong><i class="fas fa-user-circle"></i> {{ $cm->user_name }}</strong>
                        <span>{{ $cm->created_at?->format('F j, Y, g:i a') }}</span>
                    </div>
                    <div>{{ $cm->comment }}</div>
                </div>
            @empty
                <p style="color:#888;">No comments yet. Be the first to comment!</p>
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
            btn.style.background = active ? '#dc3545' : '#eee';
            btn.style.color = active ? '#fff' : '#333';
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

