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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_category_id')->constrained('item_categories')->restrictOnDelete(); //restrict karena kateogri yang masih dipakai tidak boleh dihapus
            $table->string('name', 100);
            $table->string('photo')->nullable();
            $table->enum('condition', ['new', 'good', 'fair']);
            $table->unsignedInteger('price_per_day')->default(0); //0 = gratis
            $table->unsignedInteger('deposit')->default(0);
            $table->boolean('is_available')->default(true);
            $table->text('description');
            $table->text('rules')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
