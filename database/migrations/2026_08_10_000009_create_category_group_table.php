<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->string('permission_type', 20)->default('view');
            $table->timestamps();
            $table->unique(['category_id', 'group_id', 'permission_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_group');
    }
};