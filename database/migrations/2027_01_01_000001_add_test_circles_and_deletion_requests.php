<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('circles', fn (Blueprint $table) => $table->boolean('is_test')->default(false));
        foreach (['users', 'students'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->timestamp('deletion_requested_at')->nullable());
        }
    }

    public function down(): void
    {
        Schema::table('circles', fn (Blueprint $table) => $table->dropColumn('is_test'));
        foreach (['users', 'students'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn('deletion_requested_at'));
        }
    }
};
