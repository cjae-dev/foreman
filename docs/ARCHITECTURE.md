# Foreman Architecture

## Tenancy boundary

Foreman uses a single database with an `organization_id` foreign key on tenant-owned records. `Project`, `Task`, and `Activity` use `App\\Models\\Concerns\\BelongsToOrganization`, which installs a global Eloquent scope based on the authenticated user's current organization.

The current organization is persisted on the user and mirrored into the session. `EnsureOrganizationSelected` confirms the selected organization is still one the authenticated user belongs to before protected workspace routes continue.

This gives Foreman two independent controls:

1. **Query isolation**: cross-tenant rows do not normally enter the model query at all.
2. **Authorization**: Policies still verify the organization and the user's role/project access before an action is allowed.

Tasks intentionally repeat `organization_id` even though it can be reached through `project_id`. The denormalization makes the security boundary direct, indexable, and easy to test without a join.

## Role model

Roles live on the `organization_user` pivot:

- `admin`: organization settings, members, all projects/tasks.
- `member`: create projects/tasks and edit work they can access.
- `viewer`: read-only access to projects they have been added to.

Project membership is a separate `project_user` pivot. This keeps organization membership and project access as different concerns.

## Audit trail

`ProjectObserver` and `TaskObserver` write to the `activities` table through `ActivityLogger`. The dashboard exposes recent activity without coupling controllers to logging details.

## Notifications and queues

Organization invitations, task assignments, and due-soon reminders implement `ShouldQueue`. The default `.env.example` uses Laravel's database queue so XAMPP does not need Redis.

Run the worker with:

```bash
php artisan queue:work
```

A scheduled command queues reminders for unfinished tasks due tomorrow:

```bash
php artisan foreman:notify-due-tasks
```

For local schedule testing:

```bash
php artisan schedule:work
```

## Security tests

`TenancyIsolationTest` deliberately logs in as a user from Organization A and requests IDs owned by Organization B. Route-model binding resolves through the tenant global scope, so those records return 404 rather than leaking whether they exist.
