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
        Schema::table('food_requests', function (Blueprint $table) {
            $table->string('delivery_status')->nullable()->after('status');
            $table->string('delivery_company')->nullable()->after('delivery_status');
            $table->string('delivery_person')->nullable()->after('delivery_company');
            $table->timestamp('estimated_delivery_at')->nullable()->after('delivery_person');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('food_requests', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_status',
                'delivery_company',
                'delivery_person',
                'estimated_delivery_at',
            ]);
        });
    }
};
