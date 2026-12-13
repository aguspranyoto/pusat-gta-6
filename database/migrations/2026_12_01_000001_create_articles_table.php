<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('slug', 180)->unique();
            $table->string('title', 200);
            $table->string('category', 20);
            $table->text('excerpt');
            $table->longText('content_html');
            $table->string('thumbnail_path', 255)->nullable();
            $table->json('meta_json')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category', 'published_at'], 'articles_listing_idx');
            $table->index(['status', 'is_featured', 'published_at'], 'articles_featured_idx');
            $table->index(['author_id', 'status'], 'articles_author_idx');

            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->fullText(['title', 'excerpt'], 'articles_search_ft');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
