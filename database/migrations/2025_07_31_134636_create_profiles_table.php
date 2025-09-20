<?php

use App\Enums\V1\Profile\Gender;
use App\Enums\V1\Profile\MaritalStatus;
use App\Enums\V1\Profile\ScheduleType;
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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_id')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->string('city')->nullable();

            $table->string('emp_number')->unique();
            $table->string('full_name');
            $table->string('nationalID')->unique();
            $table->date('birthday')->nullable();
            $table->enum('gender', array_map(fn($case) => $case->value, Gender::cases()))->nullable();
            $table->enum('marital_status', array_map(fn($case) => $case->value, MaritalStatus::cases()))->nullable();
            $table->string('religion',55)->nullable();
            $table->json('skills')->nullable();
            $table->json('strength_points')->nullable();
            $table->json('weakness_points')->nullable();
            $table->enum('schedule_type', array_map(fn($case) => $case->value, ScheduleType::cases()))->default('fixed');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};