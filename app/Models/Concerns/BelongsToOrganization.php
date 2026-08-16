<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToOrganization
{
    protected static function bootBelongsToOrganization(): void
    {
        static::addGlobalScope('organization', function (Builder $builder): void {
            $organizationId = auth()->user()?->currentOrganizationId();

            if ($organizationId) {
                $builder->where(
                    $builder->getModel()->qualifyColumn('organization_id'),
                    $organizationId
                );
            }
        });

        static::creating(function ($model): void {
            if (! $model->organization_id && auth()->check()) {
                $model->organization_id = auth()->user()->currentOrganizationId();
            }
        });
    }
}
