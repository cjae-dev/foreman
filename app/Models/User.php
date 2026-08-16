<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'current_organization_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtolower(trim($value)),
        );
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withPivot(['role', 'joined_at'])
            ->withTimestamps();
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)->withTimestamps();
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function currentOrganizationId(): ?int
    {
        $sessionOrganization = session()->get('current_organization_id');

        if ($sessionOrganization) {
            return $sessionOrganization;
        }

        return $this->current_organization_id;
    }

    public function currentOrganization(): ?Organization
    {
        $organizationId = $this->currentOrganizationId();

        return $organizationId
            ? $this->organizations()->whereKey($organizationId)->first()
            : null;
    }

    public function roleIn(Organization $organization): ?string
    {
        return $this->organizations()
            ->where('organizations.id', $organization->id)
            ->first()?->pivot?->role;
    }

    public function isAdminOf(Organization $organization): bool
    {
        return $this->roleIn($organization) === 'admin';
    }
}
