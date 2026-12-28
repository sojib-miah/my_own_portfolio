<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['portfolio.admin.password' => 'secret-for-tests']);
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::first();
    }

    public static function adminPages(): array
    {
        return array_map(fn ($path) => [$path], [
            'dashboard', 'roles', 'permissions', 'menus', 'users', 'profile', 'sitesettings', 'notifications', 'portfolio/profile',
            'portfolio/projects', 'portfolio/experiences', 'portfolio/skills', 'portfolio/posts',
        ]);
    }

    #[DataProvider('adminPages')]
    public function test_admin_page_opens_for_admins_only(string $path): void
    {
        $this->get("/admin/{$path}")->assertRedirect('/admin/login');
        $this->actingAs($this->admin)->get("/admin/{$path}")->assertOk();
    }

    public function test_login(): void
    {
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['login' => $this->admin->email, 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->post('/admin/login', ['login' => $this->admin->email, 'password' => 'secret-for-tests'])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }

    public function test_registration_is_off_by_default(): void
    {
        $this->get('/admin/register')->assertNotFound();
        $this->post('/admin/register', [])->assertNotFound();
    }

    public function test_menu_has_portfolio_and_no_removed_features(): void
    {
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('menus.left.1.title', 'Portfolio')
            ->has('menus.left.1.children', 5));
        $this->assertEmpty(array_intersect(['Billing', 'Docs', 'GrapesJs'], $this->admin->menus()->pluck('title')->all()));
    }

    public function test_project_can_be_created_updated_and_deleted(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);
        $data = ['title' => 'New app', 'category' => 'Web apps', 'summary' => 'Does things', 'stack' => ['Laravel', ''], 'is_published' => 1, 'sort' => 1,
            'image' => UploadedFile::fake()->image('shot.png', 2000, 1000)];

        $this->post('/admin/portfolio/projects', $data)->assertSessionHasNoErrors()->assertRedirect();
        $project = Project::where('slug', 'new-app')->firstOrFail();
        $this->assertSame(['Laravel'], $project->stack);
        $this->assertStringEndsWith('.webp', $project->image);
        Storage::disk('public')->assertExists($project->image);

        $this->post("/admin/portfolio/projects/{$project->id}", ['title' => 'Better app', 'category' => 'Web apps', 'summary' => 'x', 'live_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('live_url');
        $this->post("/admin/portfolio/projects/{$project->id}", ['title' => 'Better app', 'category' => 'Web apps', 'summary' => 'x'])->assertSessionHasNoErrors();
        $this->assertSame(['Better app', 'new-app'], [$project->refresh()->title, $project->slug]);

        $this->delete("/admin/portfolio/projects/{$project->id}")->assertRedirect();
        $this->assertModelMissing($project);
        Storage::disk('public')->assertMissing($project->image);
    }

    public function test_portfolio_needs_its_permission(): void
    {
        $sales = User::factory()->create();
        $sales->assignRole('sales');
        $this->actingAs($sales)->get('/admin/portfolio/projects')->assertForbidden();
        $this->actingAs($sales)->post('/admin/portfolio/projects', ['title' => 'x', 'summary' => 'x'])->assertForbidden();
    }

    public function test_user_can_be_created_and_edited(): void
    {
        $this->actingAs($this->admin);
        $this->post('/admin/users', ['name' => 'Customer', 'email' => 'c@example.com'])->assertSessionHasErrors('password');
        $this->post('/admin/users', ['name' => 'Customer', 'email' => 'c@example.com', 'password' => 'long-enough', 'roles' => ['sales']])->assertSessionHasNoErrors();
        $user = User::where('email', 'c@example.com')->firstOrFail();
        $this->put("/admin/users/{$user->id}", ['id' => $user->id, 'name' => 'Renamed', 'email' => 'c@example.com', 'roles' => ['sales']])->assertSessionHasNoErrors();
        $this->assertSame('Renamed', $user->refresh()->name);
    }

    public static function removedPages(): array
    {
        return array_map(fn ($path) => [$path], ['admin/billing', 'admin/create-invoice', 'admin/docs', 'admin/grapesjs', 'admin/editor', 'invoice/INV_1/token']);
    }

    #[DataProvider('removedPages')]
    public function test_removed_pages_are_not_found(string $path): void
    {
        $this->actingAs($this->admin)->get("/{$path}")->assertNotFound();
    }

    public function test_lists_are_paged_and_searchable(): void
    {
        $this->actingAs($this->admin);
        $list = fn (string $address) => $this->get("/admin/portfolio/{$address}")->assertOk()->viewData('page')['props']['items'];

        foreach (['projects' => Project::class, 'experiences' => Experience::class, 'skills' => Skill::class, 'posts' => Post::class] as $name => $model) {
            $seen = [];
            for ($page = 1, $last = 1; $page <= $last; $page++) {
                $items = $list("{$name}?page={$page}");
                $this->assertLessThanOrEqual(10, count($items['data']));
                $last = $items['last_page'];
                array_push($seen, ...array_column($items['data'], 'id'));
            }
            // Every item appears on exactly one page.
            $this->assertEqualsCanonicalizing($model::pluck('id')->all(), $seen);
        }

        $found = $list('projects?search=bogura');
        $this->assertSame(['Bogura Agroo'], array_column($found['data'], 'title'));
        $this->assertSame(0, $list('skills?search=nothing-like-this')['total']);
        $this->assertStringContainsString('search=a', $list('projects?search=a')['next_page_url']);

        $last = (int) ceil(Project::count() / 10);
        $this->get('/admin/portfolio/projects?page=999')->assertRedirect("/admin/portfolio/projects?page={$last}");
    }

    public function test_logo_and_favicon_can_be_replaced(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);
        $this->assertEqualsCanonicalizing(['id', 'logo', 'favaicon', 'created_at', 'updated_at'], Schema::getColumnListing('site_settings'));

        $this->post('/admin/sitesetting/update', ['logo' => UploadedFile::fake()->image('a.png'), 'favaicon' => UploadedFile::fake()->image('b.png')])->assertSessionHasNoErrors();
        $old = SiteSetting::first();
        Storage::disk('public')->assertExists([$old->logo, $old->favaicon]);

        $this->post('/admin/sitesetting/update', ['logo' => UploadedFile::fake()->image('c.png')])->assertSessionHasNoErrors();
        $new = SiteSetting::first();
        $this->assertSame($old->favaicon, $new->favaicon);
        Storage::disk('public')->assertMissing($old->logo);
        Storage::disk('public')->assertExists($new->logo);

        $this->post('/admin/sitesetting/update', ['logo' => UploadedFile::fake()->create('x.php', 1)])->assertSessionHasErrors('logo');
        $this->actingAs(User::factory()->create()->assignRole('sales'))->post('/admin/sitesetting/update')->assertForbidden();
    }
}
