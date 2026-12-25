<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('restaurant_name')->nullable()->after('name');
            $table->string('gstin')->nullable()->after('email');
            $table->string('certificate_number')->nullable()->after('gstin');
            $table->date('certificate_expiry')->nullable()->after('certificate_number');
            $table->string('safi_certificate_path')->nullable()->after('certificate_expiry');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('safi_certificate_path');
            $table->timestamp('approval_requested_at')->nullable()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('approval_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'restaurant_name',
                'gstin',
                'certificate_number',
                'certificate_expiry',
                'safi_certificate_path',
                'approval_status',
                'approval_requested_at',
                'approved_at',
            ]);
        });
    }
};
