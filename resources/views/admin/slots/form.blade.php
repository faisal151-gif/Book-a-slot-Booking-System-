@extends('layouts.admin')
@section('title', $slot->exists ? 'Edit time slot' : 'Add time slot')

@section('content')
<p><a href="{{ route('admin.slots.index') }}">← Time slots</a></p>
<div class="card" style="max-width:640px">
    <h1>{{ $slot->exists ? 'Edit time slot' : 'Add time slot' }}</h1>
    @if ($slot->exists && $slot->active_bookings_count)
        <div class="alert alert-error" style="margin-top:12px">{{ $slot->active_bookings_count }} customer(s) already booked this slot. Changes affect them.</div>
    @endif
    <form method="POST" action="{{ $slot->exists ? route('admin.slots.update', $slot) : route('admin.slots.store') }}" style="margin-top:16px" novalidate>
        @csrf
        @if ($slot->exists) @method('PUT') @endif
        <div class="field">
            <label for="service_id">Service</label>
            <select id="service_id" name="service_id" class="input @error('service_id') is-invalid @enderror">
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" @selected(old('service_id', $slot->service_id) == $s->id)>{{ $s->name }} ({{ $s->duration_minutes }} min)</option>
                @endforeach
            </select>
            @error('service_id') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="slot_date">Date</label>
            <input id="slot_date" name="slot_date" type="date" value="{{ old('slot_date', $slot->slot_date?->format('Y-m-d')) }}" class="input @error('slot_date') is-invalid @enderror">
            @error('slot_date') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="form-row">
            <div class="field">
                <label for="start_time">Start time</label>
                <input id="start_time" name="start_time" type="time" value="{{ old('start_time', substr((string) $slot->start_time, 0, 5)) }}" class="input @error('start_time') is-invalid @enderror">
                @error('start_time') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="end_time">End time</label>
                <input id="end_time" name="end_time" type="time" value="{{ old('end_time', substr((string) $slot->end_time, 0, 5)) }}" class="input @error('end_time') is-invalid @enderror">
                @error('end_time') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label for="capacity">Capacity (customers)</label>
                <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $slot->capacity) }}" class="input @error('capacity') is-invalid @enderror">
                @error('capacity') <div class="error">{{ $message }}</div> @enderror
            </div>
            @if ($slot->exists)
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="input">
                        <option value="open" @selected(old('status', $slot->status) === 'open')>Open (bookable)</option>
                        <option value="closed" @selected(old('status', $slot->status) === 'closed')>Closed (hidden)</option>
                    </select>
                    <div class="hint">To cancel the slot and its bookings, use Cancel on the list.</div>
                </div>
            @else
                <div class="field">
                    <label for="repeat_days">Repeat for how many days?</label>
                    <input id="repeat_days" name="repeat_days" type="number" min="1" max="30" value="{{ old('repeat_days', 1) }}" class="input @error('repeat_days') is-invalid @enderror">
                    <div class="hint">1 = only this date. 5 = this date and the next 4 days.</div>
                    @error('repeat_days') <div class="error">{{ $message }}</div> @enderror
                </div>
            @endif
        </div>
        @unless ($slot->exists)
            <div class="field">
                <label class="check"><input type="checkbox" name="skip_weekend" value="1" @checked(old('skip_weekend', true))> Skip Fridays and Saturdays</label>
            </div>
        @endunless
        <div class="form-actions">
            <button class="btn btn-primary">{{ $slot->exists ? 'Save changes' : 'Create slot(s)' }}</button>
            <a href="{{ route('admin.slots.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
