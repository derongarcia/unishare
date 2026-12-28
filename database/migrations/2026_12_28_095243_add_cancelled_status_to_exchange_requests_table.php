<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exchange_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed', 'cancelled'])
                  ->default('pending')
                  ->change();
        });
    }

    public function down(): void
    {
        DB::table('exchange_requests')->where('status', 'cancelled')->update(['status' => 'rejected']);

        Schema::table('exchange_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])
                  ->default('pending')
                  ->change();
        });
    }
};