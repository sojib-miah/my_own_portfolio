<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class CacheController extends Controller
{
    public function clear()
    {
        Artisan::call('optimize:clear');

        return redirect()->back()->with('status', __('Cache cleared successfully!'));
    }
}
