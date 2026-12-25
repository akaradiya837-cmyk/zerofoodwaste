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
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('restaurant_name')->nullable();
            $table->string('gstin')->nullable();
            $table->string('certificate_number')->nullable();
            $table->date('certificate_expiry')->nullable();
            $table->string('safi_certificate_path')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('approval_rejection_reason')->nullable();
            $table->timestamp('approval_requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ngos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('organization_name')->nullable();
            $table->enum('organization_type', ['ngo', 'food_bank', 'charity', 'shelter', 'community_center'])->nullable();
            $table->string('registration_number')->nullable()->unique();
            $table->text('organization_description')->nullable();
            $table->string('organization_address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone_number')->nullable();
            $table->boolean('organization_approved')->default(false);
            $table->timestamp('organization_approved_at')->nullable();
            $table->timestamps();
        });

        DB::table('users')
            ->where('user_type', 'restaurant')
            ->orderBy('id')
            ->chunk(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('restaurants')->insert([
                        'user_id' => $user->id,
                        'restaurant_name' => $user->restaurant_name,
                        'gstin' => $user->gstin,
                        'certificate_number' => $user->certificate_number,
                        'certificate_expiry' => $user->certificate_expiry,
                        'safi_certificate_path' => $user->safi_certificate_path,
                        'approval_status' => $user->approval_status ?? 'pending',
                        'approval_rejection_reason' => $user->approval_rejection_reason,
                        'approval_requested_at' => $user->approval_requested_at,
                        'approved_at' => $user->approved_at,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ]);
                }
            });

        DB::table('users')
            ->where('user_type', 'organization')
            ->orderBy('id')
            ->chunk(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('ngos')->insert([
                        'user_id' => $user->id,
                        'organization_name' => $user->organization_name,
                        'organization_type' => $user->organization_type,
                        'registration_number' => $user->registration_number,
                        'organization_description' => $user->organization_description,
                        'organization_address' => $user->organization_address,
                        'city' => $user->city,
                        'state' => $user->state,
                        'pincode' => $user->pincode,
                        'contact_person' => $user->contact_person,
                        'phone_number' => $user->phone_number,
                        'organization_approved' => $user->organization_approved ?? false,
                        'organization_approved_at' => $user->organization_approved_at,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ]);
                }
            });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['registration_number']);
            $table->dropColumn([
                'restaurant_name',
                'gstin',
                'certificate_number',
                'certificate_expiry',
                'safi_certificate_path',
                'approval_status',
                'approval_rejection_reason',
                'approval_requested_at',
                'approved_at',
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('restaurant_name')->nullable();
            $table->string('gstin')->nullable();
            $table->string('certificate_number')->nullable();
            $table->date('certificate_expiry')->nullable();
            $table->string('safi_certificate_path')->nullable();
            $table->string('approval_status')->default('pending');
            $table->text('approval_rejection_reason')->nullable();
            $table->timestamp('approval_requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('organization_name')->nullable();
            $table->string('organization_type')->nullable();
            $table->string('registration_number')->nullable()->unique();
            $table->text('organization_description')->nullable();
            $table->string('organization_address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone_number')->nullable();
            $table->boolean('organization_approved')->default(false);
            $table->timestamp('organization_approved_at')->nullable();
        });

        DB::table('restaurants')->orderBy('id')->each(function ($restaurant): void {
            DB::table('users')->where('id', $restaurant->user_id)->update([
                'restaurant_name' => $restaurant->restaurant_name,
                'gstin' => $restaurant->gstin,
                'certificate_number' => $restaurant->certificate_number,
                'certificate_expiry' => $restaurant->certificate_expiry,
                'safi_certificate_path' => $restaurant->safi_certificate_path,
                'approval_status' => $restaurant->approval_status,
                'approval_rejection_reason' => $restaurant->approval_rejection_reason,
                'approval_requested_at' => $restaurant->approval_requested_at,
                'approved_at' => $restaurant->approved_at,
            ]);
        });

        DB::table('ngos')->orderBy('id')->each(function ($ngo): void {
            DB::table('users')->where('id', $ngo->user_id)->update([
                'organization_name' => $ngo->organization_name,
                'organization_type' => $ngo->organization_type,
                'registration_number' => $ngo->registration_number,
                'organization_description' => $ngo->organization_description,
                'organization_address' => $ngo->organization_address,
                'city' => $ngo->city,
                'state' => $ngo->state,
                'pincode' => $ngo->pincode,
                'contact_person' => $ngo->contact_person,
                'phone_number' => $ngo->phone_number,
                'organization_approved' => $ngo->organization_approved,
                'organization_approved_at' => $ngo->organization_approved_at,
            ]);
        });

        Schema::dropIfExists('restaurants');
        Schema::dropIfExists('ngos');
    }
};
