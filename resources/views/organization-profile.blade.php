@extends('layouts.app')

@section('title', 'Organization Profile · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <!-- Header -->
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-cog"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Organization Profile</h2>
                            <p class="text-orchid-light mb-0">Manage your organization information and preferences.</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid btn-sm">
                                <i class="fas fa-arrow-left me-2"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mb-4">
                    <h5 class="text-white fw-bold mb-4">
                        <i class="fas fa-building text-orchid me-2"></i> NGO Information
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Organization Name</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->organization_name ?: 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Organization Type</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->organization_type ? ucwords(str_replace('_', ' ', $organization->ngoProfile->organization_type)) : 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Registration Number</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->registration_number ?: 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Contact Person</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->contact_person ?: $organization->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Email</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Phone Number</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->phone_number ?: 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">Address</p>
                            <p class="text-white fw-semibold mb-0">{{ $organization->ngoProfile?->organization_address ?: 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-orchid-light mb-1">City, State, Pincode</p>
                            <p class="text-white fw-semibold mb-0">{{ collect([$organization->ngoProfile?->city, $organization->ngoProfile?->state, $organization->ngoProfile?->pincode])->filter()->join(', ') ?: 'Not provided' }}</p>
                        </div>
                        <div class="col-12">
                            <p class="text-orchid-light mb-1">About the Organization</p>
                            <p class="text-white mb-0">{{ $organization->ngoProfile?->organization_description ?: 'Not provided' }}</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="register-card rounded-4 p-4 shadow-lg h-100">
                            <p class="text-orchid-light mb-1">Meals Collected</p>
                            <p class="text-white fw-bold fs-4 mb-0">{{ number_format($totalMealsCollected) }} portions</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="register-card rounded-4 p-4 shadow-lg h-100">
                            <p class="text-orchid-light mb-1">Partner Restaurants</p>
                            <p class="text-white fw-bold fs-4 mb-0">{{ number_format($partnerRestaurants) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Profile Form -->
                <form action="{{ route('organization.profile.update') }}" method="POST" class="register-card rounded-4 p-4 p-md-5 shadow-lg" novalidate>
                    @csrf

                    <!-- Basic Information -->
                    <h5 class="text-white fw-bold mb-4">
                        <i class="fas fa-info-circle text-orchid me-2"></i> Basic Information
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-orchid">Organization Name</label>
                            <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('organization_name') is-invalid @enderror" 
                                   name="organization_name" value="{{ old('organization_name', $organization?->ngoProfile?->organization_name) }}">
                            @error('organization_name')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-orchid">Organization Type</label>
                            <select class="form-control form-control-lg bg-dark text-white border-orchid @error('organization_type') is-invalid @enderror" 
                                    name="organization_type">
                                <option value="">Select Type</option>
                                <option value="ngo" @selected(old('organization_type', $organization?->ngoProfile?->organization_type) === 'ngo')>NGO</option>
                                <option value="food_bank" @selected(old('organization_type', $organization?->ngoProfile?->organization_type) === 'food_bank')>Food Bank</option>
                                <option value="charity" @selected(old('organization_type', $organization?->ngoProfile?->organization_type) === 'charity')>Charity</option>
                                <option value="shelter" @selected(old('organization_type', $organization?->ngoProfile?->organization_type) === 'shelter')>Shelter</option>
                                <option value="community_center" @selected(old('organization_type', $organization?->ngoProfile?->organization_type) === 'community_center')>Community Center</option>
                            </select>
                            @error('organization_type')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-orchid">Registration Number</label>
                        <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('registration_number') is-invalid @enderror"
                               name="registration_number" value="{{ old('registration_number', $organization?->ngoProfile?->registration_number) }}">
                        @error('registration_number')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-orchid">Organization Description</label>
                        <textarea class="form-control form-control-lg bg-dark text-white border-orchid @error('organization_description') is-invalid @enderror" 
                                  name="organization_description" rows="4">{{ old('organization_description', $organization?->ngoProfile?->organization_description) }}</textarea>
                        <small class="text-orchid-light">Describe your organization's mission and focus areas</small>
                        @error('organization_description')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    </div>

                    <!-- Address Information -->
                    <h5 class="text-white fw-bold mb-4 mt-4">
                        <i class="fas fa-map-marker-alt text-orchid me-2"></i> Address Information
                    </h5>

                    <div class="mb-4">
                        <label class="form-label text-orchid">Address</label>
                        <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('organization_address') is-invalid @enderror" 
                               name="organization_address" value="{{ old('organization_address', $organization?->ngoProfile?->organization_address) }}">
                        @error('organization_address')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label text-orchid">City</label>
                            <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('city') is-invalid @enderror" 
                                   name="city" value="{{ old('city', $organization?->ngoProfile?->city) }}">
                            @error('city')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-orchid">State</label>
                            <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('state') is-invalid @enderror" 
                                   name="state" value="{{ old('state', $organization?->ngoProfile?->state) }}">
                            @error('state')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-orchid">Pincode</label>
                            <input type="text" class="form-control form-control-lg bg-dark text-white border-orchic @error('pincode') is-invalid @enderror" 
                                   name="pincode" value="{{ old('pincode', $organization?->ngoProfile?->pincode) }}">
                            @error('pincode')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <h5 class="text-white fw-bold mb-4 mt-4">
                        <i class="fas fa-phone text-orchid me-2"></i> Contact Information
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-orchid">Contact Person Name</label>
                            <input type="text" class="form-control form-control-lg bg-dark text-white border-orchid @error('contact_person') is-invalid @enderror" 
                                   name="contact_person" value="{{ old('contact_person', $organization?->ngoProfile?->contact_person) }}">
                            @error('contact_person')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-orchid">Phone Number</label>
                            <input type="tel" class="form-control form-control-lg bg-dark text-white border-orchid @error('phone_number') is-invalid @enderror" 
                                   name="phone_number" value="{{ old('phone_number', $organization?->ngoProfile?->phone_number) }}">
                            @error('phone_number')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-orchid btn-lg">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                        <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid btn-lg">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                    </div>
                </form>

                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mt-4">
                    <h5 class="text-white fw-bold mb-2">Password</h5>
                    <p class="text-orchid-light">Update your password while signed in to your account.</p>
                    <a href="{{ route('password.change') }}" class="btn btn-orchid rounded-pill">
                        <i class="fas fa-key me-2"></i> Change Password
                    </a>
                </div>

                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mt-4 border border-danger">
                    <h5 class="text-danger fw-bold mb-2">Delete Account</h5>
                    <p class="text-orchid-light">Permanently delete your organization account, requests, and related data. This cannot be undone.</p>
                    <form action="{{ route('account.destroy') }}" method="POST" onsubmit="return confirm('Permanently delete your account and all related data? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <div class="mb-3">
                            <label for="delete-account-password" class="form-label text-orchid-light">Enter your password to confirm</label>
                            <input id="delete-account-password" name="password" type="password" class="form-control form-control-lg bg-dark text-white border-orchid" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-danger rounded-pill">Delete Account Permanently</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .border-orchid {
        border-color: #d4a5ff !important;
    }

    .form-control.border-orchic {
        border-color: #d4a5ff !important;
    }

    .form-control.bg-dark.text-white.border-orchid {
        background-color: #2d1b40 !important;
    }

    .form-control.bg-dark.text-white.border-orchid:focus {
        background-color: #3d2b50 !important;
        border-color: #d4a5ff !important;
        box-shadow: 0 0 0 0.25rem rgba(212, 165, 255, 0.25);
        color: white;
    }
</style>
@endsection
