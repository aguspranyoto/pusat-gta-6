<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mods', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 180)->unique();
            $table->string('title', 180);
            $table->string('creator_name', 120);
            $table->string('category', 20);
            $table->string('game_version', 50);
            $table->text('summary');
            $table->longText('install_guide');
            $table->string('youtube_url', 255)->nullable();
            $table->string('external_download_url', 500);
            $table->string('external_host', 40);
            $table->json('screenshots_json');
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->string('status', 20)->default('pending');
            $table->string('rejection_reason', 300)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category', 'approved_at'], 'mods_catalog_idx');
            $table->index(['status', 'downloads_count'], 'mods_popular_idx');
            $table->index(['submitted_by', 'status'], 'mods_submitter_idx');
            $table->index(['status', 'created_at'], 'mods_queue_idx');

            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->fullText(['title', 'summary', 'creator_name'], 'mods_search_ft');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mods');
    }
};
