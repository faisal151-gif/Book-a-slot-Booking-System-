@extends('layouts.auth')
@section('title', 'Register')

@section('content')
<div class="auth-tabs">
    <a href="{{ route('login') }}">Log in</a>
    <a href="{{ route('register') }}" class="active">Register</a>
</div>
<h1>Create your account</h1>
<p class="muted">It takes less than a minute.</p>

<form method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" placeholder="Faisal Rahman" autofocus>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="you@example.com">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="phone">Phone <span class="muted">(optional)</span></label>
        <input id="phone" name="phone" value="{{ old('phone') }}" class="input @error('phone') is-invalid @enderror" placeholder="01712345678">
        @error('phone') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="form-row">
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror" placeholder="At least 8 characters">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" placeholder="Type it again">
        </div>
    </div>
    <button class="btn btn-primary btn-block">Create account</button>
</form>
<p class="small muted" style="margin-top:20px">Already registered? <a href="{{ route('login') }}">Log in</a></p>
@endsection
