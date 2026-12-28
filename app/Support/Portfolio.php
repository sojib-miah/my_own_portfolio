<?php

namespace App\Support;

use App\Http\Middleware\SetLocale;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Cache;

/**
 * Everything the public site shows, cached as one plain array.
 * With a file or memory cache store, public pages run no database queries.
 */
class Portfolio
{
    private const KEY = 'portfolio';

    public static function all(): array
    {
        return Cache::rememberForever(self::KEY.':'.app()->getLocale(), fn () => self::withSkillCounts([
            'profile' => self::loadProfile(),
            'projects' => Project::published()->orderBy('sort')->orderBy('id')->get()->map(fn (Project $p) => [
                ...$p->only('slug', 'live_url', 'repo_url', 'category', 'language', 'size_kb', 'is_featured'),
                ...$p->localized('title', 'role', 'summary', 'body'),
                'stack' => $p->stack ?? [],
                'highlights' => $p->localized('highlights')['highlights'] ?? [],
                'models' => $p->models ?? [],
                'started_on' => $p->started_on?->toDateString(),
                'pushed_on' => $p->pushed_on?->toDateString(),
                'image' => self::url($p->image),
            ])->all(),
            'experiences' => Experience::published()->orderBy('sort')->orderBy('id')->get()->map(fn (Experience $e) => [
                ...$e->only('id', 'type'),
                ...$e->localized('title', 'organisation', 'period'),
                'points' => $e->localized('points')['points'] ?? [],
            ])->all(),
            'skills' => Skill::published()->orderBy('sort')->orderBy('id')->get()
                ->groupBy('category')
                ->map(fn ($skills) => [
                    'category' => $skills->first()->localized('category')['category'],
                    'skills' => $skills->map(fn (Skill $s) => ['name' => $s->name, 'label' => $s->localized('name')['name']])->all(),
                ])
                ->values()->all(),
            'posts' => Post::published()->latest('published_on')->latest('id')->get()->map(fn (Post $p) => [
                ...$p->only('slug'),
                ...$p->localized('title', 'excerpt', 'body'),
                'date' => $p->published_on?->toDateString(),
                'minutes' => max(1, (int) ceil(str_word_count(strip_tags($p->body ?? '')) / 200)),
            ])->all(),
        ]));
    }

    /** Next to each skill, how many published projects use it. */
    private static function withSkillCounts(array $data): array
    {
        $uses = array_count_values(array_merge(...array_column($data['projects'], 'stack')));

        foreach ($data['skills'] as &$group) {
            $group['skills'] = array_map(fn ($skill) => [...$skill, 'projects' => $uses[$skill['name']] ?? 0], $group['skills']);
        }

        return $data;
    }

    public static function profile(): ?array
    {
        return self::all()['profile'];
    }

    public static function flush(): void
    {
        foreach (SetLocale::LOCALES as $locale) {
            Cache::forget(self::KEY.':'.$locale);
        }
    }

    private static function loadProfile(): ?array
    {
        $profile = Profile::first();

        return $profile ? [
            ...$profile->localized(...Profile::BANGLA),
            ...$profile->only('email', 'phone', 'github', 'linkedin', 'facebook'),
            'photo' => self::url($profile->photo) ?? '/images/sojib.webp',
            'resume' => self::url($profile->resume) ?? '/files/Md-Sojib-Mia-CV.pdf',
        ] : null;
    }

    private static function url(?string $path): ?string
    {
        // Files that ship with the site start with a slash; uploads live on the public disk.
        return $path && ! str_starts_with($path, '/') ? '/storage/'.$path : $path;
    }
}
