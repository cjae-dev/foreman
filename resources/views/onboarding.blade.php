<x-layouts.guest title="Organization setup — Foreman">
    <div class="tiny mono" style="color:var(--blue)">STEP 01 / ORGANIZATION</div>
    <h1 class="page-title" style="margin-top:10px">Create your workspace</h1>
    <p class="page-subtitle" style="margin-bottom:22px">The first user becomes the organization admin. Every project and task created afterward is scoped to this organization.</p>
    <form method="POST" action="{{ route('onboarding.store') }}">
        @csrf
        <div class="field"><label class="label" for="name">Organization name</label><input class="input" id="name" name="name" value="{{ old('name') }}" placeholder="Northstar Digital" required autofocus>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
        <button class="btn btn-primary" style="width:100%" type="submit">Create organization</button>
    </form>
    <p class="help" style="margin-top:16px">Have an invitation link? Open that invitation URL directly instead.</p>
</x-layouts.guest>
