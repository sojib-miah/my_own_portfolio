<?php

namespace App\Support;

use App\Models\Profile;
use App\Models\Project;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Pulls public repositories from the GitHub account on the profile. Known projects
 * get fresh dates and size; new repositories arrive as drafts, to be written up first.
 */
class GitHubSync
{
    /** @return array{added: int, updated: int} */
    public static function run(): array
    {
        $user = Str::afterLast(rtrim((string) Profile::value('github'), '/'), '/');

        if (! $user) {
            throw new RuntimeException('Add your GitHub link to the profile first.');
        }

        $known = Project::whereNotNull('repo_url')->get()->keyBy(fn (Project $p) => Str::lower(rtrim($p->repo_url, '/')));
        $added = $updated = 0;

        foreach (self::repositories($user) as $repo) {
            // Forks are not the owner's work, and a repository without a language holds only notes.
            if ($repo['fork'] || ! $repo['language']) {
                continue;
            }

            $facts = [
                'size_kb' => $repo['size'],
                'started_on' => substr($repo['created_at'], 0, 10),
                'pushed_on' => substr($repo['pushed_at'], 0, 10),
            ];

            if ($project = $known->get(Str::lower($repo['html_url']))) {
                $project->fill($facts);

                if ($project->isDirty()) {
                    $project->save();
                    $updated++;
                }

                continue;
            }

            $title = Str::headline($repo['name']);
            Project::create([
                ...$facts,
                'title' => $title,
                'slug' => Project::uniqueSlug($title),
                'summary' => $repo['description'] ?: 'New on GitHub. Write a summary before you publish it.',
                'language' => $repo['language'],
                'live_url' => $repo['homepage'] ?: null,
                'repo_url' => $repo['html_url'],
                'is_published' => false,
            ]);
            $added++;
        }

        return ['added' => $added, 'updated' => $updated];
    }

    private static function repositories(string $user): array
    {
        $all = [];

        for ($page = 1; $page <= 10; $page++) {
            $batch = Http::withUserAgent('portfolio-site')->acceptJson()->timeout(15)
                ->get('https://api.github.com/users/'.rawurlencode($user).'/repos', ['per_page' => 100, 'page' => $page])
                ->throw()->json();
            $all = [...$all, ...$batch];

            if (count($batch) < 100) {
                break;
            }
        }

        return $all;
    }
}
