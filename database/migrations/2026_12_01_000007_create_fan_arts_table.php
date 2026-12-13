<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fan_arts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('style_category', 30);
            $table->string('image_path', 255);
            $table->text('caption')->nullable();
            $table->string('social_link', 300)->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->string('status', 20)->default('pending');
            $table->string('rejection_reason', 300)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'style_category', 'approved_at'], 'fan_arts_gallery_idx');
            $table->index(['status', 'likes_count'], 'fan_arts_popular_idx');
            $table->index(['user_id', 'status'], 'fan_arts_user_idx');
            $table->index(['status', 'created_at'], 'fan_arts_queue_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fan_arts');
    }
};
