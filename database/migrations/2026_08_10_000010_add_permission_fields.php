<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedTinyInteger('visibility_level')->default(0)->after('is_active');
            $table->unsignedTinyInteger('post_permission_level')->default(0)->after('visibility_level');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('days_visited')->default(0)->after('trust_level');
            $table->timestamp('trust_level_updated_at')->nullable()->after('days_visited');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['visibility_level', 'post_permission_level']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['days_visited', 'trust_level_updated_at']);
        });
    }
};