<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('revives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author')->constrained('users')->cascadeOnDelete();
            
            // Polymorphic relationship fields
            $table->morphs('model'); // This creates model_id and model_type columns with index
            
            $table->enum('revive', ['1', '2', '3', '4', '5']);
            $table->timestamps();
            
            // Note: morphs() already creates an index on model_type and model_id
            
            // Ensure a user can only review a specific model once
            $table->unique(['author', 'model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revives');
    }
};
