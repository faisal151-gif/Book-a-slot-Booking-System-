@extends('layouts.admin')
@section('title', 'Time slots')

@section('content')
<div class="page-head">
    <div><h1>Time slots</h1><p class="muted">{{ $slots->total() }} {{ \Illuminate\Support\Str::plural('slot', $slots->total()) }} found</p></div>
    <a href="{{ route('admin.slots.create') }}" class="btn btn-primary">+ Add time slot</a>
</div>

<div class="card">
    <form method="GET" class="filters">
        <div class="field">
            <label>Service</label>
            <select name="service" class="input">
                <option value="">All services</option>
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" @selected(request('service') == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Date</label>
            <input type="date" name="date" value="{{ request('date') }}" class="input">
        </div>
        <div class="field">
            <label>Status</label>
            <select name="status" class="input">
                <option value="">Any</option>
                @foreach (['open', 'closed', 'cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-soft">Filter</button>
        <a href="{{ route('admin.slots.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Date</th><th>Time</th><th>Service</th><th>Booked</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($slots as $slot)
            <tr>
                <td><strong>{{ $slot->slot_date->format('D, j M Y') }}</strong></td>
                <td>{{ $slot->timeRange() }}</td>
                <td>{{ $slot->service->name }}</td>
                <td>{{ $slot->active_bookings_count }} / {{ $slot->capacity }}</td>
                <td>@include('partials.status', ['status' => $slot->status])</td>
                <td>
                    <div class="actions">
                        @if ($slot->status !== 'cancelled')
                            <a href="{{ route('admin.slots.edit', $slot) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.slots.cancel', $slot) }}" class="inline"
                                  onsubmit="return confirm('Cancel this slot?{{ $slot->active_bookings_count ? ' Its ' . $slot->active_bookings_count . ' booking(s) will be cancelled too.' : '' }}')">
                                @csrf
                                <button class="btn btn-danger btn-sm">Cancel</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">No slots match these filters.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    @if ($slots->hasPages())
        <div class="pagination">
            @if ($slots->onFirstPage())<span class="disabled">‹ Prev</span>@else<a href="{{ $slots->previousPageUrl() }}">‹ Prev</a>@endif
            <span class="current">Page {{ $slots->currentPage() }} of {{ $slots->lastPage() }}</span>
            @if ($slots->hasMorePages())<a href="{{ $slots->nextPageUrl() }}">Next ›</a>@else<span class="disabled">Next ›</span>@endif
        </div>
    @endif
</div>
@endsection
