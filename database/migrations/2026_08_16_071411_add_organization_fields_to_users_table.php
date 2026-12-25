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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['restaurant', 'organization', 'admin'])->default('restaurant')->after('email');
            $table->string('organization_name')->nullable()->after('user_type');
            $table->enum('organization_type', ['ngo', 'food_bank', 'charity', 'shelter', 'community_center'])->nullable()->after('organization_name');
            $table->string('registration_number')->nullable()->unique()->after('organization_type');
            $table->text('organization_description')->nullable()->after('registration_number');
            $table->string('organization_address')->nullable()->after('organization_description');
            $table->string('city')->nullable()->after('organization_address');
            $table->string('state')->nullable()->after('city');
            $table->string('pincode')->nullable()->after('state');
            $table->string('contact_person')->nullable()->after('pincode');
            $table->string('phone_number')->nullable()->after('contact_person');
            $table->boolean('organization_approved')->default(false)->after('phone_number');
            $table->timestamp('organization_approved_at')->nullable()->after('organization_approved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_type',
                'organization_name',
                'organization_type',
                'registration_number',
                'organization_description',
                'organization_address',
                'city',
                'state',
                'pincode',
                'contact_person',
                'phone_number',
                'organization_approved',
                'organization_approved_at',
            ]);
        });
    }
};
