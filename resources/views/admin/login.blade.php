@extends('layouts.auth')
@section('title', 'Admin login')
@section('brand_class', 'admin')
@section('brand_title', 'Admin panel')
@section('brand_text', 'Manage services, time slots and bookings. Staff accounts only.')

@section('content')
<h1>Admin login</h1>
<p class="muted">Staff accounts only.</p>

<form method="POST" action="{{ route('admin.login') }}" novalidate>
    @csrf
    <div class="field">
        <label for="email">Admin email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="admin@slotbook.test" autofocus>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror">
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
    </div>
    <button class="btn btn-primary btn-block">Log in as admin</button>
</form>
<p class="small muted" style="margin-top:20px"><a href="{{ route('login') }}">← Customer login</a></p>
@endsection
