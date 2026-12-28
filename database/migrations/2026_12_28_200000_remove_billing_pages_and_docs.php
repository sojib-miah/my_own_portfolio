<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/** Billing, the page builder and docs are gone; site settings keep only the logo and favicon. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['transactions', 'billing_items', 'billings', 'pages'] as $table) {
            Schema::dropIfExists($table);
        }

        $extra = array_diff(Schema::getColumnListing('site_settings'), ['id', 'logo', 'favaicon', 'created_at', 'updated_at']);

        if ($extra) {
            Schema::table('site_settings', fn (Blueprint $table) => $table->dropColumn(array_values($extra)));
        }

        DB::table('menus')->whereIn('route', ['admin/docs', 'admin/grapesjs', 'admin/billing'])->delete();
        DB::table('permissions')->whereIn('name', [
            'docs.show', 'grapjs.show', 'grapjs.edit', 'grapjs.create', 'grapjs.delete',
            'billing.show', 'billing.create', 'billing.edit', 'billing.delete',
        ])->delete();

        Cache::forget('site_settings');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /** The removed data cannot be brought back. */
    public function down(): void {}
};
