<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->string('reportable_type', 40);
            $table->unsignedBigInteger('reportable_id');
            $table->string('reason', 50);
            $table->string('notes', 300)->nullable();
            $table->string('status', 20)->default('open');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at'], 'reports_queue_idx');
            $table->index(['reportable_type', 'reportable_id'], 'reports_target_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_reports');
    }
};
