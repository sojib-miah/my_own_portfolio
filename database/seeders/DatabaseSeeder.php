<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MenusTableSeeder::class,
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            AdminSeeder::class,
            PortfolioSeeder::class,
        ]);
    }
}
