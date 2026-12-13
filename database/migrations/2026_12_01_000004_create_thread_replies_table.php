<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thread_replies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('thread_id')->constrained('threads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('thread_replies')->nullOnDelete();
            $table->text('body');
            $table->boolean('is_best_answer')->default(false);
            $table->unsignedInteger('likes_count')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['thread_id', 'deleted_at', 'is_best_answer', 'created_at'], 'replies_thread_order_idx');
            $table->index(['thread_id', 'parent_id', 'deleted_at'], 'replies_parent_idx');
            $table->index(['user_id', 'created_at'], 'replies_user_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thread_replies');
    }
};
