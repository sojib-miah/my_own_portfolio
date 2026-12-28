<?php

namespace App\Http\Controllers;

use App\Support\Portfolio;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class SiteController extends Controller
{
    public function home(): Response
    {
        $data = Portfolio::all();
        $projects = collect($data['projects']);

        return Inertia::render('Site/Home', [
            'shelf' => $this->shelf($data['projects']),
            'featured' => $projects->where('is_featured', true)->map($this->row(...))->values(),
            'live' => $projects->where('is_featured', false)->filter(fn ($p) => $p['live_url'] && $p['image'])
                ->take(8)->map($this->row(...))->values(),
            'skills' => $data['skills'],
            'experiences' => $data['experiences'],
            'posts' => array_map($this->postRow(...), array_slice($data['posts'], 0, 3)),
        ]);
    }

    public function projects(): Response
    {
        $projects = Portfolio::all()['projects'];

        return Inertia::render('Site/Projects', [
            'projects' => array_map($this->row(...), $projects),
            'meta' => ['title' => __('Projects'), 'description' => __(':count web apps, websites and experiments, with source code and live demos.', ['count' => count($projects)])],
        ]);
    }

    public function work(string $slug): Response
    {
        $projects = Portfolio::all()['projects'];
        $index = array_search($slug, array_column($projects, 'slug'), true);

        abort_if($index === false, 404);

        $project = $projects[$index];
        $count = count($projects);

        // The closest projects share the most tools with this one.
        $related = collect($projects)->reject(fn ($p) => $p['slug'] === $slug)
            ->sortByDesc(fn ($p) => count(array_intersect($p['stack'], $project['stack'])) + ($p['category'] === $project['category'] ? 1 : 0))
            ->take(3)->map($this->row(...))->values();

        return Inertia::render('Site/Work', [
            'project' => $project,
            'previous' => $count > 1 ? Arr::only($projects[($index - 1 + $count) % $count], ['title', 'slug']) : null,
            'next' => $count > 1 ? Arr::only($projects[($index + 1) % $count], ['title', 'slug']) : null,
            'related' => $related,
            'meta' => ['title' => $project['title'], 'description' => $project['summary'].' '.__('Built with').': '.implode(', ', $project['stack']).'.', 'image' => $project['image']],
        ]);
    }

    public function about(): Response
    {
        $data = Portfolio::all();

        return Inertia::render('Site/About', [
            'experiences' => $data['experiences'],
            'skills' => $data['skills'],
            'meta' => ['title' => __('About'), 'description' => $data['profile']['about'] ?? ''],
        ]);
    }

    public function blog(): Response
    {
        return Inertia::render('Site/Blog', [
            'posts' => array_map($this->postRow(...), Portfolio::all()['posts']),
            'meta' => ['title' => __('Writing'), 'description' => __('Notes on web development.')],
        ]);
    }

    public function post(string $slug): Response
    {
        $post = Arr::first(Portfolio::all()['posts'], fn ($post) => $post['slug'] === $slug);

        abort_unless($post, 404);

        return Inertia::render('Site/Post', [
            'post' => $post,
            'meta' => ['title' => $post['title'], 'description' => $post['excerpt']],
        ]);
    }

    /** What the Ctrl+K menu searches. Fetched the first time it opens. */
    public function search()
    {
        $data = Portfolio::all();

        return response()->json([
            ...array_map(fn ($p) => ['label' => $p['title'], 'note' => implode(', ', array_slice($p['stack'], 0, 3)), 'url' => '/work/'.$p['slug']], $data['projects']),
            ...array_map(fn ($p) => ['label' => $p['title'], 'note' => __('Article'), 'url' => '/blog/'.$p['slug']], $data['posts']),
        ]);
    }

    public function sitemap()
    {
        $data = Portfolio::all();

        // Each page with the day it last changed.
        $pages = [
            [route('home'), $latest = max([null, ...array_column($data['projects'], 'pushed_on')])],
            [route('projects'), $latest],
            [route('about'), null],
            ...($data['posts'] ? [[route('blog'), $data['posts'][0]['date']]] : []),
            ...array_map(fn ($p) => [route('work', $p['slug']), $p['pushed_on']], $data['projects']),
            ...array_map(fn ($p) => [route('post', $p['slug']), $p['date']], $data['posts']),
        ];

        return response()->view('sitemap', ['pages' => $pages])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /lang/\n\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain');
    }

    /** One book spine per project, oldest first. Bigger repositories get bigger spines. */
    private function shelf(array $projects): array
    {
        return collect($projects)->sortBy('started_on')->map(function ($p) {
            $weight = min(1, log10($p['size_kb'] + 10) / 4.6);

            return [
                ...Arr::only($p, ['title', 'slug', 'language', 'image', 'is_featured']),
                'year' => substr($p['started_on'] ?? '', 0, 4),
                'height' => $p['is_featured'] ? 100 : (int) round(58 + 34 * $weight),
                'width' => $p['is_featured'] ? 2 : round(0.85 + 0.45 * $weight, 2),
            ];
        })->values()->all();
    }

    private function row(array $project): array
    {
        return Arr::except($project, 'body');
    }

    private function postRow(array $post): array
    {
        return Arr::except($post, 'body');
    }
}
