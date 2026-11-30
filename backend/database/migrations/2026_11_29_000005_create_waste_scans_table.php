<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->foreignId('waste_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('waste_name')->nullable();
            $table->string('waste_category')->nullable();
            $table->enum('waste_type', ['wet', 'dry'])->nullable();
            $table->enum('recommendation_type', [
                'fertilizer',
                'animal_feed',
                'recycling',
                'other',
                'not_suitable',
            ])->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->enum('analysis_status', ['pending', 'processing', 'completed', 'failed'])
                ->default('pending')
                ->index();
            $table->enum('analysis_mode', ['simulation', 'production'])->nullable();
            $table->json('analysis_result')->nullable();
            $table->timestamp('scanned_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'analysis_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_scans');
    }
};
