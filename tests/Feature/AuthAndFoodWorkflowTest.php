<?php

use App\Models\FoodRequest;
use App\Models\SurplusFood;
use App\Models\User;
use App\Notifications\BrandedPasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Notifications\RegistrationOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('registration otp email renders branded html and plain text versions', function () {
    $user = User::factory()->create();
    $message = (new RegistrationOtp('306519'))->toMail($user);

    $html = view($message->view['html'], $message->viewData)->render();
    $text = view($message->view['text'], $message->viewData)->render();

    expect($html)->toContain('ZeroFoodWaste')
        ->toContain('306519')
        ->toContain('Email verification')
        ->not->toContain('Laravel Logo')
        ->and($text)->toContain('306519')
        ->toContain('10 minutes');
});

test('a user must verify their registration email before being sent to login', function () {
    Notification::fake();

    $this->get(route('register'))
        ->assertOk()
        ->assertDontSee('Restaurant Name')
        ->assertDontSee('GSTIN Number');

    $response = $this->post('/register', [
        'name' => 'Rescue Kitchen',
        'email' => 'kitchen@example.com',
        'password' => 'Str0ng!Pass',
        'password_confirmation' => 'Str0ng!Pass',
        'user_type' => 'restaurant',
    ]);

    $response->assertRedirect(route('register.verify', ['email' => 'kitchen@example.com']));
    $this->assertGuest();
    $this->assertDatabaseHas('users', [
        'email' => 'kitchen@example.com',
        'user_type' => 'restaurant',
        'email_verified_at' => null,
    ]);
    $user = User::where('email', 'kitchen@example.com')->firstOrFail();
    $this->assertDatabaseHas('restaurants', [
        'user_id' => $user->id,
        'restaurant_name' => null,
        'gstin' => null,
    ]);

    $otp = null;
    Notification::assertSentTo($user, RegistrationOtp::class, function (RegistrationOtp $notification) use (&$otp): bool {
        $otp = $notification->otp;

        return true;
    });

    $this->get(route('register.verify', ['email' => $user->email]))
        ->assertOk()
        ->assertSee('Verify your email');

    $this->post(route('register.verify.submit'), [
        'email' => $user->email,
        'otp' => $otp,
    ])->assertRedirect(route('login'))
        ->assertSessionHas('status', 'OTP successfully validated. You can now log in.');

    $this->get(route('login'))->assertSee('OTP successfully validated. You can now log in.');
    $this->assertGuest();
    expect($user->fresh()->email_verified_at)->not->toBeNull()
        ->and($user->fresh()->registration_otp_hash)->toBeNull();

    expect(Schema::hasColumn('users', 'restaurant_name'))->toBeFalse()
        ->and(Schema::hasColumn('users', 'organization_name'))->toBeFalse();
});

test('NGO registration creates its separate profile record', function () {
    Notification::fake();

    $this->post('/register', [
        'name' => 'Community Food Aid',
        'email' => 'community@example.com',
        'password' => 'Str0ng!Pass',
        'password_confirmation' => 'Str0ng!Pass',
        'user_type' => 'organization',
    ])->assertRedirect(route('register.verify', ['email' => 'community@example.com']));

    $userId = User::where('email', 'community@example.com')->value('id');

    $this->assertDatabaseHas('ngos', [
        'user_id' => $userId,
        'organization_name' => null,
    ]);
});

test('an incorrect or expired registration code cannot verify an account', function () {
    Notification::fake();

    $this->post(route('register.submit'), [
        'name' => 'Rescue Kitchen',
        'email' => 'kitchen@example.com',
        'password' => 'Str0ng!Pass',
        'password_confirmation' => 'Str0ng!Pass',
        'user_type' => 'restaurant',
    ]);

    $user = User::where('email', 'kitchen@example.com')->firstOrFail();

    $this->from(route('register.verify', ['email' => $user->email]))
        ->post(route('register.verify.submit'), [
            'email' => $user->email,
            'otp' => '000000',
        ])
        ->assertRedirect(route('register.verify', ['email' => $user->email]))
        ->assertSessionHasErrors('otp');

    $user->forceFill(['registration_otp_expires_at' => now()->subMinute()])->save();

    $this->from(route('register.verify', ['email' => $user->email]))
        ->post(route('register.verify.submit'), [
            'email' => $user->email,
            'otp' => '123456',
        ])
        ->assertRedirect(route('register.verify', ['email' => $user->email]))
        ->assertSessionHasErrors('otp');

    expect($user->fresh()->email_verified_at)->toBeNull();
});

test('pending registrations cannot log in and can request a new verification code', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create([
        'email' => 'pending@example.com',
        'password' => 'password',
        'registration_otp_hash' => Hash::make('123456'),
        'registration_otp_expires_at' => now()->addMinutes(10),
    ]);

    $this->from(route('login'))
        ->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('register.verify.resend'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertSentTo($user, RegistrationOtp::class);
});

test('a restaurant enters its restaurant name and GSTIN during verification after registration', function () {
    Storage::fake('public');
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);

    $this->actingAs($restaurant)
        ->post(route('restaurant.verify'), [
            'restaurant_name' => 'Green Table',
            'gstin' => '12ABCDE3456F7Z8',
            'certificate_number' => 'SFC-2026-001',
            'certificate_expiry' => now()->addYear()->toDateString(),
            'safi_certificate' => UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $restaurant->refresh();

    expect($restaurant->fresh()->restaurantProfile->restaurant_name)->toBe('Green Table')
        ->and($restaurant->fresh()->restaurantProfile->gstin)->toBe('12ABCDE3456F7Z8');
    $this->assertDatabaseHas('restaurants', [
        'user_id' => $restaurant->id,
        'restaurant_name' => 'Green Table',
        'gstin' => '12ABCDE3456F7Z8',
    ]);
});

test('registration rejects passwords that do not meet the strength requirements', function () {
    $this->from(route('register'))
        ->post('/register', [
            'name' => 'Rescue Kitchen',
            'email' => 'kitchen@example.com',
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
            'user_type' => 'restaurant',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors('password');

    $this->assertDatabaseMissing('users', ['email' => 'kitchen@example.com']);
});

test('a user can log in and log out', function () {
    $user = User::factory()->create([
        'email' => 'member@example.com',
        'password' => 'password',
        'user_type' => 'organization',
    ]);

    $this->post(route('login.submit'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('organization.dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
});

test('a restaurant can permanently delete its account and related data with its password', function () {
    Storage::fake('public');

    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $organization = User::factory()->create(['user_type' => 'organization']);
    $certificatePath = 'certificates/restaurant.pdf';
    $foodPhotoPath = 'surplus-food/meal.jpg';
    Storage::disk('public')->put($certificatePath, 'certificate');
    Storage::disk('public')->put($foodPhotoPath, 'photo');
    $restaurant->restaurantProfile()->update(['safi_certificate_path' => $certificatePath]);

    $surplusFood = $restaurant->surplusFoods()->create([
        'food_item' => 'Meals',
        'quantity' => '10 plates',
        'portions' => '10',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'photo_path' => $foodPhotoPath,
    ]);
    $surplusFood->photos()->create(['path' => $foodPhotoPath]);
    $request = $organization->foodRequests()->create([
        'surplus_food_id' => $surplusFood->id,
        'status' => 'pending',
    ]);

    $this->actingAs($restaurant)
        ->from(route('restaurant.profile'))
        ->delete(route('account.destroy'), ['password' => 'wrong-password'])
        ->assertRedirect(route('restaurant.profile'))
        ->assertSessionHasErrors('password');

    $this->assertDatabaseHas('users', ['id' => $restaurant->id]);

    $this->actingAs($restaurant)
        ->delete(route('account.destroy'), ['password' => 'password'])
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $restaurant->id]);
    $this->assertDatabaseMissing('restaurants', ['user_id' => $restaurant->id]);
    $this->assertDatabaseMissing('surplus_food', ['restaurant_id' => $restaurant->id]);
    $this->assertDatabaseMissing('food_requests', ['id' => $request->id]);
    Storage::disk('public')->assertMissing($certificatePath);
    Storage::disk('public')->assertMissing($foodPhotoPath);
});

test('an organization can permanently delete its account and food requests', function () {
    $organization = User::factory()->create(['user_type' => 'organization']);
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $surplusFood = $restaurant->surplusFoods()->create([
        'food_item' => 'Meals',
        'quantity' => '10 plates',
        'portions' => '10',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
    ]);
    $request = $organization->foodRequests()->create([
        'surplus_food_id' => $surplusFood->id,
        'status' => 'pending',
    ]);

    $this->actingAs($organization)
        ->delete(route('account.destroy'), ['password' => 'password'])
        ->assertRedirect(route('home'));

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $organization->id]);
    $this->assertDatabaseMissing('ngos', ['user_id' => $organization->id]);
    $this->assertDatabaseMissing('food_requests', ['id' => $request->id]);
    $this->assertDatabaseHas('surplus_food', ['id' => $surplusFood->id]);
});

test('admins cannot use self-service account deletion', function () {
    $admin = User::factory()->create(['user_type' => 'admin']);

    $this->actingAs($admin)
        ->delete(route('account.destroy'), ['password' => 'password'])
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('the admin can sign in using the admin ID and configured password', function () {
    $admin = User::factory()->create([
        'name' => 'Demo Admin',
        'email' => 'admin@example.com',
        'password' => '12345678',
        'user_type' => 'admin',
    ]);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Email Address or Admin ID');

    $this->post(route('login.submit'), [
        'email' => 'Admin',
        'password' => '12345678',
    ])->assertRedirect(route('admin.restaurants'));

    $this->assertAuthenticatedAs($admin);
});

test('a user can request a password reset and use its token', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'member@example.com']);
    $token = null;

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('status', 'Password reset link sent successfully to your registered email address.');

    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Password reset link sent successfully to your registered email address.')
        ->assertDontSee('name="email"', false);

    Notification::assertSentTo($user, BrandedPasswordReset::class, function (ResetPassword $notification) use (&$token, $user): bool {
        $token = $notification->token;
        $mail = $notification->toMail($user);
        $html = view($mail->view['html'], $mail->viewData)->render();
        $text = view($mail->view['text'], $mail->viewData)->render();

        return $mail->actionUrl === route('password.reset', [
            'token' => $notification->token,
            'email' => $user->email,
        ])
            && str_contains($html, 'Reset Password')
            && str_contains(html_entity_decode($html), $mail->actionUrl)
            && str_contains($text, $mail->actionUrl);
    });

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee('Reset Password');

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertRedirect(route('login'));

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});

test('password reset reports when the email is not registered', function () {
    Notification::fake();

    $this->from(route('password.request'))
        ->followingRedirects()
        ->post(route('password.email'), ['email' => 'missing@example.com'])
        ->assertOk()
        ->assertSee('Sorry, we could not find an account with that email address.')
        ->assertSee('name="email"', false);

    Notification::assertNothingSent();
});

test('a signed-in user can change their password with matching strong password fields', function () {
    Notification::fake();
    $user = User::factory()->create(['password' => 'old-password']);

    $this->actingAs($user)
        ->get(route('password.change'))
        ->assertOk()
        ->assertSee('New Password')
        ->assertSee('Confirm New Password')
        ->assertDontSee('Email Address');

    $this->actingAs($user)
        ->post(route('password.change.update'), [
            'password' => 'NewStr0ng!Pass',
            'password_confirmation' => 'NewStr0ng!Pass',
        ])
        ->assertRedirect()
        ->assertSessionHas('status', 'Your password has been updated.');

    expect(Hash::check('NewStr0ng!Pass', $user->fresh()->password))->toBeTrue();
    Notification::assertNothingSent();
});

test('password change requires authentication and matching strong passwords', function () {
    $user = User::factory()->create();

    $this->get(route('password.change'))
        ->assertRedirect(route('login'));

    $this->actingAs($user)
        ->from(route('password.change'))
        ->post(route('password.change.update'), [
            'password' => 'NewStr0ng!Pass',
            'password_confirmation' => 'Different!Pass1',
        ])
        ->assertRedirect(route('password.change'))
        ->assertSessionHasErrors('password');

    $this->actingAs($user)
        ->from(route('password.change'))
        ->post(route('password.change.update'), [
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ])
        ->assertRedirect(route('password.change'))
        ->assertSessionHasErrors('password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('a signed-in restaurant can open their profile and reset their password', function () {
    Notification::fake();
    $user = User::factory()->create([
        'email' => 'restaurant@example.com',
        'user_type' => 'restaurant',
    ]);
    $token = null;

    $this->actingAs($user)
        ->get(route('restaurant.profile'))
        ->assertOk()
        ->assertSee('Restaurant Profile')
        ->assertSee(route('password.change'))
        ->assertSee(route('account.destroy'));

    $this->actingAs($user)
        ->get(route('password.request'))
        ->assertOk()
        ->assertSee('Forgot Password?');

    $this->actingAs($user)
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertSentTo($user, BrandedPasswordReset::class, function (ResetPassword $notification) use (&$token): bool {
        $token = $notification->token;

        return true;
    });

    $this->actingAs($user)
        ->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'updated-password',
            'password_confirmation' => 'updated-password',
        ])
        ->assertRedirect(route('login'));

    expect(Hash::check('updated-password', $user->fresh()->password))->toBeTrue();
});

test('restaurant profile shows restaurant details and portions from collected food', function () {
    $restaurant = User::factory()->create([
        'name' => 'Alex Owner',
        'email' => 'owner@example.com',
        'user_type' => 'restaurant',
    ]);
    $restaurant->restaurantProfile()->update([
        'restaurant_name' => 'Green Table',
        'gstin' => '12ABCDE3456F7Z8',
    ]);

    $restaurant->surplusFoods()->create([
        'food_item' => 'Meals',
        'quantity' => '20 plates',
        'portions' => '20',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'collected',
    ]);
    $restaurant->surplusFoods()->create([
        'food_item' => 'Bread',
        'quantity' => '5 bags',
        'portions' => '5',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'collected',
    ]);
    $restaurant->surplusFoods()->create([
        'food_item' => 'Fruit',
        'quantity' => '100 pieces',
        'portions' => '100',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'available',
    ]);

    $this->actingAs($restaurant)
        ->get(route('restaurant.profile'))
        ->assertOk()
        ->assertSee('Green Table')
        ->assertSee('12ABCDE3456F7Z8')
        ->assertSee('Alex Owner')
        ->assertSee('Not rated yet')
        ->assertSee('25 portions');
});

test('a pending restaurant dashboard updates as the user moves through verification', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $restaurant->restaurantProfile()->update(['approval_status' => 'pending']);

    $this->actingAs($restaurant->fresh())
        ->get(route('restaurant.dashboard'))
        ->assertOk()
        ->assertSee('Complete your verification')
        ->assertSee('Submit your restaurant details and documents for authority review.')
        ->assertSee('name="restaurant_name"', false);

    $restaurant->restaurantProfile()->update([
        'gstin' => '12ABCDE3456F7Z8',
        'certificate_number' => 'SFC-2026-001',
        'safi_certificate_path' => 'certificates/sample.pdf',
    ]);

    $this->actingAs($restaurant->fresh())
        ->get(route('restaurant.dashboard'))
        ->assertOk()
        ->assertSee('Verification submitted')
        ->assertSee('Your restaurant verification is under review. Please wait for authority approval.');
});

test('an admin can approve or reject restaurant verification and the restaurant sees the rejection reason', function () {
    $admin = User::factory()->create(['user_type' => 'admin']);
    $restaurant = User::factory()->create([
        'user_type' => 'restaurant',
    ]);
    $restaurant->restaurantProfile()->update([
        'approval_status' => 'pending',
        'restaurant_name' => 'Green Table',
        'gstin' => '12ABCDE3456F7Z8',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.restaurants'))
        ->assertOk()
        ->assertSee('Reason for rejection')
        ->assertSee('Approve')
        ->assertSee('Reject');

    $this->actingAs($admin)
        ->post(route('admin.restaurants.reject', $restaurant), [
            'rejection_reason' => 'The GSTIN does not match the submitted restaurant documents.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($restaurant->fresh()->restaurantProfile->approval_status)->toBe('rejected')
        ->and($restaurant->fresh()->restaurantProfile->approval_rejection_reason)->toBe('The GSTIN does not match the submitted restaurant documents.');

    $this->actingAs($admin)
        ->get(route('admin.restaurants'))
        ->assertOk()
        ->assertSee('fa-times-circle')
        ->assertSee('The GSTIN does not match the submitted restaurant documents.')
        ->assertDontSee('name="rejection_reason"', false);

    $this->actingAs($restaurant->fresh())
        ->get(route('restaurant.dashboard'))
        ->assertOk()
        ->assertSee('Sorry, your verification was rejected.')
        ->assertSee('The GSTIN does not match the submitted restaurant documents.')
        ->assertDontSee('name="restaurant_name"', false)
        ->assertDontSee('Submit Verification');

    $this->actingAs($admin)
        ->post(route('admin.restaurants.approve', $restaurant))
        ->assertRedirect();

    expect($restaurant->fresh()->restaurantProfile->approval_status)->toBe('approved')
        ->and($restaurant->fresh()->restaurantProfile->approval_rejection_reason)->toBeNull();

    $this->actingAs($admin)
        ->get(route('admin.restaurants'))
        ->assertOk()
        ->assertSee('fa-check-circle')
        ->assertDontSee('name="rejection_reason"', false);

    $this->actingAs($restaurant->fresh())
        ->get(route('restaurant.dashboard'))
        ->assertOk()
        ->assertSee('Congratulations!')
        ->assertSee('Your restaurant verification has been approved.')
        ->assertDontSee('name="restaurant_name"', false)
        ->assertDontSee('Submit Verification');
});

test('rejecting restaurant verification requires a specific reason', function () {
    $admin = User::factory()->create(['user_type' => 'admin']);
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);

    $this->actingAs($admin)
        ->from(route('admin.restaurants'))
        ->post(route('admin.restaurants.reject', $restaurant), ['rejection_reason' => ''])
        ->assertRedirect(route('admin.restaurants'))
        ->assertSessionHasErrors('rejection_reason');

    expect($restaurant->fresh()->restaurantProfile->approval_status)->toBe('pending');
});

test('forms show validation errors below the matching fields without a global alert', function () {
    $this->from(route('login'))
        ->followingRedirects()
        ->post(route('login.submit'), [
            'email' => 'not-an-email',
            'password' => '',
        ])
        ->assertOk()
        ->assertDontSee('Please correct the following:')
        ->assertDontSee('class="alert alert-danger"')
        ->assertSee("fieldContainer.insertAdjacentElement('afterend', feedback)", false)
        ->assertSee('validationErrors[errorKey][0]', false);
});

test('an approved restaurant can publish surplus food and an organization can request it', function () {
    Storage::fake('local');
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $restaurant->restaurantProfile()->update(['approval_status' => 'approved']);
    $organization = User::factory()->create(['user_type' => 'organization']);

    $this->actingAs($restaurant)->post('/restaurant-dashboard/surplus', [
        'photos' => [UploadedFile::fake()->create('meal.jpg', 10, 'image/jpeg')],
        'food_item' => 'Prepared meals',
        'quantity' => '20 plates',
        'portions' => '20',
        'available_until' => now()->addDay()->format('Y-m-d H:i:s'),
        'pickup_location' => 'Main gate',
    ])->assertRedirect();

    $listing = SurplusFood::firstOrFail();
    $this->actingAs($organization)
        ->post(route('organization.surplus.request', $listing))
        ->assertRedirect(route('organization.requests'));

    expect(FoodRequest::where('surplus_food_id', $listing->id)->where('organization_id', $organization->id)->exists())->toBeTrue();
});

test('a restaurant can approve a request and an organization can mark it collected', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $restaurant->restaurantProfile()->update(['approval_status' => 'approved']);
    $organization = User::factory()->create(['user_type' => 'organization']);
    $listing = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Fresh meals',
        'quantity' => '20 plates',
        'portions' => '20',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Front desk',
    ]);
    $foodRequest = FoodRequest::create([
        'surplus_food_id' => $listing->id,
        'organization_id' => $organization->id,
    ]);

    $this->actingAs($restaurant)
        ->post(route('restaurant.requests.approve', $foodRequest))
        ->assertRedirect();

    expect($foodRequest->refresh()->status)->toBe('approved')
        ->and($listing->refresh()->status)->toBe('claimed')
        ->and($foodRequest->delivery_status)->toBe('accepted')
        ->and($foodRequest->delivery_company)->toBe('Demo Delivery Partner')
        ->and($foodRequest->delivery_person)->toBe('Alex Morgan')
        ->and($foodRequest->estimated_delivery_at)->not->toBeNull();

    $this->actingAs($restaurant)
        ->get(route('restaurant.requests'))
        ->assertOk()
        ->assertSee('ORD-'.str_pad((string) $foodRequest->id, 6, '0', STR_PAD_LEFT))
        ->assertSee('Demo Delivery Partner')
        ->assertSee('Alex Morgan')
        ->assertSee('Accepted');

    $this->actingAs($restaurant)
        ->post(route('restaurant.requests.delivery-status', $foodRequest), [
            'delivery_status' => 'arrived',
        ])
        ->assertUnprocessable();

    foreach (['packed', 'left', 'on_the_way', 'near_you', 'arrived'] as $deliveryStatus) {
        $this->actingAs($restaurant)
            ->post(route('restaurant.requests.delivery-status', $foodRequest), [
                'delivery_status' => $deliveryStatus,
            ])
            ->assertRedirect();
    }

    $this->actingAs($organization)
        ->post(route('organization.requests.collect', $foodRequest))
        ->assertRedirect();

    expect($foodRequest->refresh()->status)->toBe('collected')
        ->and($foodRequest->delivery_status)->toBe('delivered')
        ->and($listing->refresh()->status)->toBe('collected');
});

test('an organization can confirm receipt for an approved order before tracking reaches arrived', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $organization = User::factory()->create(['user_type' => 'organization']);
    $listing = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Prepared meals',
        'quantity' => '12 plates',
        'portions' => '12',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Front gate',
        'status' => 'claimed',
    ]);
    $foodRequest = FoodRequest::create([
        'surplus_food_id' => $listing->id,
        'organization_id' => $organization->id,
        'status' => 'approved',
        'delivery_status' => 'accepted',
    ]);

    $this->actingAs($organization)
        ->get(route('organization.requests'))
        ->assertOk()
        ->assertSee('Received')
        ->assertSee(route('organization.requests.collect', $foodRequest));

    $this->actingAs($organization)
        ->post(route('organization.requests.collect', $foodRequest))
        ->assertRedirect()
        ->assertSessionHas('success', 'Food collection marked as complete.');

    expect($foodRequest->fresh()->status)->toBe('collected')
        ->and($foodRequest->fresh()->delivery_status)->toBe('delivered')
        ->and($listing->fresh()->status)->toBe('collected');
});

test('approved orders from before delivery tracking get demo courier details and a received button', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $organization = User::factory()->create(['user_type' => 'organization']);
    $listing = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Prepared meals',
        'quantity' => '12 plates',
        'portions' => '12',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Front gate',
        'status' => 'claimed',
    ]);
    $foodRequest = FoodRequest::create([
        'surplus_food_id' => $listing->id,
        'organization_id' => $organization->id,
        'status' => 'approved',
    ]);

    $this->actingAs($organization)
        ->get(route('organization.requests'))
        ->assertOk()
        ->assertSee('Demo Delivery Partner')
        ->assertSee('Alex Morgan')
        ->assertSee('Received')
        ->assertSee(route('organization.requests.collect', $foodRequest));

    $this->actingAs($restaurant)
        ->post(route('restaurant.requests.delivery-status', $foodRequest), [
            'delivery_status' => 'packed',
        ])
        ->assertRedirect();
});

test('an organization sees delivery tracking for its approved order', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $organization = User::factory()->create(['user_type' => 'organization']);
    $listing = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Prepared meals',
        'quantity' => '12 plates',
        'portions' => '12',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Front gate',
        'status' => 'claimed',
    ]);
    $foodRequest = FoodRequest::create([
        'surplus_food_id' => $listing->id,
        'organization_id' => $organization->id,
        'status' => 'approved',
        'delivery_status' => 'on_the_way',
        'delivery_company' => 'Demo Delivery Partner',
        'delivery_person' => 'Alex Morgan',
        'estimated_delivery_at' => now()->addMinutes(20),
    ]);

    $this->actingAs($organization)
        ->get(route('organization.requests'))
        ->assertOk()
        ->assertSee('ORD-'.str_pad((string) $foodRequest->id, 6, '0', STR_PAD_LEFT))
        ->assertSee('Demo Delivery Partner')
        ->assertSee('Alex Morgan')
        ->assertSee('On the way')
        ->assertSee('Near you')
        ->assertSee('Received')
        ->assertDontSee('latitude')
        ->assertDontSee('longitude');
});

test('an NGO profile shows its organization details and collected meal totals', function () {
    $organization = User::factory()->create([
        'user_type' => 'organization',
        'name' => 'Jamie Contact',
        'email' => 'ngo@example.com',
    ]);
    $organization->ngoProfile()->update([
        'organization_name' => 'Community Food Aid',
        'organization_type' => 'ngo',
        'registration_number' => 'NGO-2026-01',
        'organization_description' => 'Supporting local families.',
        'organization_address' => '10 Main Street',
        'city' => 'Pune',
        'state' => 'Maharashtra',
        'pincode' => '411001',
        'contact_person' => 'Jamie Contact',
        'phone_number' => '9876543210',
    ]);
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $collectedFood = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Meals',
        'quantity' => '20 plates',
        'portions' => '20',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
        'status' => 'collected',
    ]);
    $pendingFood = SurplusFood::create([
        'restaurant_id' => $restaurant->id,
        'food_item' => 'Fruit',
        'quantity' => '10 boxes',
        'portions' => '10',
        'available_until' => now()->addDay(),
        'pickup_location' => 'Main entrance',
    ]);
    FoodRequest::create([
        'surplus_food_id' => $collectedFood->id,
        'organization_id' => $organization->id,
        'status' => 'collected',
        'collected_at' => now(),
    ]);
    FoodRequest::create([
        'surplus_food_id' => $pendingFood->id,
        'organization_id' => $organization->id,
        'status' => 'pending',
    ]);

    $this->actingAs($organization)
        ->get(route('organization.profile'))
        ->assertOk()
        ->assertSee('Community Food Aid')
        ->assertSee('NGO-2026-01')
        ->assertSee('Jamie Contact')
        ->assertSee('Pune, Maharashtra, 411001')
        ->assertSee('Supporting local families.')
        ->assertSee('20 portions')
        ->assertSee('Partner Restaurants')
        ->assertSee(route('account.destroy'))
        ->assertSee('name="registration_number"', false);

    $this->actingAs($organization)
        ->post(route('organization.profile.update'), [
            'organization_name' => 'Community Food Aid',
            'organization_type' => 'ngo',
            'registration_number' => 'NGO-2026-01',
            'organization_description' => 'Supporting local families.',
            'organization_address' => '10 Main Street',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'pincode' => '411001',
            'contact_person' => 'Jamie Contact',
            'phone_number' => '9876543210',
        ])
        ->assertRedirect(route('organization.profile'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('ngos', [
        'user_id' => $organization->id,
        'organization_name' => 'Community Food Aid',
        'registration_number' => 'NGO-2026-01',
    ]);

    $this->actingAs($organization)
        ->get(route('organization.statistics'))
        ->assertOk()
        ->assertSee('Meals Collected by Month')
        ->assertSee('20 portions')
        ->assertDontSee('1,250 / 1,500')
        ->assertDontSee('2.5 tons / 4 tons')
        ->assertDontSee('3,200 / 3,500 people');
});

test('users cannot access another portal or admin approval actions', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $organization = User::factory()->create(['user_type' => 'organization']);

    $this->actingAs($organization)->get(route('restaurant.dashboard'))->assertForbidden();
    $this->actingAs($restaurant)->get(route('organization.dashboard'))->assertForbidden();
    $this->actingAs($restaurant)->get(route('admin.restaurants'))->assertForbidden();
});

test('a restaurant cannot publish surplus food with a past expiry time', function () {
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $restaurant->restaurantProfile()->update(['approval_status' => 'approved']);

    $this->actingAs($restaurant)
        ->post(route('restaurant.surplus'), [
            'photos' => [UploadedFile::fake()->create('meal.jpg', 10, 'image/jpeg')],
            'food_item' => 'Expired meals',
            'quantity' => '10 plates',
            'portions' => '10',
            'available_until' => now()->subMinute()->format('Y-m-d H:i:s'),
            'pickup_location' => 'Main gate',
        ])
        ->assertSessionHasErrors('available_until');
});

test('a restaurant stores every surplus food photo and its database path', function () {
    Storage::fake('public');
    $restaurant = User::factory()->create(['user_type' => 'restaurant']);
    $restaurant->restaurantProfile()->update(['approval_status' => 'approved']);

    $this->actingAs($restaurant)
        ->post(route('restaurant.surplus'), [
            'photos' => [
                UploadedFile::fake()->create('meal-one.jpg', 10, 'image/jpeg'),
                UploadedFile::fake()->create('meal-two.jpg', 10, 'image/jpeg'),
            ],
            'food_item' => 'Fresh meals',
            'quantity' => '20 plates',
            'portions' => '20',
            'available_until' => now()->addDay()->format('Y-m-d H:i:s'),
            'pickup_location' => 'Main gate',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $surplusFood = SurplusFood::query()->firstOrFail();

    expect($surplusFood->photos)->toHaveCount(2)
        ->and($surplusFood->photo_path)->toBe($surplusFood->photos->first()->path);

    foreach ($surplusFood->photos as $photo) {
        Storage::disk('public')->assertExists($photo->path);
    }
});

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
