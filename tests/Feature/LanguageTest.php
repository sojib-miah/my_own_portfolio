<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use App\Support\Portfolio;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['portfolio.admin.password' => 'secret-for-tests']);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_switch_remembers_the_language(): void
    {
        $this->from('/about')->get('/lang/bn')->assertRedirect('/about')->assertCookie('locale', 'bn');
        $this->get('/lang/fr')->assertNotFound();
        $this->get('/')->assertSee('<html lang="en">', false)->assertSee('See the projects');
        $this->withCookie('locale', 'bn')->get('/')->assertSee('<html lang="bn">', false)->assertSee('প্রজেক্টগুলো দেখুন');
    }

    public function test_content_shows_in_bangla_and_falls_back_to_english(): void
    {
        $project = Project::where('title', 'Bogura Agroo')->first();
        $this->get("/work/{$project->slug}")->assertInertia(fn (Assert $p) => $p->where('project.summary', $project->summary));
        $this->withCookie('locale', 'bn')->get("/work/{$project->slug}")->assertInertia(fn (Assert $p) => $p->where('project.summary', $project->bn['summary']));

        $project->update(['bn' => null]);
        Portfolio::flush();
        $this->withCookie('locale', 'bn')->get("/work/{$project->slug}")->assertInertia(fn (Assert $p) => $p->where('project.summary', $project->summary));
    }

    public function test_bangla_texts_are_saved_from_the_admin(): void
    {
        $this->actingAs(User::role('admin')->first() ?? User::first());
        $this->post('/admin/portfolio/skills', ['name' => 'Go', 'category' => 'Back end', 'sort' => 1, 'is_published' => 1, 'bn_name' => 'গো'])->assertSessionHasNoErrors();
        $this->assertSame('গো', Skill::latest('id')->first()->bn['name']);
    }

    public function test_form_errors_and_messages_are_in_bangla(): void
    {
        $this->withCookie('locale', 'bn')->post('/contact', [])->assertSessionHasErrors(['name' => 'নাম দিতে হবে।']);
        $this->withCookie('locale', 'bn')->post('/contact', ['name' => 'R', 'email' => 'r@example.com', 'message' => 'Hi'])
            ->assertSessionHas('status', 'বার্তা পাঠানো হয়েছে। লেখার জন্য ধন্যবাদ।');
    }

    public function test_every_text_in_the_code_has_a_bangla_translation(): void
    {
        $site = json_decode(File::get(lang_path('bn.json')), true, flags: JSON_THROW_ON_ERROR);
        $all = $site + json_decode(File::get(lang_path('admin/bn.json')), true, flags: JSON_THROW_ON_ERROR);
        $missing = [];

        foreach ([resource_path('js'), resource_path('views'), app_path(), base_path('bootstrap')] as $folder) {
            foreach (File::allFiles($folder) as $file) {
                $path = str_replace('\\', '/', $file->getPathname());
                $public = preg_match('#(Components|Pages)/Site/|Pages/Errors|views/|/(Site|Contact)Controller#', $path);
                preg_match_all('/(?:\$t|\bt|__)\(\s*(?:"((?:[^"\\\\]|\\\\.)*)"|\'((?:[^\'\\\\]|\\\\.)*)\')/', $file->getContents(), $found, PREG_SET_ORDER);

                foreach ($found as $match) {
                    $text = stripslashes($match[2] ?? $match[1]);
                    isset(($public ? $site : $all)[$text]) || $missing[] = "{$file->getFilename()}: {$text}";
                }
            }
        }

        $this->assertSame([], $missing);
    }
}
