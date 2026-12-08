@extends('layouts.app')
@section('title', 'Confirm booking')

@section('content')
<div style="max-width:620px;margin:0 auto">
    <p><a href="{{ route('book.index', ['service' => $slot->service_id, 'date' => $slot->slot_date->toDateString()]) }}">← Back to times</a></p>
    <div class="card">
        <h1>Confirm your booking</h1>
        <p class="muted">Check the details, then confirm.</p>
        <dl class="summary">
            <dt>Service</dt><dd>{{ $slot->service->name }}</dd>
            <dt>Date</dt><dd>{{ $slot->slot_date->format('l, j F Y') }}</dd>
            <dt>Time</dt><dd>{{ $slot->timeRange() }}</dd>
            <dt>Duration</dt><dd>{{ $slot->service->duration_minutes }} minutes</dd>
            <dt>Fee</dt><dd>BDT {{ number_format($slot->service->price, 2) }}</dd>
            <dt>Places left</dt><dd>{{ $slot->placesLeft() }}</dd>
        </dl>

        <form method="POST" action="{{ route('book.store', $slot) }}">
            @csrf
            <div class="field">
                <label for="notes">Note for the clinic <span class="muted">(optional)</span></label>
                <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror" placeholder="e.g. first visit, back pain">{{ old('notes') }}</textarea>
                @error('notes') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-actions">
                <button class="btn btn-primary">Confirm booking</button>
                <a href="{{ route('book.index', ['service' => $slot->service_id]) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
