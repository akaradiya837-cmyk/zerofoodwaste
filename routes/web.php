<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminRestaurantController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizationDashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RestaurantDashboardController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Demo pages are intentionally available without authentication or database data.
Route::view('/register', 'register')->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.submit');
Route::get('/verify-registration', [AuthController::class, 'showRegistrationVerification'])->middleware('guest')->name('register.verify');
Route::post('/verify-registration', [AuthController::class, 'verifyRegistration'])->middleware('guest')->name('register.verify.submit');
Route::post('/verify-registration/resend', [AuthController::class, 'resendRegistrationOtp'])->middleware(['guest', 'throttle:3,1'])->name('register.verify.resend');
Route::view('/login', 'login')->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.submit');
Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
Route::get('/stats', [HomeController::class, 'stats'])->name('stats');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::delete('/account', [AccountController::class, 'destroy'])->middleware('auth')->name('account.destroy');

// Restaurant demo pages
Route::middleware('auth')->group(function () {
    Route::get('/change-password', [AuthController::class, 'editPassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('password.change.update');
    Route::get('/restaurant-dashboard', [RestaurantDashboardController::class, 'show'])->name('restaurant.dashboard');
    Route::get('/restaurant-profile', [RestaurantDashboardController::class, 'profile'])->name('restaurant.profile');
    Route::get('/restaurant-food-portal', [RestaurantDashboardController::class, 'foodPortal'])->name('restaurant.foodPortal');
    Route::post('/restaurant-dashboard/verify', [RestaurantDashboardController::class, 'verify'])->name('restaurant.verify');
    Route::post('/restaurant-dashboard/surplus', [RestaurantDashboardController::class, 'surplus'])->name('restaurant.surplus');
    Route::get('/restaurant-requests', [RestaurantDashboardController::class, 'requests'])->name('restaurant.requests');
    Route::post('/restaurant-requests/{foodRequest}/approve', [RestaurantDashboardController::class, 'approveRequest'])->name('restaurant.requests.approve');
    Route::post('/restaurant-requests/{foodRequest}/delivery-status', [RestaurantDashboardController::class, 'updateDeliveryStatus'])->name('restaurant.requests.delivery-status');
    Route::post('/restaurant-requests/{foodRequest}/reject', [RestaurantDashboardController::class, 'rejectRequest'])->name('restaurant.requests.reject');

    Route::get('/organization-dashboard', [OrganizationDashboardController::class, 'show'])->name('organization.dashboard');
    Route::get('/organization-surplus', [OrganizationDashboardController::class, 'availableSurplus'])->name('organization.surplus');
    Route::get('/organization-requests', [OrganizationDashboardController::class, 'requests'])->name('organization.requests');
    Route::get('/organization-profile', [OrganizationDashboardController::class, 'profile'])->name('organization.profile');
    Route::post('/organization-profile/update', [OrganizationDashboardController::class, 'updateProfile'])->name('organization.profile.update');
    Route::get('/organization-statistics', [OrganizationDashboardController::class, 'statistics'])->name('organization.statistics');
    Route::post('/organization-surplus/{surplusFood}/request', [OrganizationDashboardController::class, 'requestFood'])->name('organization.surplus.request');
    Route::post('/organization-requests/{foodRequest}/collect', [OrganizationDashboardController::class, 'markCollected'])->name('organization.requests.collect');

    Route::get('/admin/restaurants', [AdminRestaurantController::class, 'index'])->name('admin.restaurants');
    Route::post('/admin/restaurants/{user}/approve', [AdminRestaurantController::class, 'approve'])->name('admin.restaurants.approve');
    Route::post('/admin/restaurants/{user}/reject', [AdminRestaurantController::class, 'reject'])->name('admin.restaurants.reject');
});

// Legacy shortcut
Route::view('/org', 'restaurant-food-portal', [
    'restaurant' => (object) ['name' => 'Demo Restaurant'],
]);