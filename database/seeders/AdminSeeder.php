<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/** Creates the first admin account from ADMIN_* in .env. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::findByName('admin')->syncPermissions(Permission::all());
        Role::findByName('sales')->syncPermissions(['dashboard.show', 'setting.show']);

        $config = config('portfolio.admin');
        $password = $config['password'] ?: Str::password(16, symbols: false);

        $admin = User::firstOrCreate(
            ['email' => $config['email']],
            ['name' => $config['name'], 'password' => $password],
        );
        $admin->syncRoles('admin');
        $admin->menus()->sync(Menu::pluck('id'));

        if ($admin->wasRecentlyCreated && ! $config['password']) {
            $this->command?->warn("Admin account: {$config['email']} / {$password}");
        }
    }
}
