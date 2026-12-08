@extends('layouts.admin')
@section('title', $service->exists ? 'Edit service' : 'Add service')

@section('content')
<p><a href="{{ route('admin.services.index') }}">← Services</a></p>
<div class="card" style="max-width:640px">
    <h1>{{ $service->exists ? 'Edit service' : 'Add service' }}</h1>
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" style="margin-top:16px" novalidate>
        @csrf
        @if ($service->exists) @method('PUT') @endif
        <div class="field">
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $service->name) }}" class="input @error('name') is-invalid @enderror">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="input">{{ old('description', $service->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="form-row">
            <div class="field">
                <label for="duration_minutes">Duration (minutes)</label>
                <input id="duration_minutes" name="duration_minutes" type="number" min="5" value="{{ old('duration_minutes', $service->duration_minutes) }}" class="input @error('duration_minutes') is-invalid @enderror">
                @error('duration_minutes') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="price">Price (BDT)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $service->price) }}" class="input @error('price') is-invalid @enderror">
                @error('price') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field">
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> Active (customers can book it)</label>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary">{{ $service->exists ? 'Save changes' : 'Add service' }}</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
