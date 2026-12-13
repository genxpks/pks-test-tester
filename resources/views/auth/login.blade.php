@extends('layouts.app')

@section('title', 'Login - Music Website')

@section('content')
<div class="sw-container" style="display:flex;justify-content:center;padding-top:24px;">
    <div class="sw-panel" style="max-width:420px;width:100%;">
        <div style="text-align:center;margin-bottom:20px;">
            <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo" style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:2px solid var(--sw-accent);">
            <h2 style="font-family:'Righteous',sans-serif;margin:12px 0 4px;">Welcome Back</h2>
            <p style="margin:0;color:var(--sw-muted);font-size:13.5px;">Sign in to continue to SoundWave</p>
        </div>

        <form method="post" action="{{ url('/login') }}" style="display:flex;flex-direction:column;gap:14px;">
            @csrf
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn bg-orange" style="padding:11px;">Login</button>
        </form>

        <div style="text-align:center;margin-top:18px;font-size:13.5px;color:var(--sw-muted);">
            Don't have an account? <a href="{{ url('/register') }}" style="color:var(--sw-accent);font-weight:600;">Sign up here</a>
        </div>
    </div>
</div>
@endsection
