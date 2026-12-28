<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_before_managing_projects(): void
    {
        $this->get(route('projects.manage'))
            ->assertRedirect(route('login'));
    }

    public function test_non_owner_cannot_manage_projects(): void
    {
        config(['portfolio.owner_email' => 'owner@example.com']);

        $this->actingAs(User::factory()->create([
            'email' => 'visitor@example.com',
        ]));

        $this->get(route('projects.manage'))->assertForbidden();
    }

    public function test_owner_needs_a_signed_manage_projects_url(): void
    {
        config(['portfolio.owner_email' => 'owner@example.com']);

        $owner = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        $this->actingAs($owner)
            ->get(route('projects.manage'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->actingAs($owner);

        $signedUrl = URL::temporarySignedRoute(
            'projects.manage',
            now()->addMinutes(5),
        );

        $this->get($signedUrl)->assertOk();
    }

    public function test_owner_can_create_update_and_delete_projects(): void
    {
        config(['portfolio.owner_email' => 'owner@example.com']);

        $owner = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        $this->actingAs($owner)
            ->post(route('projects.store'), [
                'title' => 'Portfolio App',
                'description' => 'A Laravel and Vue portfolio.',
                'category' => 'Web',
                'project_url' => 'https://example.com',
            ])
            ->assertRedirectContains('/manage-projects?expires=');

        $project = Project::where('title', 'Portfolio App')->firstOrFail();

        $this->put(route('projects.update', $project), [
            'title' => 'Updated Portfolio App',
            'description' => 'Updated description.',
            'category' => 'Information System',
            'project_url' => 'https://example.com/updated',
        ])->assertRedirectContains('/manage-projects?expires=');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated Portfolio App',
        ]);

        $this->delete(route('projects.destroy', $project))
            ->assertRedirectContains('/manage-projects?expires=');

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }

    public function test_project_title_is_required(): void
    {
        config(['portfolio.owner_email' => 'owner@example.com']);

        $owner = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        $this->actingAs($owner)
            ->post(route('projects.store'), [
                'title' => '',
                'description' => 'Missing title.',
            ])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('projects', 0);
    }
}
