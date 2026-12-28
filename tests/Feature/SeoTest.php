<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Support\Portfolio;
use Database\Seeders\DatabaseSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Reads the pages the way a crawler without JavaScript does. */
class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['portfolio.admin.password' => 'secret-for-tests']);
        $this->seed(DatabaseSeeder::class);
        Post::first()->update(['is_published' => true, 'body' => '<p>Text of the article</p>', 'published_on' => '2026-12-01']);
    }

    private function read(string $path): DOMXPath
    {
        $html = $this->get($path)->assertOk()->getContent();
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="utf-8"?>'.$html);

        return new DOMXPath($document);
    }

    public function test_every_public_page_is_complete_for_search_engines(): void
    {
        $data = Portfolio::all();
        $paths = ['/', '/projects', '/about', '/blog', '/blog/'.$data['posts'][0]['slug'], ...array_map(fn ($p) => '/work/'.$p['slug'], $data['projects'])];
        $titles = $descriptions = [];

        foreach ($paths as $path) {
            foreach (['', '?lang=bn'] as $language) {
                $page = $this->read($path.$language);
                $url = rtrim(url($path), '/').$language;
                $text = fn ($query) => trim($page->evaluate("string({$query})"));

                $titles[] = $text('//title').$language;
                $description = $text('//meta[@name="description"]/@content');
                $descriptions[] = $description.$language;
                $this->assertGreaterThan(20, mb_strlen($description), $url);
                $this->assertLessThanOrEqual(160, mb_strlen($description), $url);
                $this->assertSame($url, $text('//link[@rel="canonical"]/@href'));
                $this->assertSame(3, $page->query('//link[@rel="alternate"][@hreflang]')->length, $url);
                $this->assertSame(1, $page->query('//h1')->length, $url);
                $this->assertNotSame('', $text('//h1'), $url);
                $this->assertSame(0, $page->query('//img[not(@alt)]')->length, $url);

                $schema = json_decode($text('//script[@type="application/ld+json"]'), true);
                $this->assertSame('https://schema.org', $schema['@context'] ?? null, $url);
                $this->assertContains('Person', array_column($schema['@graph'], '@type'), $url);
                $this->assertSame($url, $schema['@graph'][2]['url'], $url);
            }
        }

        $this->assertSame([], array_diff_assoc($titles, array_unique($titles)), 'Every title is unique');
        $this->assertSame([], array_diff_assoc($descriptions, array_unique($descriptions)), 'Every description is unique');
    }

    public function test_the_text_is_in_the_page_without_scripts(): void
    {
        $main = fn ($path) => $this->read($path)->evaluate('string(//main)');
        $project = Portfolio::all()['projects'][0];

        $this->assertStringContainsString($project['summary'], $main('/projects'));
        $this->assertStringContainsString($project['highlights'][0], $main("/work/{$project['slug']}"));
        $this->assertStringContainsString('Comits Computer', $main('/about'));
        $this->assertStringContainsString('Text of the article', $main('/blog/'.Portfolio::all()['posts'][0]['slug']));
    }

    public function test_the_language_in_the_address_wins_and_the_switch_still_works(): void
    {
        $this->withCookie('locale', 'en')->get('/about?lang=bn')->assertSee('<html lang="bn">', false)->assertCookie('locale', 'bn');
        $this->from('/about?lang=bn')->get('/lang/en')->assertRedirect('/about');
        $this->from('/projects?lang=bn&tool=PHP')->get('/lang/en')->assertRedirect('/projects?tool=PHP');
        $this->from('/projects?tool=PHP&lang=bn#x')->get('/lang/en')->assertRedirect('/projects?tool=PHP#x');
    }

    public function test_sitemap_lists_every_page_in_both_languages_and_errors_are_not_indexed(): void
    {
        $sitemap = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $data = Portfolio::all();
        $this->assertCount(2 * (4 + count($data['projects']) + count($data['posts'])), $sitemap->url);

        foreach ($sitemap->url as $url) {
            $this->get((string) $url->loc)->assertOk();
        }

        $this->get('/no-such-page')->assertNotFound()->assertSee('content="noindex"', false)->assertDontSee('canonical');
        $this->assertGreaterThan(100, filesize(public_path('favicon.ico')));
    }
}
