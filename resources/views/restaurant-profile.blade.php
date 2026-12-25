@extends('layouts.app')

@section('title', 'Restaurant Profile · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4 mb-4">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Restaurant Profile</h2>
                            <p class="text-orchid-light mb-0">View your account details and manage your password.</p>
                        </div>
                        <a href="{{ route('restaurant.dashboard') }}" class="btn btn-outline-orchid btn-sm">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-white fw-bold mb-3">Restaurant Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p class="text-orchid-light mb-0"><strong>Restaurant Name:</strong> {{ $restaurant->restaurantProfile?->restaurant_name ?: 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-orchid-light mb-0"><strong>GSTIN:</strong> {{ $restaurant->restaurantProfile?->gstin ?: 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-orchid-light mb-0"><strong>Owner Name:</strong> {{ $restaurant->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-orchid-light mb-0"><strong>Email:</strong> {{ $restaurant->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="border border-secondary rounded-3 p-3 h-100">
                                <p class="text-orchid-light mb-1">Rating</p>
                                <p class="text-white fw-bold fs-4 mb-0">Not rated yet</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border border-secondary rounded-3 p-3 h-100">
                                <p class="text-orchid-light mb-1">Total Food Supplied</p>
                                <p class="text-white fw-bold fs-4 mb-0">{{ number_format($totalFoodSupplied) }} portions</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-top border-secondary pt-4">
                        <h5 class="text-white fw-bold mb-2">Password</h5>
                        <p class="text-orchid-light">Update your password while signed in to your account.</p>
                        <a href="{{ route('password.change') }}" class="btn btn-orchid rounded-pill">
                            <i class="fas fa-key me-2"></i> Change Password
                        </a>
                    </div>

                    <div class="border-top border-danger mt-4 pt-4">
                        <h5 class="text-danger fw-bold mb-2">Delete Account</h5>
                        <p class="text-orchid-light">Permanently delete your restaurant account, listings, requests, and uploaded files. This cannot be undone.</p>
                        <form action="{{ route('account.destroy') }}" method="POST" onsubmit="return confirm('Permanently delete your account and all related data? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <div class="mb-3">
                                <label for="delete-account-password" class="form-label text-orchid-light">Enter your password to confirm</label>
                                <input id="delete-account-password" name="password" type="password" class="form-control form-control-dark" autocomplete="current-password" required>
                            </div>
                            <button type="submit" class="btn btn-danger rounded-pill">Delete Account Permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
