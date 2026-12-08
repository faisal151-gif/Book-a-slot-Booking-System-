@extends('layouts.app')
@section('title', 'Book an appointment')

@section('content')
<div class="page-head">
    <div>
        <h1>Book an appointment</h1>
        <p class="muted">Choose a service, then a day, then a free time.</p>
    </div>
</div>

<div class="split">
    <div class="card">
        <h2>1. Service</h2>
        <div class="service-list" style="margin-top:12px">
            @forelse ($services as $s)
                <a href="{{ route('book.index', ['service' => $s->id, 'date' => $date->toDateString()]) }}"
                   class="service-item {{ $service && $service->id === $s->id ? 'selected' : '' }}">
                    <strong>{{ $s->name }}</strong>
                    <div class="meta">{{ $s->duration_minutes }} min · BDT {{ number_format($s->price) }}</div>
                </a>
            @empty
                <p class="muted">No services are available yet.</p>
            @endforelse
        </div>
    </div>
    <div class="card">
        @if ($service)
            <h2>2. Day</h2>
            <div class="days">
                @foreach ($days as $d)
                    @php $count = $countsByDay[$d->toDateString()] ?? 0; @endphp
                    <a href="{{ route('book.index', ['service' => $service->id, 'date' => $d->toDateString()]) }}"
                       class="day {{ $d->isSameDay($date) ? 'selected' : '' }} {{ $count ? '' : 'none' }}">
                        <div class="dow">{{ $d->format('D') }}</div>
                        <div class="num">{{ $d->format('j') }}</div>
                        <div class="cnt">{{ $d->format('M') }} · {{ $count }}</div>
                    </a>
                @endforeach
            </div>

            <h2>3. Time on {{ $date->format('l, j F Y') }}</h2>
            @php $available = $slots->filter(fn ($s) => $s->isBookable())->count(); @endphp
            <p class="muted">{{ $available }} {{ \Illuminate\Support\Str::plural('slot', $available) }} available for {{ $service->name }}.</p>

            @if ($slots->isEmpty())
                <div class="empty">No slots on this day. Try another day.</div>
            @else
                <div class="slots">
                    @foreach ($slots as $slot)
                        @php $left = $slot->placesLeft(); $ok = $slot->isBookable(); @endphp
                        <div class="slot {{ $ok ? '' : 'full' }}">
                            <div class="time">{{ $slot->timeRange() }}</div>
                            <div class="small">
                                @if ($ok)
                                    {{ $left }} {{ \Illuminate\Support\Str::plural('place', $left) }} left
                                @elseif ($left === 0)
                                    Fully booked
                                @else
                                    Already started
                                @endif
                            </div>
                            @if ($ok)
                                <a href="{{ route('book.create', $slot) }}" class="btn btn-primary btn-sm">Select</a>
                            @else
                                <button class="btn btn-outline btn-sm" disabled>Unavailable</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <div class="empty">Pick a service to see times.</div>
        @endif
    </div>
</div>
@endsection
