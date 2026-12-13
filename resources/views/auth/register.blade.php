@extends('layouts.app')

@section('title', 'Register - Music Website')

@section('content')
<div class="sw-container" style="display:flex;justify-content:center;padding-top:24px;">
    <div class="sw-panel" style="max-width:420px;width:100%;">
        <h2 style="font-family:'Righteous',sans-serif;text-align:center;margin:0 0 18px;">Create Account</h2>
        @if($errors->any())
            <div class="sw-alert sw-alert-error" style="margin:0 0 14px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="post" action="{{ url('/register') }}" style="display:flex;flex-direction:column;gap:14px;">
            @csrf
            <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required>
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            <button type="submit" class="btn bg-orange" style="padding:11px;">Register</button>
        </form>
    </div>
</div>
@endsection
