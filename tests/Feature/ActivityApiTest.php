<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\ApiKey;
use App\Models\Activity;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ActivityApiTest extends TestCase
{
    use DatabaseTransactions;

    private function createApiKey(string $permission, array $overrides = []): array
    {
        $user = User::factory()->create();

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project',
            'website_url' => 'https://example.com',
            'status' => 'active',
        ]);

        $plainKey = 'test_' . bin2hex(random_bytes(32));

        $apiKey = ApiKey::create(array_merge([
            'project_id' => $project->id,
            'name' => 'Test Key',
            'key_hash' => hash('sha256', $plainKey),
            'permission' => $permission,
            'status' => 'active',
        ], $overrides));

        return [$project, $apiKey, $plainKey];
    }

    public function test_write_key_can_create_activity(): void
    {
        [$project, $key, $plainKey] = $this->createApiKey('write');

        $this->withToken($plainKey)
            ->postJson('/api/v1/activities', [
                'external_user_id' => 'USER_101',
                'event' => 'login',
                'description' => 'User logged in',
            ])
            ->assertCreated()
            ->assertJsonPath('activity.external_user_id', 'USER_101');

        $this->assertDatabaseHas('activities', [
            'project_id' => $project->id,
            'external_user_id' => 'USER_101',
            'event' => 'login',
        ]);
    }

    public function test_read_key_can_retrieve_activities(): void
    {
        [$project, $key, $plainKey] = $this->createApiKey('read');

        Activity::create([
            'project_id' => $project->id,
            'external_user_id' => 'USER_101',
            'event' => 'login',
        ]);

        $this->withToken($plainKey)
            ->getJson('/api/v1/activities')
            ->assertOk()
            ->assertJsonPath('activities.total', 1);
    }

    public function test_wrong_permissions_are_rejected(): void
    {
        [, , $writeKey] = $this->createApiKey('write');
        [, , $readKey] = $this->createApiKey('read');

        $this->withToken($writeKey)
            ->getJson('/api/v1/activities')
            ->assertForbidden();

        $this->withToken($readKey)
            ->postJson('/api/v1/activities', [
                'external_user_id' => 'USER_101',
                'event' => 'login',
            ])
            ->assertForbidden();
    }

    public function test_expired_and_revoked_keys_are_rejected(): void
    {
        [, , $expiredKey] = $this->createApiKey('read', [
            'expires_at' => now()->subMinute(),
        ]);

        [, $revokedApiKey, $revokedKey] = $this->createApiKey('read');

        $revokedApiKey->update(['status' => 'revoked']);

        $this->withToken($expiredKey)
            ->getJson('/api/v1/activities')
            ->assertUnauthorized();

        $this->withToken($revokedKey)
            ->getJson('/api/v1/activities')
            ->assertUnauthorized();
    }

    public function test_project_data_isolation(): void
    {
        [$projectA, , $keyA] = $this->createApiKey('read');
        [$projectB] = $this->createApiKey('read');

        $activity = Activity::create([
            'project_id' => $projectB->id,
            'external_user_id' => 'USER_B',
            'event' => 'login',
        ]);

        $this->withToken($keyA)
            ->getJson('/api/v1/activities')
            ->assertOk()
            ->assertJsonPath('activities.total', 0);

        $this->withToken($keyA)
            ->getJson('/api/v1/activities/' . $activity->id)
            ->assertNotFound();
    }

    public function test_invalid_activity_data_is_rejected(): void
    {
        [, , $plainKey] = $this->createApiKey('write');

        $this->withToken($plainKey)
            ->postJson('/api/v1/activities', [
                'external_user_id' => 123,
                'event' => '',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'external_user_id',
                'event',
            ]);
    }
}
