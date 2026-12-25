<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surplus_food_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surplus_food_id')->constrained('surplus_food')->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        DB::table('surplus_food')
            ->whereNotNull('photo_path')
            ->orderBy('id')
            ->each(function (object $surplusFood): void {
                DB::table('surplus_food_photos')->insert([
                    'surplus_food_id' => $surplusFood->id,
                    'path' => $surplusFood->photo_path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surplus_food_photos');
    }
};
