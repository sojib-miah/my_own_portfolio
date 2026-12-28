<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['portfolio.admin.password' => 'secret-for-tests']);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_shows_published_content_only(): void
    {
        $this->get('/')->assertOk()->assertSee('Md. Sojib Mia')->assertInertia(fn (Assert $page) => $page
            ->component('Site/Home')
            ->has('shelf', 53)
            ->has('featured', 4)
            ->has('live', 8)
            ->has('experiences', 3)
            ->has('posts', 0)
            ->where('profile.name', 'Md. Sojib Mia')
            ->missing('auth')->missing('menus'));
    }

    public function test_home_runs_no_queries_once_cached(): void
    {
        $this->get('/');
        DB::enableQueryLog();
        $this->get('/')->assertOk();
        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_saving_content_refreshes_the_cache(): void
    {
        $this->get('/');
        Project::published()->first()->update(['title' => 'Renamed shop']);
        $this->get('/projects')->assertSee('Renamed shop');
    }

    public function test_every_published_project_has_a_page_and_drafts_do_not(): void
    {
        foreach (Project::published()->get() as $project) {
            $this->get("/work/{$project->slug}")->assertOk()->assertInertia(fn (Assert $p) => $p
                ->component('Site/Work')->where('project.title', $project->title)->has('related', 3)->has('next.slug'));

            if ($project->image) {
                $this->assertFileExists(public_path($project->image));
            }
        }

        $draft = Project::where('is_published', false)->first();
        $this->get("/work/{$draft->slug}")->assertNotFound();
    }

    public function test_projects_about_and_search(): void
    {
        $this->get('/projects?tool=Laravel')->assertOk()->assertInertia(fn (Assert $p) => $p->component('Site/Projects')->has('projects', 53));
        $this->get('/about')->assertOk()->assertInertia(fn (Assert $p) => $p->component('Site/About')->has('experiences', 3));
        $this->getJson('/search.json')->assertOk()->assertJsonCount(53)->assertJsonFragment(['label' => 'Bogura Agroo', 'url' => '/work/bogura-agroo']);
    }

    public function test_skills_count_the_projects_that_use_them(): void
    {
        $laravel = Project::published()->get()->filter(fn ($p) => in_array('Laravel', $p->stack))->count();
        $this->get('/')->assertInertia(fn (Assert $p) => $p->where('skills.0.skills.1', ['name' => 'Laravel', 'label' => 'Laravel', 'projects' => $laravel]));
    }

    public function test_github_sync_adds_drafts_and_updates_known_projects(): void
    {
        $repo = fn ($name, $more = []) => [
            'name' => $name, 'html_url' => "https://github.com/sojib-miah/{$name}", 'fork' => false, 'size' => 9999, 'language' => 'Go',
            'description' => null, 'homepage' => null, 'created_at' => '2026-01-02T00:00:00Z', 'pushed_at' => '2026-12-28T00:00:00Z', ...$more,
        ];
        Http::fake(['api.github.com/*' => Http::response([$repo('bogura-agroo'), $repo('new-go-api'), $repo('a-fork', ['fork' => true]), $repo('only-notes', ['language' => null])])]);

        $this->artisan('portfolio:github')->expectsOutput('1 new drafts, 1 projects updated.')->assertSuccessful();

        $this->assertDatabaseHas('projects', ['title' => 'New Go Api', 'is_published' => false]);
        $this->assertDatabaseMissing('projects', ['title' => 'A Fork']);
        $agroo = Project::where('title', 'Bogura Agroo')->first();
        $this->assertSame(9999, $agroo->size_kb);
        $this->assertStringContainsString('multivendor', $agroo->summary);
        $this->artisan('portfolio:github')->expectsOutput('0 new drafts, 0 projects updated.');
    }

    public function test_draft_posts_are_hidden_and_published_ones_listed(): void
    {
        $post = Post::first();
        $this->get('/blog')->assertOk();
        $this->get("/blog/{$post->slug}")->assertNotFound();
        $post->update(['is_published' => true, 'body' => '<p>Text</p>', 'published_on' => '2026-12-01']);
        $this->get("/blog/{$post->slug}")->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertSee("/blog/{$post->slug}");
        $this->get('/robots.txt')->assertOk()->assertSee('sitemap.xml');
        $this->get('/blogs')->assertRedirect('/blog');
    }

    public function test_contact_form_always_saves_and_notifies(): void
    {
        $data = ['name' => 'Rahim', 'email' => 'rahim@example.com', 'phone' => '০১৭১২-৩৪৫৬৭৮', 'message' => 'Hello'];
        $this->from('/')->post('/contact', $data)->assertRedirect('/')->assertSessionHas('status');
        $this->assertDatabaseHas('contacts', ['email' => 'rahim@example.com', 'phone' => '০১৭১২-৩৪৫৬৭৮']);
        $this->assertSame(1, User::first()->notifications()->count());

        $this->assertSame('Rahim', User::first()->notifications()->first()->data['user_name']);

        // Browsers may fill in fields the form does not have. The message must still be kept.
        $this->post('/contact', [...$data, 'email' => 'autofill@example.com', 'website' => 'https://example.com']);
        $this->assertDatabaseHas('contacts', ['email' => 'autofill@example.com']);
        $this->post('/contact', [...$data, 'phone' => null])->assertSessionHasNoErrors();
        $this->post('/contact', [...$data, 'phone' => 'call me'])->assertSessionHasErrors('phone');
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_reading_a_message_updates_the_list_and_the_bell(): void
    {
        $admin = User::first();
        $this->post('/contact', ['name' => 'Rahim', 'email' => 'rahim@example.com', 'message' => 'Hello']);
        $contact = Contact::first();
        $this->put("/admin/contact/{$contact->id}", ['read' => true])->assertRedirect('/admin/login');
        $this->assertNull($contact->fresh()->read_at);

        $this->actingAs($admin)->put("/admin/contact/{$contact->id}", ['read' => true])->assertRedirect();
        $this->assertNotNull($contact->fresh()->read_at);
        $this->assertSame(0, $admin->unreadNotifications()->count());

        $this->put("/admin/contact/{$contact->id}", ['read' => false]);
        $this->assertNull($contact->fresh()->read_at);
        $this->assertSame(1, $admin->unreadNotifications()->count());

        $this->delete("/admin/contact/{$contact->id}");
        $this->assertSame(0, $admin->unreadNotifications()->count());
    }

    public function test_unknown_address_shows_the_error_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertInertia(fn (Assert $p) => $p->component('Errors/Error'));
        $this->get('/a/b/c/d')->assertNotFound();
    }
}
