<?php

namespace App\Support;

use App\Http\Middleware\SetLocale;
use Illuminate\Support\Str;

/** The title, description, addresses and structured data search engines read on a public page. */
class Seo
{
    public static function for(array $page): array
    {
        $props = $page['props'];
        $profile = $props['profile'] ?? null;
        $meta = $props['meta'] ?? [];
        $name = $profile['name'] ?? config('app.name');
        $url = self::url(url()->current());

        $seo = [
            'name' => $name,
            'title' => isset($meta['title']) ? "{$meta['title']} | {$name}" : ($profile ? "{$name}, {$profile['job_title']}" : $name),
            'description' => Str::limit(Str::squish($meta['description'] ?? $profile['intro'] ?? ''), 157, '…', preserveWords: true),
            'image' => url($meta['image'] ?? '/images/share.jpg'),
            'url' => $url,
            'type' => $page['component'] === 'Site/Post' ? 'article' : 'website',
            // Error pages have no address worth indexing.
            'index' => ! str_starts_with($page['component'], 'Errors/'),
        ];

        return [...$seo, 'schema' => $seo['index'] && $profile ? self::schema($page['component'], $props, $seo) : null];
    }

    /** Each language has its own address, because crawlers do not keep the language cookie. */
    public static function url(string $url, ?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'bn' ? "{$url}?lang=bn" : $url;
    }

    /** The same page in every language, for hreflang. */
    public static function alternates(string $url): array
    {
        return [
            ...array_combine(SetLocale::LOCALES, array_map(fn ($locale) => self::url($url, $locale), SetLocale::LOCALES)),
            'x-default' => $url,
        ];
    }

    private static function schema(string $component, array $props, array $seo): string
    {
        $me = ['@id' => url('/').'#me'];
        $base = ['url' => $seo['url'], 'name' => $seo['title'], 'description' => $seo['description'], 'inLanguage' => app()->getLocale()];
        $project = $props['project'] ?? null;
        $post = $props['post'] ?? null;

        $main = match ($component) {
            'Site/Home', 'Site/About' => ['@type' => 'ProfilePage', ...$base, 'mainEntity' => $me],
            'Site/Projects' => ['@type' => 'CollectionPage', ...$base, 'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => count($props['projects']),
                'itemListElement' => array_map(fn ($p, $i) => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $p['title'], 'url' => self::url(route('work', $p['slug'])),
                ], $props['projects'], array_keys($props['projects'])),
            ]],
            'Site/Work' => [
                '@type' => $project['repo_url'] ? 'SoftwareSourceCode' : 'CreativeWork',
                ...$base,
                'name' => $project['title'],
                'image' => $seo['image'],
                'author' => $me,
                'keywords' => implode(', ', $project['stack']),
                'dateCreated' => $project['started_on'],
                'dateModified' => $project['pushed_on'],
                ...($project['repo_url'] ? ['codeRepository' => $project['repo_url'], 'programmingLanguage' => $project['language']] : []),
            ],
            'Site/Post' => [
                '@type' => 'BlogPosting', ...$base, 'headline' => $post['title'], 'image' => $seo['image'],
                'datePublished' => $post['date'], 'author' => $me, 'mainEntityOfPage' => $seo['url'],
            ],
            default => ['@type' => 'CollectionPage', ...$base],
        };

        $parent = match ($component) {
            'Site/Work' => [__('Projects'), route('projects')],
            'Site/Post' => [__('Writing'), route('blog')],
            default => null,
        };
        $trail = array_filter([[__('Home'), route('home')], $parent, [$props['meta']['title'] ?? null, url()->current()]]);

        return json_encode(['@context' => 'https://schema.org', '@graph' => array_map(array_filter(...), array_values(array_filter([
            self::person($props['profile']),
            ['@type' => 'WebSite', '@id' => url('/').'#site', 'url' => url('/'), 'name' => $props['profile']['name'], 'inLanguage' => SetLocale::LOCALES, 'publisher' => $me],
            $main,
            $component === 'Site/Home' ? null : ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($step, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $step[0], 'item' => self::url($step[1]),
            ], array_values($trail), array_keys(array_values($trail)))],
        ])))], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private static function person(array $profile): array
    {
        return [
            '@type' => 'Person',
            '@id' => url('/').'#me',
            'name' => $profile['name'],
            'jobTitle' => $profile['job_title'],
            'description' => $profile['intro'],
            'url' => url('/'),
            'image' => url($profile['photo']),
            'address' => $profile['location'],
            'knowsAbout' => array_merge(...array_map(fn ($group) => array_column(array_filter($group['skills'], fn ($s) => $s['projects']), 'name'), Portfolio::all()['skills'])),
            'sameAs' => array_values(array_filter([$profile['github'], $profile['linkedin'], $profile['facebook']])),
        ];
    }
}
