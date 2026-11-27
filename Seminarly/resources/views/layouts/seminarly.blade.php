<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seminarly — Gather around good ideas')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<header class="site-header"><a class="brand" href="{{ route('events.index') }}"><span class="brand-mark">s.</span><span>seminarly</span></a>
    <nav class="main-nav"><a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Explore</a>
        @auth
            @if(auth()->user()->isStaff())<a href="{{ route('admin.dashboard') }}">Workspace</a>@else<a href="{{ route('my-tickets') }}">My tickets</a>@endif
            <div class="account-chip"><span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><span>{{ Str::before(auth()->user()->name,' ') }}</span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-logout">Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a><a class="button button-small" href="{{ route('register') }}">Create account <span>↗</span></a>
        @endauth
    </nav>
</header>
@if(session('success'))<div class="flash flash-success" role="status"><span>✓</span> {{ session('success') }}</div>@endif
@if($errors->any())<div class="flash flash-error" role="alert"><span>!</span> {{ $errors->first() }}</div>@endif
@yield('content')
<footer class="site-footer"><a class="brand" href="{{ route('events.index') }}"><span class="brand-mark">s.</span><span>seminarly</span></a><span>Room for curious minds. © {{ date('Y') }} Seminarly</span><a href="mailto:hello@seminarly.events">Say hello ↗</a></footer>
</body></html>
