@extends('layouts.app')

@section('title', 'Contact Us - Music Website')

@section('content')
<div class="sw-container" style="max-width:600px;">
    <div class="sw-panel">
        <h2 style="font-family:'Righteous',sans-serif;margin:0 0 16px;">Contact Us</h2>
        <form method="post" action="{{ url('/contact') }}" style="display:flex;flex-direction:column;gap:14px;">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn bg-orange">Send Message</button>
        </form>
    </div>
</div>
@endsection
