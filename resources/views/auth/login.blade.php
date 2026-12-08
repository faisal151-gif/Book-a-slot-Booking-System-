@extends('layouts.auth')
@section('title', 'Log in')

@section('content')
<div class="auth-tabs">
    <a href="{{ route('login') }}" class="active">Log in</a>
    <a href="{{ route('register') }}">Register</a>
</div>
<h1>Welcome back</h1>
<p class="muted">Log in to book or manage your appointments.</p>

<form method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="you@example.com" autofocus>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror" placeholder="••••••••">
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
    </div>
    <button class="btn btn-primary btn-block">Log in</button>
</form>

<p class="small muted" style="margin-top:20px">No account? <a href="{{ route('register') }}">Register</a> · Staff? <a href="{{ route('admin.login') }}">Admin login</a></p>
@endsection
