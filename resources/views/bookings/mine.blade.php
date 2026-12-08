@extends('layouts.app')
@section('title', 'My bookings')

@section('content')
<div class="page-head">
    <div>
        <h1>My bookings</h1>
        <p class="muted">{{ $upcoming->count() }} upcoming {{ \Illuminate\Support\Str::plural('booking', $upcoming->count()) }}</p>
    </div>
    <a href="{{ route('book.index') }}" class="btn btn-primary">+ New booking</a>
</div>

<div class="card">
    <h2>Upcoming</h2>
    @if ($upcoming->isEmpty())
        <div class="empty">You have no upcoming appointments. <a href="{{ route('book.index') }}">Book one now</a>.</div>
    @else
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Reference</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($upcoming as $b)
                <tr>
                    <td><a href="{{ route('bookings.show', $b) }}"><strong>{{ $b->booking_ref }}</strong></a></td>
                    <td>{{ $b->timeSlot->service->name }}</td>
                    <td>{{ $b->timeSlot->slot_date->format('D, j M Y') }}</td>
                    <td>{{ $b->timeSlot->timeRange() }}</td>
                    <td>@include('partials.status', ['status' => $b->status])</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('bookings.show', $b) }}" class="btn btn-outline btn-sm">View</a>
                            <form method="POST" action="{{ route('bookings.cancel', $b) }}" class="inline"
                                  onsubmit="return confirm('Cancel booking {{ $b->booking_ref }}?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">Cancel</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

<div class="card">
    <h2>History</h2>
    @if ($history->isEmpty())
        <div class="empty">No past or cancelled bookings yet.</div>
    @else
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Reference</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($history as $b)
                <tr>
                    <td><a href="{{ route('bookings.show', $b) }}">{{ $b->booking_ref }}</a></td>
                    <td>{{ $b->timeSlot->service->name }}</td>
                    <td>{{ $b->timeSlot->slot_date->format('D, j M Y') }}</td>
                    <td>{{ $b->timeSlot->timeRange() }}</td>
                    <td>@include('partials.status', ['status' => $b->status])</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
@endsection
