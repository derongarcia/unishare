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
        Schema::create('exchange_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exchange_request_id')->unique()->constrained('exchange_requests')->cascadeOnDelete();
            $table->date('session_date');
            $table->time('session_time');
            $table->enum('meeting_method', ['online', 'in_person']);
            $table->string('meeting_details')->nullable();
            $table->boolean('requester_confirmed')->default(false);
            $table->boolean('owner_confirmed')->default(false);
            $table->enum('status', ['scheduled', 'completed'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_sessions');
    }
};
