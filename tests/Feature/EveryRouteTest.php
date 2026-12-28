<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use App\Support\Portfolio;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** Calls every route the app defines with good, missing and nonsense input. None may answer with a server error. */
class EveryRouteTest extends TestCase
{
    use RefreshDatabase;

    private const FIELDS = [
        'name', 'email', 'phone', 'message', 'login', 'password', 'password_confirmation', 'token', 'title', 'slug', 'route', 'icon', 'status',
        'role', 'roles', 'permissions', 'permission_class', 'parent_id', 'order_by', 'menus', 'body', 'type', 'search', 'page', 'logo', 'favaicon',
        'summary', 'excerpt', 'stack', 'highlights', 'models', 'points', 'category', 'live_url', 'is_published', 'published_on',
        'image', 'photo', 'resume', 'headline', 'intro', 'job_title', 'website', 'read', 'current_password', 'sort',
        'bn_name', 'bn_title', 'bn_summary', 'bn_highlights', 'bn_points', 'bn_body', 'bn_intro',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withoutMiddleware([ThrottleRequests::class, PreventRequestForgery::class]);
        config(['portfolio.admin.password' => 'secret-for-tests']);
        Storage::fake('public');
        Mail::fake();
        Http::fake(['*' => Http::response([])]);
        $this->seed(DatabaseSeeder::class);
        Post::first()->update(['is_published' => true, 'body' => '<p>Text</p>', 'published_on' => '2026-12-01']);
    }

    public static function inputs(): array
    {
        return [
            'nothing' => [[]],
            'lists' => [array_fill_keys(self::FIELDS, ['x' => ['y']])],
            'long text' => [array_fill_keys(self::FIELDS, str_repeat('নমুনা ', 80))],
        ];
    }

    #[DataProvider('inputs')]
    public function test_no_route_fails_with_a_server_error(array $input): void
    {
        $sample = $this->sample();
        $problems = [];
        $calls = 0;

        foreach (Route::getRoutes() as $route) {
            if (str_starts_with($route->uri(), '_') || str_starts_with($route->uri(), 'storage/') || $route->uri() === 'up') {
                continue;
            }

            foreach (array_intersect($route->methods(), ['GET', 'POST', 'PUT', 'DELETE']) as $method) {
                foreach ([$this->address($route->uri(), $sample), $this->address($route->uri(), null)] as $uri) {
                    foreach ([false, true] as $signedIn) {
                        // Undone after each call, so every route finds the same records.
                        DB::beginTransaction();
                        $this->app['auth']->forgetGuards();
                        $this->flushSession();
                        $signedIn && $this->actingAs($sample['admin']->fresh());

                        $response = $this->call($method, $uri, $input);
                        $calls++;

                        if ($response->getStatusCode() >= 500) {
                            $e = $response->exception;
                            $problems["{$method} {$uri}"] = $e ? class_basename($e).' '.substr($e->getMessage(), 0, 160).' @ '.basename($e->getFile()).':'.$e->getLine() : $response->getStatusCode();
                        }

                        DB::rollBack();
                        Portfolio::flush();
                    }
                }
            }
        }

        $this->assertGreaterThan(150, $calls);
        $this->assertSame([], $problems, print_r($problems, true));
    }

    public function test_valid_forms_work_and_one_bad_field_never_breaks_them(): void
    {
        $sample = $this->sample();
        $this->actingAs($sample['admin']);
        $n = 0;

        $forms = [
            '/admin/roles' => fn () => ['name' => 'r'.++$n, 'permissions' => [Permission::first()->name]],
            '/admin/permissions' => fn () => ['name' => 'p'.++$n],
            '/admin/menus' => fn () => ['title' => 'M', 'parent_id' => '', 'permission_class' => [Permission::first()->name], 'route' => '#', 'icon' => '', 'status' => true, 'top' => false, 'left' => true, 'footer' => false, 'order_by' => 1],
            '/admin/users' => fn () => ['name' => 'U', 'email' => 'u'.++$n.'@example.com', 'password' => 'secret1', 'roles' => ['sales'], 'permissions' => [Permission::first()->name], 'menus' => [$sample['menu']]],
            '/admin/sitesetting/update' => fn () => ['logo' => null, 'favaicon' => null],
            '/admin/profile' => fn () => ['name' => 'Admin'],
            '/admin/portfolio/projects' => fn () => ['title' => 'P', 'category' => 'Web apps', 'summary' => 's', 'stack' => ['Go'], 'highlights' => [], 'models' => [], 'started_on' => '2026-01-01', 'sort' => 1, 'is_published' => 1, 'role' => 'r', 'live_url' => 'https://example.com', 'language' => 'Go', 'body' => 'x', 'bn_title' => 'প', 'bn_highlights' => ['ক'], 'bn_body' => ''],
            '/admin/portfolio/experiences' => fn () => ['type' => 'work', 'title' => 'T', 'organisation' => 'O', 'period' => '2026', 'points' => ['a'], 'bn_points' => ['ক'], 'sort' => 1, 'is_published' => 1],
            '/admin/portfolio/skills' => fn () => ['name' => 'Go', 'category' => 'Back end', 'sort' => 1, 'is_published' => 1],
            '/admin/portfolio/posts' => fn () => ['title' => 'T', 'excerpt' => 'E', 'body' => 'B', 'published_on' => '2026-01-01', 'is_published' => 1],
            '/admin/portfolio/profile' => fn () => ['name' => 'N', 'job_title' => 'J', 'headline' => 'H', 'intro' => 'I', 'about' => 'A', 'email' => 'a@example.com', 'github' => 'https://github.com/x', 'phone' => '1', 'location' => 'D', 'bn_name' => 'ন'],
            '/contact' => fn () => ['name' => 'N', 'email' => 'a@example.com', 'phone' => '+880 1712-345678', 'message' => 'M'],
        ];
        $bad = ['list' => ['x' => ['y']], 'long' => str_repeat('a', 70000), 'word' => 'abc', 'null' => null, 'huge' => '99999999999999999999', 'negative' => -5];
        $problems = [];

        foreach ($forms as $uri => $form) {
            $response = $this->post($uri, $form());
            $this->assertLessThan(400, $response->getStatusCode(), $uri.' '.$response->exception?->getMessage());
            $response->assertSessionHasNoErrors();

            foreach (array_keys($form()) as $field) {
                foreach ($bad as $kind => $value) {
                    $response = $this->post($uri, [...$form(), $field => $value]);

                    if ($response->getStatusCode() >= 500) {
                        $problems["{$uri} {$field} {$kind}"] = substr($response->exception?->getMessage() ?? '', 0, 150);
                    }
                }
            }
        }

        $this->assertSame([], $problems, print_r($problems, true));
        $this->get('/about')->assertInertia(fn ($page) => $page->component('Site/About'));
    }

    /** One record of every kind the routes point at. */
    private function sample(): array
    {
        static $n = 0;
        $n++;
        $admin = User::role('admin')->first() ?? tap(User::factory()->create())->assignRole(Role::findOrCreate('admin', 'web'));

        return [
            'admin' => $admin,
            'user' => User::factory()->create()->id,
            'contact' => Contact::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hi'])->id,
            'role' => Role::create(['name' => "role{$n}", 'guard_name' => 'web'])->id,
            'permission' => Permission::create(['name' => "permission{$n}", 'guard_name' => 'web'])->id,
            'menu' => Menu::create(['title' => "Menu {$n}", 'route' => "x{$n}", 'order_by' => 1, 'status' => 1])->id,
            'project' => Project::create(['title' => "P{$n}", 'slug' => "p-{$n}", 'summary' => 'x'])->id,
        ];
    }

    private function address(string $uri, ?array $sample): string
    {
        return preg_replace_callback('/\{(\w+)\??\}/', function ($match) use ($uri, $sample) {
            if (! $sample) {
                return $match[1] === 'resource' ? 'nonsense' : '999999999';
            }

            return match ($match[1]) {
                'id' => $sample['project'],
                'resource' => 'projects',
                'locale' => 'bn',
                'slug' => match (true) {
                    str_starts_with($uri, 'work') => Project::published()->value('slug') ?? 'none',
                    str_starts_with($uri, 'blog') => Post::published()->value('slug') ?? 'none',
                },
                'token' => 'token',
                'fallbackPlaceholder' => 'no/such/page',
                default => $sample[$match[1]],
            };
        }, $uri);
    }
}
