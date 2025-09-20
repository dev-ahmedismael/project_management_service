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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('key', 45);
            $table->json('description');
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->dateTime('estimated_datetime');
            $table->enum('status', ['pending', 'approved', 'in_progress', 'completed', 'canceled']);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
