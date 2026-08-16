<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\OrganizationInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InvitationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_invite_new_user_who_accepts_and_joins_with_selected_role(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $organization = Organization::factory()->create();
        $organization->users()->attach($admin->id, ['role' => 'admin', 'joined_at' => now()]);
        $admin->update(['current_organization_id' => $organization->id]);

        $this->actingAs($admin)
            ->withSession(['current_organization_id' => $organization->id])
            ->post(route('invitations.store'), [
                'email' => 'new.member@example.com',
                'role' => 'member',
            ])
            ->assertRedirect();

        $invitation = Invitation::where('email', 'new.member@example.com')->firstOrFail();
        $plainToken = null;

        Notification::assertSentOnDemand(
            OrganizationInvitationNotification::class,
            function (OrganizationInvitationNotification $notification) use (&$plainToken): bool {
                $plainToken = $notification->plainToken;
                return true;
            }
        );

        $this->post(route('logout'));

        $this->post(route('invitations.accept', $plainToken), [
            'name' => 'New Member',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $newUser = User::where('email', 'new.member@example.com')->firstOrFail();
        $this->assertDatabaseHas('organization_user', [
            'organization_id' => $organization->id,
            'user_id' => $newUser->id,
            'role' => 'member',
        ]);
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }
}
