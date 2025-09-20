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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            
            // Polymorphic relationship fields
            $table->string('model_type', 45);
            $table->bigInteger('model_id');
            
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('action');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->json('description');
            $table->timestamps();
            
            // Add index for polymorphic relationship
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
