<x-layouts.guest title="Foreman — Multi-tenant project management">
    <div class="tiny mono" style="color:var(--blue)">PROJECT CONTROL / MULTI-TENANT</div>
    <h1 class="page-title" style="font-size:2.4rem; margin-top:12px">Run work with clear boundaries.</h1>
    <p class="page-subtitle" style="font-size:1rem; line-height:1.7">Foreman is a Basecamp-lite workspace for organizations, projects, tasks, roles, and deliberately strict tenant isolation.</p>
    <div class="actions" style="margin-top:24px">
        <a class="btn btn-primary" href="{{ route('register') }}">Create workspace</a>
        <a class="btn btn-secondary" href="{{ route('login') }}">Sign in</a>
    </div>
    <div style="margin-top:28px; border-top:1px solid var(--line); padding-top:18px" class="small muted">
        Demo after seeding: <span class="mono">admin@demo.com</span> / <span class="mono">password</span>
    </div>
</x-layouts.guest>
