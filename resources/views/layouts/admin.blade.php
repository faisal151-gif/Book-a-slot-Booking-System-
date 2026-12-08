<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · SlotBook Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="logo"><span class="logo-mark">S</span> SlotBook</a>
        <a href="{{ route('admin.dashboard') }}" class="link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="dot"></span> Dashboard</a>
        <a href="{{ route('admin.slots.index') }}" class="link {{ request()->routeIs('admin.slots.*') ? 'active' : '' }}"><span class="dot"></span> Time slots</a>
        <a href="{{ route('admin.services.index') }}" class="link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><span class="dot"></span> Services</a>
        <div class="spacer"></div>
        <div class="who">
            <strong>{{ auth('admin')->user()->name }}</strong>
            {{ auth('admin')->user()->email }}
            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top:10px">
                @csrf
                <button class="btn btn-outline btn-sm btn-block">Log out</button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
</body>
</html>
