@extends('layouts.app')

@section('title', 'Profile - Music Website')

@section('content')
<div style="max-width:600px;margin:30px auto;padding:24px;background:#fff;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.06);">
    <h2>My Profile</h2>

    @if($errors->any())
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:12px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ url('/profile') }}" style="display:flex;flex-direction:column;gap:12px;">
        @csrf
        <div>
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div>
            <label>New Password (leave empty to keep current)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn bg-blue">Update Profile</button>
    </form>
</div>
@endsection

