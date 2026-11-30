<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_processing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waste_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('processing_method_id')->constrained()->cascadeOnDelete();
            $table->decimal('suitability', 5, 2)->default(0);
            $table->json('instructions')->nullable();
            $table->json('warnings')->nullable();
            $table->timestamps();

            $table->unique(['waste_type_id', 'processing_method_id'], 'uq_waste_type_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_processing_rules');
    }
};
