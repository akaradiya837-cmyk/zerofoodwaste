<?php

use App\Models\SurplusFood;
use App\Models\User;

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('public impact figures are calculated from database records', function () {
    $restaurant = User::factory()->create([
        'user_type' => 'restaurant',
    ]);
    $restaurant->restaurantProfile()->update(['approval_status' => 'approved']);
    User::factory()->create(['user_type' => 'organization']);

    SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Collected meals',
        'quantity' => '25 portions',
        'portions' => '25',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'collected',
    ]);
    SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Available meals',
        'quantity' => '10 portions',
        'portions' => '10',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'available',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('25')
        ->assertSee('Portions collected')
        ->assertSee('Organizations')
        ->assertSee('1 food listing available')
        ->assertDontSee('1M+')
        ->assertDontSee('15k+');

    $this->get(route('stats'))
        ->assertOk()
        ->assertSee('25')
        ->assertSee('1');
});

test('restaurant dashboard hides surplus upload until admin approval', function () {
    $user = User::factory()->create();
    $user->restaurantProfile()->update([
        'restaurant_name' => 'Harvest Table',
        'approval_status' => 'pending',
    ]);

    $this->actingAs($user)
        ->get('/restaurant-dashboard')
        ->assertOk()
        ->assertSee('Step 1: In progress')
        ->assertSee('Step 2: Pending approval by authority')
        ->assertSee('name="restaurant_name"', false)
        ->assertDontSeeText('Food Photographs')
        ->assertDontSeeText('Submit Surplus');
});

test('restaurant dashboard does not show surplus upload after admin approval', function () {
    $user = User::factory()->create();
    $user->restaurantProfile()->update([
        'restaurant_name' => 'Harvest Table',
        'approval_status' => 'approved',
    ]);

    $this->actingAs($user)
        ->get('/restaurant-dashboard')
        ->assertOk()
        ->assertSee('Approved by authority')
        ->assertSeeText('Approval Status')
        ->assertSeeText('Congratulations!')
        ->assertDontSee('name="restaurant_name"', false)
        ->assertDontSeeText('Submit Verification')
        ->assertDontSeeText('Surplus Food Upload')
        ->assertDontSeeText('Food Photographs')
        ->assertDontSeeText('Submit Surplus');
});

test('approved restaurant can access the food upload portal', function () {
    $user = User::factory()->create();
    $user->restaurantProfile()->update([
        'restaurant_name' => 'Harvest Table',
        'approval_status' => 'approved',
    ]);

    $this->actingAs($user)
        ->get('/restaurant-food-portal')
        ->assertOk()
        ->assertSeeText('Food Details Upload')
        ->assertSeeText('Submit Food Details');
});
