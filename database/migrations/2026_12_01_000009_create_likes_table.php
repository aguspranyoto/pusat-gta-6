<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('likeable_type', 40);
            $table->unsignedBigInteger('likeable_id');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['user_id', 'likeable_type', 'likeable_id'], 'likes_unique_user_target');
            $table->index(['likeable_type', 'likeable_id'], 'likes_target_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
