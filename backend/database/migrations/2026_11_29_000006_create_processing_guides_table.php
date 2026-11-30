<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processing_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processing_method_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->json('steps')->nullable();
            $table->string('estimated_duration')->nullable();
            $table->json('safety_notes')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();

            $table->index(['processing_method_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processing_guides');
    }
};
