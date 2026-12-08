@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">{{ now()->format('l, j F Y') }}</p>
    </div>
    <a href="{{ route('admin.slots.create') }}" class="btn btn-primary">+ Add time slot</a>
</div>

<div class="grid grid-4" style="margin-bottom:20px">
    <div class="card stat"><div class="label">Appointments today</div><div class="value">{{ $stats['today'] }}</div></div>
    <div class="card stat"><div class="label">Upcoming confirmed</div><div class="value">{{ $stats['upcoming'] }}</div></div>
    <div class="card stat"><div class="label">Open slots (next 7 days)</div><div class="value">{{ $stats['open_slots'] }}</div></div>
    <div class="card stat"><div class="label">Registered customers</div><div class="value">{{ $stats['customers'] }}</div></div>
</div>

<div class="card">
    <h2>Next appointments</h2>
    @if ($upcoming->isEmpty())
        <div class="empty">No upcoming bookings yet.</div>
    @else
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Reference</th><th>Customer</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($upcoming as $b)
                <tr>
                    <td><strong>{{ $b->booking_ref }}</strong></td>
                    <td>{{ $b->user->name }}<div class="small muted">{{ $b->user->email }}</div></td>
                    <td>{{ $b->timeSlot->service->name }}</td>
                    <td>{{ $b->timeSlot->slot_date->format('D, j M') }}</td>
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
