<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('menu.show');

        $query = Menu::query();

        if ($request->search) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        return Inertia::render('Admin/Menu/Index', [
            'menuList' => $query->with('parent', 'children')->latest()->paginate(20)->withQueryString(),
            'allPermissions' => Permission::pluck('name'),
            'allMenus' => Menu::select('id', 'title')->get(),
            'search' => $request->search,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('menu.create');

        $menu = Menu::create($this->validated($request));

        $adminUsers = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'sup_admin']))->get();
        foreach ($adminUsers as $user) {
            $user->menus()->attach($menu->id);
        }

        return redirect()->back()->with('status', __('Menu created and assigned to admin/sup_admin!'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorize('menu.update');

        $menu->update($this->validated($request, $menu));

        return redirect()->back()->with('status', __('Menu updated!'));
    }

    private function validated(Request $request, ?Menu $menu = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'parent_id' => ['nullable', 'integer', 'exists:menus,id', Rule::notIn([$menu?->id])],
            'route' => 'nullable|string|max:200',
            'icon' => 'nullable|string|max:100',
            'permission_class' => 'nullable|array|max:20',
            'permission_class.*' => 'string|exists:permissions,name',
            'status' => 'nullable|boolean',
            'top' => 'nullable|boolean',
            'left' => 'nullable|boolean',
            'footer' => 'nullable|boolean',
            'order_by' => 'required|integer|between:0,9999',
        ]);

        return [
            ...$data,
            'route' => $data['route'] ?? '#',
            'top' => $request->boolean('top'),
            'left' => $request->boolean('left', true),
            'footer' => $request->boolean('footer'),
        ];
    }

    public function destroy(Menu $menu)
    {
        $this->authorize('menu.delete');

        $menu->delete();

        return redirect()->back()->with('status', __('Menu deleted!'));
    }
}
