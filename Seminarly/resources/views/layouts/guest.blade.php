<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <meta name="theme-color" content="#101827">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-100 antialiased">
        <main class="auth-shell">
            <a class="auth-brand" href="{{ Route::has('events.index') ? route('events.index') : '/' }}">
                <span class="brand-mark">s.</span><span>seminarly</span>
            </a>
            <section class="auth-panel">
                <div class="auth-intro"><span class="eyebrow">A space for curious minds</span><h1>Good ideas start with a gathering.</h1><p>Sign in to save your place, discover new conversations, and keep your events close.</p></div>
                <div class="auth-form">{{ $slot }}</div>
            </section>
            <a class="auth-back" href="{{ Route::has('events.index') ? route('events.index') : '/' }}">&larr; Back to exploring events</a>
        </main>
    </body>
</html>
