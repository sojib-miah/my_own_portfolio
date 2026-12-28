<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Portfolio;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Laravolt\Avatar\Facade as Avatar;

class HandleInertiaRequests extends Middleware
{
    public const SITE_ROUTES = ['home', 'projects', 'about', 'work', 'blog', 'post'];

    /** The public site and the admin panel are separate bundles with separate root views. */
    public function rootView(Request $request): string
    {
        return $request->routeIs(self::SITE_ROUTES) ? 'site' : 'app';
    }

    public function share(Request $request): array
    {
        $shared = [
            ...parent::share($request),
            'flash' => [
                'status' => fn () => $request->session()->get('status'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
        ];

        if ($request->routeIs(self::SITE_ROUTES)) {
            return [...$shared, 'profile' => fn () => Portfolio::profile(), 'hasPosts' => fn () => (bool) Portfolio::all()['posts']];
        }

        return [
            ...$shared,
            'auth' => fn () => $this->auth($request->user()),
            'csrf' => fn () => csrf_token(),
            'site' => fn () => SiteSetting::cached(),
            'menus' => fn () => $this->menus($request->user()),
        ];
    }

    private function auth(?User $user): array
    {
        return [
            'user' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'image' => $user->image,
                'roles' => $user->roles->pluck('name'),
                'unread' => $user->unreadNotifications()->count(),
            ] : null,
            'avatar' => $user && ! $user->image ? Avatar::create($user->name)->toBase64() : null,
        ];
    }

    private function menus(?User $user): array
    {
        if (! $user) {
            return [];
        }

        $grouped = $user->menus()->where('status', 1)->orderBy('order_by')->get()->groupBy('parent_id');

        $build = function ($parentId = null) use (&$build, $grouped, $user) {
            return ($grouped[$parentId ?? ''] ?? collect())->map(function ($menu) use ($build, $user) {
                $permissions = is_array($menu->permission_class)
                    ? $menu->permission_class
                    : json_decode($menu->permission_class ?? '[]', true);
                $permissions = array_filter(array_map('trim', $permissions ?? []));

                if ($permissions && ! $user->hasAnyPermission($permissions)) {
                    return null;
                }

                return [
                    ...$menu->only('id', 'title', 'route', 'icon', 'top', 'left', 'footer'),
                    'children' => $build($menu->id),
                ];
            })->filter()->values();
        };

        $tree = $build();

        return [
            'top' => $tree->filter(fn ($m) => $m['top'])->values(),
            'left' => $tree->filter(fn ($m) => $m['left'])->values(),
            'footer' => $tree->filter(fn ($m) => $m['footer'])->values(),
        ];
    }
}
