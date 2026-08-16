<x-layouts.guest title="Register — Foreman">
    <h1 class="page-title">Create your account</h1>
    <p class="page-subtitle" style="margin-bottom:22px">You will create your organization in the next step.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="field"><label class="label" for="name">Name</label><input class="input" id="name" name="name" value="{{ old('name') }}" required autofocus>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label class="label" for="password">Password</label><input class="input" id="password" name="password" type="password" required>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label class="label" for="password_confirmation">Confirm password</label><input class="input" id="password_confirmation" name="password_confirmation" type="password" required></div>
        <button class="btn btn-primary" style="width:100%" type="submit">Continue to organization setup</button>
    </form>
    <p class="small muted" style="margin-top:18px">Already registered? <a style="color:var(--blue);font-weight:700" href="{{ route('login') }}">Sign in</a></p>
</x-layouts.guest>
