<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_return_successful_responses(): void
    {
        $this->get('/')->assertOk()->assertSee('DEWA')->assertSee('KUSUMA.');
        $this->get('/about')->assertOk()->assertSee('I Dewa Gede Kusuma Jaya Dinata');
        $this->get('/experience')->assertOk()->assertSee('OUDPEDIA');
        $this->get('/projects')->assertOk()->assertSee('OUDPEDIA');
        $this->get('/projects/oudpedia-platform')->assertOk();
        $this->get('/quality-assurance')->assertOk();
        $this->get('/resume')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk();
    }

    public function test_unpublished_project_returns_404(): void
    {
        $project = Project::first();
        $project->update(['is_published' => false]);

        $this->get('/projects/'.$project->slug)->assertNotFound();
    }

    public function test_locale_switching_works(): void
    {
        $this->get('/locale/id')->assertRedirect();
        $this->get('/')->assertSee('Karya Pilihan');
    }

    public function test_contact_form_validates_and_stores_message(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'invalid-email',
            'subject' => '',
            'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post('/contact', [
            'name' => 'Recruiter Test',
            'email' => 'recruiter@example.com',
            'subject' => 'QA Opportunity',
            'message' => 'Hello Dewa, we would like to discuss a QA role.',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'recruiter@example.com',
            'subject' => 'QA Opportunity',
        ]);
    }

    public function test_admin_requires_authentication_and_can_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => 'dewanataaa121@gmail.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'dewanataaa121@gmail.com',
            'password' => 'AdminDewa2026!',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_admin_can_create_project(): void
    {
        $user = User::first();

        $this->actingAs($user)
            ->post('/admin/projects', [
                'title_en' => 'Test Project',
                'title_id' => 'Proyek Uji',
                'short_description_en' => 'Short description EN',
                'short_description_id' => 'Deskripsi singkat ID',
                'status' => 'completed',
                'is_published' => '1',
                'display_order' => 10,
            ])
            ->assertRedirect('/admin/projects');

        $this->assertDatabaseHas('projects', ['slug' => 'test-project']);
    }
}
