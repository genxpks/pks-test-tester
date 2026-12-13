@extends('layouts.app')

@section('title', 'Login - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/login.css') }}">
@endpush

@section('content')
<section class="content" style="display:flex;justify-content:center;padding:40px 16px;">
    <div class="login-card" style="max-width:420px;width:100%;background:#fff;padding:28px;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
        <div style="text-align:center;margin-bottom:16px;">
            <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo" style="width:100px;border-radius:50%;">
            <h2>Welcome Back</h2>
        </div>

        <form method="post" action="{{ url('/login') }}" style="display:flex;flex-direction:column;gap:12px;">
            @csrf
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn bg-blue" style="padding:10px;">Login</button>
        </form>

        <div style="text-align:center;margin-top:16px;">
            <p>Don't have an account? <a href="{{ url('/register') }}">Sign up here</a></p>
        </div>
    </div>
</section>
@endsection

