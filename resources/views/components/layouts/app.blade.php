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
<div class="app-shell">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">F</span>
            <span>FOREMAN</span>
        </a>

        <div class="org-box">
            <div class="tiny" style="color:#8FB0C6">Current organization</div>
            <div class="org-name" style="margin-top:5px">{{ $layoutCurrentOrganization?->name ?? 'No organization' }}</div>
            @if($layoutOrganizations->count() > 1)
                <div style="margin-top:10px; display:grid; gap:6px">
                    @foreach($layoutOrganizations as $organizationOption)
                        @if($organizationOption->id !== $layoutCurrentOrganization?->id)
                            <form method="POST" action="{{ route('organizations.switch', $organizationOption) }}">
                                @csrf
                                <button class="btn-link small" type="submit">Switch to {{ $organizationOption->name }}</button>
                            </form>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div class="nav-label">Workspace</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a>

        <div class="nav-label" style="margin-top:16px">Settings</div>
        <a class="nav-link {{ request()->routeIs('organization.*') || request()->routeIs('invitations.*') ? 'active' : '' }}" href="{{ route('organization.edit') }}">Organization</a>
        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profile</a>

        <div class="sidebar-footer">
            <div class="small" style="font-weight:700">{{ auth()->user()->name }}</div>
            <div class="small" style="color:#9DB5C5; margin:3px 0 12px">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-link" type="submit">Sign out</button></form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="mono tiny" style="color:var(--blue)">WORKSPACE / {{ strtoupper($layoutCurrentOrganization?->slug ?? 'SETUP') }}</div>
            <div class="small muted">{{ now()->format('M d, Y') }}</div>
        </header>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            {{ $slot }}
        </div>
    </main>
</div>
</body>
</html>
