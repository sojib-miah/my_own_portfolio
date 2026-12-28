<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SiteSettingController extends Controller
{
    use AuthorizesRequests;

    public function edit()
    {
        $this->authorize('show.sitesetting');

        return Inertia::render('Admin/SiteSetting/SiteSetting');
    }

    public function update(Request $request)
    {
        $this->authorize('show.sitesetting');

        $request->validate([
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'favaicon' => 'nullable|file|mimes:jpg,jpeg,png,webp,ico|max:1024',
        ]);

        $site = SiteSetting::firstOrNew();

        foreach (['logo', 'favaicon'] as $name) {
            if ($request->hasFile($name)) {
                if ($site->$name) {
                    Storage::disk('public')->delete($site->$name);
                }

                $site->$name = $request->file($name)->store("site/{$name}", 'public');
            }
        }

        $site->save();

        return back()->with('status', __('Site settings updated successfully.'));
    }
}
