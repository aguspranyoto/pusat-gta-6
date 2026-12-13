<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_markers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 30);
            $table->string('title', 160);
            $table->text('description');
            $table->decimal('lat_coord', 10, 6);
            $table->decimal('lng_coord', 10, 6);
            $table->string('image_path', 255)->nullable();
            $table->json('metadata_json')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'category'], 'map_markers_active_cat_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('map_markers');
    }
};
