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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author')->constrained('users')->cascadeOnDelete();
            
            // Polymorphic relationship fields
            $table->morphs('model'); // This creates model_id and model_type columns with index
            
            $table->text('comment');
            $table->timestamps();
            
            // Note: morphs() already creates an index on model_type and model_id
            // No need to add another index
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
