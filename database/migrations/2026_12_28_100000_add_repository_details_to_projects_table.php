<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('category', 60)->default('Web apps');
            $table->string('language', 40)->nullable();
            $table->json('highlights')->nullable();
            $table->json('models')->nullable();
            $table->unsignedInteger('size_kb')->default(0);
            $table->date('started_on')->nullable();
            $table->date('pushed_on')->nullable();
            $table->boolean('is_featured')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['category', 'language', 'highlights', 'models', 'size_kb', 'started_on', 'pushed_on', 'is_featured']);
        });
    }
};
