@extends('layouts.app')

@section('title', 'Profile - Music Website')

@section('content')
<div class="sw-container" style="max-width:560px;">
    <div class="sw-panel">
        <h2 style="font-family:'Righteous',sans-serif;margin:0 0 18px;">My Profile</h2>

        @if($errors->any())
            <div class="sw-alert sw-alert-error" style="margin:0 0 16px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ url('/profile') }}" style="display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div>
                <label style="display:block;font-size:13px;color:var(--sw-muted);margin-bottom:6px;">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
            </div>
            <div>
                <label style="display:block;font-size:13px;color:var(--sw-muted);margin-bottom:6px;">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
                <label style="display:block;font-size:13px;color:var(--sw-muted);margin-bottom:6px;">New Password (leave empty to keep current)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn bg-orange" style="margin-top:6px;">Update Profile</button>
        </form>
    </div>
</div>
@endsection
