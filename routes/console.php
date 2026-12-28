<?php

use App\Support\GitHubSync;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('portfolio:github', function () {
    ['added' => $added, 'updated' => $updated] = GitHubSync::run();
    $this->info("{$added} new drafts, {$updated} projects updated.");
})->purpose('Pull repositories from GitHub into the portfolio');

Schedule::command('portfolio:github')->daily();
