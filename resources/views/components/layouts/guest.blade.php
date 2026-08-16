@props(['title' => 'Foreman'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Foreman' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="blueprint-bg">
    <main class="guest-shell">
        <section class="guest-card">
            <a href="/" class="brand" style="margin-bottom:24px">
                <span class="brand-mark">F</span>
                <span>FOREMAN</span>
            </a>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            {{ $slot }}
        </section>
    </main>
</body>
</html>
