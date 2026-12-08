@extends('layouts.app')
@section('title', 'Booking ' . $booking->booking_ref)

@section('content')
<div style="max-width:620px;margin:0 auto">
    <div class="card" style="text-align:center">
        @if ($booking->status === 'confirmed')
            <div class="success-icon">✓</div>
            <h1>Booking confirmed</h1>
            <p class="muted">Keep this reference. You'll need it if you contact the clinic.</p>
        @else
            <h1>Booking details</h1>
        @endif
        <div class="ref">{{ $booking->booking_ref }}</div>

        <dl class="summary" style="text-align:left;margin-top:24px">
            <dt>Status</dt><dd>@include('partials.status', ['status' => $booking->status])</dd>
            <dt>Service</dt><dd>{{ $booking->timeSlot->service->name }}</dd>
            <dt>Date</dt><dd>{{ $booking->timeSlot->slot_date->format('l, j F Y') }}</dd>
            <dt>Time</dt><dd>{{ $booking->timeSlot->timeRange() }}</dd>
            <dt>Fee</dt><dd>BDT {{ number_format($booking->timeSlot->service->price, 2) }}</dd>
            @if ($booking->notes)<dt>Your note</dt><dd>{{ $booking->notes }}</dd>@endif
            @if ($booking->confirmed_at)<dt>Confirmed at</dt><dd>{{ $booking->confirmed_at->format('j M Y, g:i A') }}</dd>@endif
            @if ($booking->cancelled_at)<dt>Cancelled at</dt><dd>{{ $booking->cancelled_at->format('j M Y, g:i A') }}</dd>
            <dt>Reason</dt><dd>{{ $booking->cancel_reason }}</dd>@endif
        </dl>

        <div class="form-actions" style="justify-content:center">
            <a href="{{ route('bookings.mine') }}" class="btn btn-primary">Go to My bookings</a>
            <a href="{{ route('book.index') }}" class="btn btn-outline">Book another</a>
        </div>
    </div>
</div>
@endsection
