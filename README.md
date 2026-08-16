# Foreman

**Foreman** is a portfolio-grade multi-tenant project manager built with Laravel 12. It demonstrates SaaS fundamentals that matter in production: organization isolation, role-based authorization, project-level access, invitation flows, audit logging, queued notifications, relational modeling, and feature tests that try to break tenant boundaries.

## Target environment

This ZIP is configured for the local environment discussed for the project:

- Laravel Framework **12.56.0**
- PHP **8.2+** (your machine: PHP 8.2.12)
- MariaDB / MySQL driver (your XAMPP: MariaDB 10.4.32)
- Blade + Tailwind CSS 4
- Database queues
- PHPUnit feature tests

`vendor/` and `node_modules/` are intentionally not included. This is normal for a Laravel repository. Install them locally with Composer and npm.

## Features included

### Multi-tenant foundation

- Organization onboarding
- Users can belong to multiple organizations
- Current organization switcher
- `organization_id` global scope on tenant-owned models
- Middleware validates current organization membership
- Direct organization ID on tasks for simple and indexable isolation
- Cross-tenant route-model binding returns 404

### Roles and authorization

- Admin
- Member
- Viewer
- Laravel Policies / Gates on projects, tasks, and organization management
- Separate project membership through `project_user`
- Viewer is read-only

### Project and task management

- Project CRUD
- Active / archived project state
- Project member management
- Task CRUD
- `TASK-0001` style technical references
- Assignee, due date, status, and priority
- Dashboard with active projects, assigned tasks, due-soon work, status distribution, and activity

### Invitations

- Admin chooses email and role
- Secure random invitation token stored as a one-way hash
- 7-day expiry
- Existing-account and new-account acceptance paths
- Invitation delivery is queued

### Audit trail

- Project created / updated / status changed / deleted
- Task created / updated / status changed / reassigned / deleted
- Implemented with Eloquent Observers and `ActivityLogger`

### Queued notifications

- Organization invitation
- Task assignment
- Task due tomorrow
- Database queue works without Redis
- Default local mail transport is `log`

### Tests

- `TenancyIsolationTest`
- `ProjectPolicyTest`
- `TaskPolicyTest`
- `InvitationFlowTest`

## XAMPP setup on Windows

### 1. Extract the project

Example location:

```text
C:\xampp\htdocs\foreman
```

Open Command Prompt or PowerShell inside that folder.

### 2. Start XAMPP MySQL

Open XAMPP Control Panel and start **MySQL**.

Apache is optional if you use `php artisan serve`.

### 3. Create the database

Using phpMyAdmin, create a database named:

```text
foreman
```

Or from Command Prompt:

```bash
C:\xampp\mysql\bin\mysql.exe -u root
```

Then:

```sql
CREATE DATABASE foreman CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 4. Install PHP dependencies

```bash
composer install
```

### 5. Create `.env`

Command Prompt:

```bat
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

The included `.env.example` already targets XAMPP's common local database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foreman
DB_USERNAME=root
DB_PASSWORD=
```

If your MariaDB root account has a password, add it to `DB_PASSWORD`.

### 6. Generate the Laravel key

```bash
php artisan key:generate
```

### 7. Migrate and seed demo data

```bash
php artisan migrate --seed
```

### 8. Install frontend dependencies

```bash
npm install
npm run build
```

For frontend development instead:

```bash
npm run dev
```

Keep that terminal open while working.

### 9. Run Foreman

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Demo accounts

All seeded accounts use:

```text
Password: password
```

| Role | Email |
| --- | --- |
| Admin | `admin@demo.com` |
| Member | `member@demo.com` |
| Viewer | `viewer@demo.com` |
| Multi-org consultant | `consultant@demo.com` |

The consultant belongs to both **Northstar Digital** and **Atlas Studio**, which makes the organization switcher easy to demonstrate.

## Run the queue worker

The `.env.example` uses:

```env
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

Run:

```bash
php artisan queue:work
```

Queued invitation/assignment emails will be written to:

```text
storage\logs\laravel.log
```

This lets you test the complete queue flow without configuring a real email provider.

## Due-soon scheduler

Run manually:

```bash
php artisan foreman:notify-due-tasks
```

Or run Laravel's scheduler locally:

```bash
php artisan schedule:work
```

The scheduled job runs daily at 08:00 and queues notifications for unfinished tasks due the next day.

## Run tests

```bash
php artisan test
```

Tests use an in-memory SQLite database, so they do not modify your MariaDB demo database.

The most important test is:

```text
tests/Feature/TenancyIsolationTest.php
```

It intentionally tries to access and modify another organization's project/task IDs.

## Main architecture

```text
User
  └── belongsToMany Organization (organization_user + role)

Organization
  ├── hasMany Project
  ├── hasMany Task
  ├── hasMany Invitation
  └── hasMany Activity

Project
  ├── belongsTo Organization
  ├── belongsToMany User (project_user)
  └── hasMany Task

Task
  ├── belongsTo Project
  ├── belongsTo Organization
  ├── belongsTo User (assignee)
  └── belongsTo User (creator)
```

Read [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) for the tenancy, policy, observer, queue, and testing rationale.

## Important source locations

```text
app/Models/Concerns/BelongsToOrganization.php
app/Http/Middleware/EnsureOrganizationSelected.php
app/Policies/
app/Observers/
app/Notifications/
database/migrations/
database/seeders/DemoDataSeeder.php
tests/Feature/
```

## UI direction

The interface follows the blueprint / drafting-table concept:

- off-white paper background
- deep blueprint navy
- technical blue actions and references
- sage green completed states
- amber in-progress / deadline states
- flatter tables and hairline dividers
- monospace task references such as `TASK-0042`
- restrained motion and minimal visual noise

## Notes

Foreman intentionally uses a single-database tenancy design instead of separate databases per organization. The portfolio goal is to make tenant boundaries obvious, auditable, and testable while keeping local setup straightforward.

For production, replace the log mailer, configure a durable queue worker process, configure HTTPS/session security, add email verification/password reset screens as needed, and deploy with normal Laravel production optimization commands.
