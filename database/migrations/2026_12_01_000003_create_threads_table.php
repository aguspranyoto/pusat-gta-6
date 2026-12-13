<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('threads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('forum_categories')->restrictOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200);
            $table->longText('body');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_sponsored')->default(false);
            $table->unsignedBigInteger('best_answer_reply_id')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedInteger('replies_count')->default(0);
            $table->timestamp('last_activity_at')->useCurrent();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['category_id', 'deleted_at', 'is_pinned', 'last_activity_at'], 'threads_category_feed_idx');
            $table->index(['deleted_at', 'is_pinned', 'last_activity_at'], 'threads_global_feed_idx');
            $table->index(['user_id', 'created_at'], 'threads_user_idx');
            $table->index(['category_id', 'deleted_at', 'best_answer_reply_id', 'created_at'], 'threads_unanswered_idx');

            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->fullText(['title', 'body'], 'threads_search_ft');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('threads');
    }
};
