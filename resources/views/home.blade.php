@extends('layouts.app')
@section('title', 'Book appointments online')

@section('hero')
<section class="hero">
    <div class="hero-inner">
        <div>
            <h1>Book your appointment in under a minute.</h1>
            <p>Pick a service, choose a free time slot and get instant confirmation. Cancel any time from My bookings.</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('book.index') }}" class="btn btn-primary">Book an appointment</a>
                    <a href="{{ route('bookings.mine') }}" class="btn btn-outline">My bookings</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Create an account</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Log in</a>
                @endauth
            </div>
            <p class="small muted" style="margin-top:16px">Staff? <a href="{{ route('admin.login') }}">Admin login</a></p>
        </div>
        <div class="hero-card">
            <h3 style="margin-bottom:8px">Our services</h3>
            @forelse ($services as $service)
                <div class="row">
                    <span>{{ $service->name }} <span style="opacity:.75">· {{ $service->duration_minutes }} min</span></span>
                    <span class="price">BDT {{ number_format($service->price) }}</span>
                </div>
            @empty
                <p>No services yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="grid grid-3">
    <div class="card"><h3>1. Choose a service</h3><p class="muted">Consultation, dental, physiotherapy and more.</p></div>
    <div class="card"><h3>2. Pick a free slot</h3><p class="muted">Only open slots with places left are shown.</p></div>
    <div class="card"><h3>3. Get confirmed</h3><p class="muted">You get a booking reference instantly.</p></div>
</div>
@endsection
