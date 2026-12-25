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
        Schema::create('food_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surplus_food_id')->constrained('surplus_food')->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'collected', 'rejected'])->default('pending');
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();

            $table->unique(['surplus_food_id', 'organization_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_requests');
    }
};
