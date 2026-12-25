<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('food_requests')
            ->where('status', 'approved')
            ->whereNull('delivery_status')
            ->update([
                'delivery_status' => 'accepted',
                'delivery_company' => 'Demo Delivery Partner',
                'delivery_person' => 'Alex Morgan',
                'estimated_delivery_at' => now()->addMinutes(30),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
