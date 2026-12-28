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
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('skill_name');
            $table->string('category');
            $table->enum('experience_level', ['beginner', 'intermediate', 'advanced']);
            $table->string('skill_to_learn')->nullable();
            $table->text('description')->nullable();
            $table->json('availability')->nullable();
            $table->enum('learning_method', ['online', 'in_person', 'both'])->nullable();
            $table->boolean('is_active')->default(True);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
