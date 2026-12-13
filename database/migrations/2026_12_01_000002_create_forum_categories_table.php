<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('description', 300);
            $table->string('icon', 50)->nullable();
            $table->boolean('allow_best_answer')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order', 'forum_categories_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_categories');
    }
};
