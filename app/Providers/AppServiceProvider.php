<?php

namespace App\Providers;

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Admin texts live apart from the site's, so visitors do not download them.
        Lang::addJsonPath(lang_path('admin'));
    }
}
