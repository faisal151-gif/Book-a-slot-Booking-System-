<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SlotBook') · SlotBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="nav">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="logo"><span class="logo-mark">S</span> SlotBook</a>
        <div class="nav-links">
            @auth
                <a href="{{ route('book.index') }}" class="{{ request()->routeIs('book.*') ? 'active' : '' }}">Book appointment</a>
                <a href="{{ route('bookings.mine') }}" class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">My bookings</a>
            @endauth
        </div>
        <div class="nav-user">
            @auth
                <span class="name"><strong>{{ auth()->user()->name }}</strong></span>
                <span class="avatar">{{ strtoupper(collect(explode(' ', auth()->user()->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->join('')) }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="btn btn-outline btn-sm">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>
@yield('hero')
<main class="container">
    @include('partials.flash')
    @yield('content')
</main>
</body>
</html>
