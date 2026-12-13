<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsored_slots', function (Blueprint $table): void {
            $table->id();
            $table->string('placement', 40);
            $table->string('slot_type', 20);
            $table->string('title', 140);
            $table->string('description', 240)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->string('target_url', 500);
            $table->string('badge_label', 40)->default('Sponsor');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'placement', 'starts_at', 'ends_at'], 'sponsored_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsored_slots');
    }
};
