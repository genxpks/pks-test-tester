@extends('layouts.app')

@section('title', 'Register - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/login.css') }}">
@endpush

@section('content')
<section class="content" style="display:flex;justify-content:center;padding:40px 16px;">
    <div class="login-card" style="max-width:420px;width:100%;background:#fff;padding:28px;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
        <h2 style="text-align:center;">Create Account</h2>
        @if($errors->any())
            <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:12px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="post" action="{{ url('/register') }}" style="display:flex;flex-direction:column;gap:12px;">
            @csrf
            <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required>
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            <button type="submit" class="btn bg-blue" style="padding:10px;">Register</button>
        </form>
    </div>
</section>
@endsection

