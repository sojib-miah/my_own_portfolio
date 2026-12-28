<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Support\GitHubSync;
use App\Support\WebImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Throwable;

/**
 * Manages everything on the public site. Each resource is described once in
 * resources(); the same description drives validation and the Vue form.
 */
class PortfolioController extends Controller
{
    private const PROFILE_RULES = [
        'name' => 'required|string|max:100',
        'job_title' => 'required|string|max:100',
        'headline' => 'required|string|max:150',
        'intro' => 'required|string|max:500',
        'about' => 'nullable|string|max:3000',
        'location' => 'nullable|string|max:150',
        'email' => 'required|email|max:150',
        'phone' => 'nullable|string|max:30',
        'github' => 'nullable|url:http,https|max:255',
        'linkedin' => 'nullable|url:http,https|max:255',
        'facebook' => 'nullable|url:http,https|max:255',
    ];

    public function index(Request $request, string $resource)
    {
        $config = $this->resource($resource);
        $search = $request->string('search')->trim()->toString();

        $items = $config['model']::query()
            ->when($search !== '', fn ($query) => $query->whereLike($resource === 'skills' ? 'name' : 'title', "%{$search}%"))
            ->orderBy(...$config['order'])->orderBy('id')
            ->paginate(10)->withQueryString()
            ->through(fn ($item) => [...$item->toArray(), ...Arr::prependKeysWith($item->bn ?? [], 'bn_')]);

        // Deleting the last item of the last page leaves that page empty.
        if ($items->isEmpty() && $items->currentPage() > 1) {
            return redirect($items->url($items->lastPage()));
        }

        return Inertia::render('Admin/Portfolio/Resource', [
            'resource' => $resource,
            'title' => $config['title'],
            'fields' => array_map(fn ($field) => array_diff_key($field, ['rules' => 0]), $config['fields']),
            'items' => $items,
            'search' => $search,
        ]);
    }

    public function save(Request $request, string $resource, ?int $id = null)
    {
        $config = $this->resource($resource);
        $model = $config['model'];
        $item = $id ? $model::findOrFail($id) : new $model;

        $fields = collect($config['fields']);
        $lists = $fields->where('type', 'list')->mapWithKeys(fn ($field) => [$field['name'].'.*' => 'nullable|string|max:500']);
        $data = $request->validate($fields->pluck('rules', 'name')->merge($lists)->all());

        foreach ($fields as $field) {
            $name = $field['name'];
            $data[$name] = match ($field['type']) {
                'list' => array_values(array_filter(array_map('trim', $data[$name] ?? []))),
                'checkbox' => $request->boolean($name),
                'number' => $data[$name] ?? 0,
                'select' => $data[$name],
                default => $data[$name] ?? null,
            };

            if ($field['type'] === 'image') {
                unset($data[$name]);

                if ($request->hasFile($name)) {
                    $this->deleteFile($item->$name);
                    $data[$name] = WebImage::store($request->file($name), 'portfolio');
                }
            }
        }

        $data = $this->withBangla($data, $fields->where('bn', true)->pluck('name')->all());

        if ($config['slug'] ?? false) {
            // Published links keep working: the address is set once, from the first title.
            $data['slug'] = $item->slug ?? $model::uniqueSlug($data['title']);
        }

        if ($resource === 'posts' && $data['is_published'] && ! $data['published_on']) {
            $data['published_on'] = today();
        }

        $item->fill($data)->save();

        return back()->with('status', __('Saved.'));
    }

    public function destroy(string $resource, int $id)
    {
        $item = $this->resource($resource)['model']::findOrFail($id);
        $this->deleteFile($item->image);
        $item->delete();

        return back()->with('status', __('Deleted.'));
    }

    public function github()
    {
        try {
            ['added' => $added, 'updated' => $updated] = GitHubSync::run();
        } catch (Throwable $e) {
            report($e);

            return back()->with('status', __('GitHub could not be read. Check the GitHub link on your profile and try again.'));
        }

        return back()->with('status', __('GitHub read: :added new drafts, :updated updated.', ['added' => $added, 'updated' => $updated]));
    }

    public function profile()
    {
        return Inertia::render('Admin/Portfolio/Profile', ['profile' => Profile::first()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'photo' => 'nullable|image|max:5120',
            'resume' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $profile = Profile::firstOrNew();

        $rules = self::PROFILE_RULES;
        $bangla = [];

        foreach (Profile::BANGLA as $name) {
            $bangla[] = "bn_{$name}";
            $rules["bn_{$name}"] = $this->optional($rules[$name]);
        }

        $profile->fill($this->withBangla($request->validate($rules), $bangla));

        if ($request->hasFile('photo')) {
            $this->deleteFile($profile->photo);
            $profile->photo = WebImage::store($request->file('photo'), 'portfolio', 800);
        }

        if ($request->hasFile('resume')) {
            $this->deleteFile($profile->resume);
            $profile->resume = $request->file('resume')->store('portfolio', 'public');
        }

        $profile->save();

        return back()->with('status', __('Saved.'));
    }

    private function deleteFile(?string $path): void
    {
        // Paths with a leading slash ship with the site and are not uploads.
        if ($path && ! str_starts_with($path, '/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function resource(string $name): array
    {
        $config = $this->resources()[$name] ?? abort(404);

        foreach ($config['fields'] as $field) {
            if (in_array($field['name'], $config['model']::BANGLA)) {
                $config['fields'][] = [...$field, 'name' => "bn_{$field['name']}", 'bn' => true, 'rules' => $this->optional($field['rules'])];
            }
        }

        return $config;
    }

    private function optional(string $rules): string
    {
        return 'nullable|'.preg_replace('/(nullable|required(_if_accepted:\w+)?)\|/', '', $rules);
    }

    /** Moves the bn_* inputs into the one "bn" column. Empty ones are left out, so the site shows the English text. */
    private function withBangla(array $data, array $names): array
    {
        $bangla = array_filter(Arr::only($data, $names));
        $data = Arr::except($data, $names);
        $data['bn'] = collect($bangla)->mapWithKeys(fn ($value, $name) => [substr($name, 3) => $value])->all() ?: null;

        return $data;
    }

    private function resources(): array
    {
        $published = ['name' => 'is_published', 'label' => 'Show on site', 'type' => 'checkbox', 'rules' => 'boolean'];
        $sort = ['name' => 'sort', 'label' => 'Position (lowest first)', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'];
        $title = ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'];

        return [
            'projects' => [
                'title' => 'Projects', 'model' => Project::class, 'order' => ['sort', 'asc'], 'slug' => true,
                'fields' => [
                    $title,
                    ['name' => 'role', 'label' => 'Your role', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
                    ['name' => 'summary', 'label' => 'Summary (one or two sentences)', 'type' => 'textarea', 'rules' => 'required|string|max:1500'],
                    ['name' => 'stack', 'label' => 'Built with (one per line)', 'type' => 'list', 'rules' => 'nullable|array'],
                    ['name' => 'live_url', 'label' => 'Live link', 'type' => 'text', 'rules' => 'nullable|url:http,https|max:255'],
                    ['name' => 'repo_url', 'label' => 'Source code link', 'type' => 'text', 'rules' => 'nullable|url:http,https|max:255'],
                    ['name' => 'image', 'label' => 'Screenshot', 'type' => 'image', 'rules' => 'nullable|image|max:5120'],
                    ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => Project::CATEGORIES, 'rules' => ['required', Rule::in(Project::CATEGORIES)]],
                    ['name' => 'language', 'label' => 'Main language, e.g. PHP (sets the colour)', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                    ['name' => 'highlights', 'label' => 'What it does (one per line)', 'type' => 'list', 'rules' => 'nullable|array'],
                    ['name' => 'models', 'label' => 'Data models (one per line, drawn as a map)', 'type' => 'list', 'rules' => 'nullable|array'],
                    ['name' => 'started_on', 'label' => 'Started', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'is_featured', 'label' => 'Feature on the home page', 'type' => 'checkbox', 'rules' => 'boolean'],
                    ['name' => 'body', 'label' => 'Longer write-up (optional)', 'type' => 'richtext', 'rules' => 'nullable|string'],
                    $sort, $published,
                ],
            ],
            'experiences' => [
                'title' => 'Experience and education', 'model' => Experience::class, 'order' => ['sort', 'asc'],
                'fields' => [
                    ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => ['work', 'education'], 'rules' => 'required|in:work,education'],
                    $title,
                    ['name' => 'organisation', 'label' => 'Company or school', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
                    ['name' => 'period', 'label' => 'Dates, e.g. Jan 2024 – Present', 'type' => 'text', 'rules' => 'required|string|max:60'],
                    ['name' => 'points', 'label' => 'Details (one per line)', 'type' => 'list', 'rules' => 'nullable|array'],
                    $sort, $published,
                ],
            ],
            'skills' => [
                'title' => 'Skills', 'model' => Skill::class, 'order' => ['sort', 'asc'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Skill', 'type' => 'text', 'rules' => 'required|string|max:80'],
                    ['name' => 'category', 'label' => 'Group, e.g. Front end', 'type' => 'text', 'rules' => 'required|string|max:80'],
                    $sort, $published,
                ],
            ],
            'posts' => [
                'title' => 'Blog posts', 'model' => Post::class, 'order' => ['published_on', 'desc'], 'slug' => true,
                'fields' => [
                    $title,
                    ['name' => 'excerpt', 'label' => 'Short description', 'type' => 'textarea', 'rules' => 'required|string|max:500'],
                    ['name' => 'body', 'label' => 'Article', 'type' => 'richtext', 'rules' => 'nullable|required_if_accepted:is_published|string'],
                    ['name' => 'published_on', 'label' => 'Date', 'type' => 'date', 'rules' => 'nullable|date'],
                    $published,
                ],
            ],
        ];
    }
}
