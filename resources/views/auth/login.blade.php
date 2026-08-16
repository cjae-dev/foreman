<x-layouts.guest title="Sign in — Foreman">
    <h1 class="page-title">Sign in</h1>
    <p class="page-subtitle" style="margin-bottom:22px">Open your organization workspace.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field"><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label class="label" for="password">Password</label><input class="input" id="password" name="password" type="password" required>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
        <label class="small" style="display:flex;gap:8px;align-items:center;margin-bottom:18px"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn btn-primary" style="width:100%" type="submit">Sign in</button>
    </form>
    <p class="small muted" style="margin-top:18px">No account? <a style="color:var(--blue);font-weight:700" href="{{ route('register') }}">Create one</a></p>
</x-layouts.guest>
