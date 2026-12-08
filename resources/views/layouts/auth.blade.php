<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · SlotBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth">
    <div class="auth-brand @yield('brand_class')">
        <a href="{{ route('home') }}" class="logo"><span class="logo-mark">S</span> SlotBook</a>
        <div>
            <h2>@yield('brand_title', 'Appointments made simple.')</h2>
            <p>@yield('brand_text', 'Book, reschedule and get reminders for your appointments, all in one place.')</p>
        </div>
        <p class="small">CSE391 · Appointment Booking System &amp; Reminders</p>
    </div>
    <div class="auth-form">
        <div class="auth-box">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
