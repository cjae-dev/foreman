<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function record(Model $subject, string $event, string $description, array $metadata = []): void
    {
        $organizationId = $subject instanceof Organization ? $subject->id : ($subject->organization_id ?? null);

        if (! $organizationId) {
            return;
        }

        Activity::withoutGlobalScope('organization')->create([
            'organization_id' => $organizationId,
            'actor_id' => auth()->id(),
            'event' => $event,
            'description' => $description,
            'subject_type' => $subject::class,
            'subject_id' => $subject->getKey(),
            'metadata' => $metadata,
        ]);
    }
}
