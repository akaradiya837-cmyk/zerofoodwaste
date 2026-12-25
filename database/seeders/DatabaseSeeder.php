<?php

namespace Database\Seeders;

use App\Models\SurplusFood;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $restaurant = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'user_type' => 'restaurant',
        ]);
        $restaurant->restaurantProfile()->update([
            'restaurant_name' => 'Test Restaurant',
            'approval_status' => 'approved',
        ]);

        $organization = User::factory()->create([
            'name' => 'Demo Organization',
            'email' => 'organization@example.com',
            'password' => 'password',
            'user_type' => 'organization',
        ]);
        $organization->ngoProfile()->update([
            'organization_name' => 'Demo Food Rescue',
            'organization_approved' => true,
        ]);

        $this->call(AdminUserSeeder::class);

        SurplusFood::create([
            'restaurant_id' => $restaurant->id,
            'food_item' => 'Fresh prepared meals',
            'quantity' => '30 plates',
            'portions' => '30',
            'available_until' => now()->addDay(),
            'pickup_location' => 'Test Restaurant, Main Gate',
            'notes' => 'Please bring reusable containers.',
        ]);
    }
}
