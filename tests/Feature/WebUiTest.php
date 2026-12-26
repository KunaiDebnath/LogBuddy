<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ApiKey;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WebUiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertOk()->assertSee('LogBuddy')->assertSee('See every user action, clearly and effortlessly');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/quick-start')->assertRedirect('/login');
        $this->get('/projects')->assertRedirect('/login');
        $this->get('/api-keys')->assertRedirect('/login');
        $this->get('/activity-logs')->assertRedirect('/login');
        $this->get('/analytics')->assertRedirect('/login');
        $this->get('/api-docs')->assertRedirect('/login');
        $this->get('/settings')->assertRedirect('/login');
    }

    public function test_auth_pages_render_and_user_can_register_and_login(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in to your account');
        $this->get('/register')->assertOk()->assertSee('Create your workspace');
        $this->get('/forgot-password')->assertOk()->assertSee('Reset your password');

        $this->post('/register', [
            'name' => 'Alex Rivera',
            'email' => 'alex@acme.dev',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/quick-start')->assertSessionHas('start_tour', true);

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'alex@acme.dev',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_authenticated_pages_render_with_real_data(): void
    {
        $user = User::factory()->create(['name' => 'Alex Rivera', 'email' => 'alex@acme.dev']);
        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Checkout Service API',
            'website_url' => 'https://checkout.acme.dev',
            'status' => 'active',
        ]);
        $apiKey = ApiKey::create([
            'project_id' => $project->id,
            'name' => 'Production Write',
            'key_hash' => hash('sha256', 'secret'),
            'permission' => 'write',
            'status' => 'active',
        ]);
        Activity::create([
            'project_id' => $project->id,
            'external_user_id' => 'usr_9f8a21',
            'event' => 'invoice.paid',
            'description' => 'Subscription settled',
            'metadata' => ['amount_cents' => 14900],
            'ip_address' => '198.51.100.42',
            'user_agent' => 'TestAgent/1.0',
        ]);

        $this->actingAs($user);

        $this->get('/quick-start')->assertOk()->assertSee('Quick Start Guide');
        $this->get('/dashboard')->assertOk()->assertSee('Dashboard Overview')->assertSee('invoice.paid');
        $this->get('/dashboard?range=30d')->assertOk();
        $this->get('/projects')->assertOk()->assertSee('Checkout Service API');
        $this->get("/projects/{$project->id}")->assertOk()->assertSee('Checkout Service API')->assertSee('Production Write');
        $this->get('/api-keys')->assertOk()->assertSee('Production Write');
        $this->get('/activity-logs?event=invoice.paid')->assertOk()->assertSee('usr_9f8a21')->assertSee('Subscription settled');
        $this->get('/activity-logs?from=2020-01-01&to=2030-01-01&per_page=50')->assertOk()->assertSee('usr_9f8a21');
        $this->get('/analytics?range=30d')->assertOk()->assertSee('Daily Activity Trends')->assertSee('usr_9f8a21');
        $this->get('/api-docs')->assertOk()->assertSee('How LogBuddy Works');
        $this->get('/settings')->assertOk()->assertSee('Account Settings')->assertSee('alex@acme.dev');
    }

    public function test_project_and_api_key_crud_and_ownership_isolation(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherProject = Project::create([
            'user_id' => $otherUser->id,
            'name' => 'Other Project',
            'website_url' => 'https://other.example.com',
            'status' => 'active',
        ]);

        $this->actingAs($user);

        // Ownership isolation
        $this->get("/projects/{$otherProject->id}")->assertNotFound();

        // Create project
        $this->post('/projects', [
            'name' => 'Billing Portal',
            'website_url' => 'https://billing.acme.dev',
        ])->assertRedirect('/projects');

        $project = Project::where('user_id', $user->id)->where('name', 'Billing Portal')->firstOrFail();

        // Generate API key
        $response = $this->post('/api-keys', [
            'project_id' => $project->id,
            'name' => 'Billing Reader',
            'permission' => 'read',
        ]);
        $response->assertRedirect('/api-keys');
        $response->assertSessionHas('plain_key');

        $apiKey = ApiKey::where('project_id', $project->id)->firstOrFail();
        $this->delete("/api-keys/{$apiKey->id}")->assertRedirect();
        $this->assertSame('revoked', $apiKey->fresh()->status);

        // Deactivate project
        $this->delete("/projects/{$project->id}")->assertRedirect();
        $this->assertSame('inactive', $project->fresh()->status);
    }
}
