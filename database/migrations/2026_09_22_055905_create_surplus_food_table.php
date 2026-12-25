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
        Schema::create('surplus_food', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained('users')->cascadeOnDelete();
            $table->string('food_item');
            $table->string('quantity');
            $table->string('portions');
            $table->dateTime('available_until');
            $table->string('pickup_location');
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['available', 'claimed', 'collected', 'expired'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surplus_food');
    }
};
