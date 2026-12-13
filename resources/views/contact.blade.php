@extends('layouts.app')

@section('title', 'Contact Us - Music Website')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/contact.css') }}">
@endpush

@section('content')
<div style="max-width:650px;margin:30px auto;padding:24px;background:#fff;border-radius:12px;">
    <h2>Contact Us</h2>
    <form method="post" action="{{ url('/contact') }}" style="display:flex;flex-direction:column;gap:12px;">
        @csrf
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
        <button type="submit" class="btn bg-blue">Send Message</button>
    </form>
</div>
@endsection

