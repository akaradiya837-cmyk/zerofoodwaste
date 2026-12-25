@extends('layouts.app')

@section('title', 'Restaurant Dashboard · ZeroFoodWaste')

@section('content')
@php
    $restaurantProfile = $restaurant?->restaurantProfile;
    $restaurantName = $restaurantProfile?->restaurant_name ?? $restaurant?->name ?? 'Restaurant';
    $approvalStatus = $restaurantProfile?->approval_status ?? 'pending';
    $isApproved = $approvalStatus === 'approved';
    $verificationSubmitted = filled($restaurantProfile?->gstin) || filled($restaurantProfile?->certificate_number) || filled($restaurantProfile?->safi_certificate_path);
@endphp

<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4 mb-5">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Restaurant Dashboard</h2>
                            <p class="text-orchid-light mb-2">Restaurant: <span class="text-white fw-semibold">{{ $restaurantName }}</span></p>
                            <p class="text-orchid-light mb-0">Complete your restaurant profile and submit your food-safety verification.</p>
                        </div>
                        <div class="text-end">
                            <span class="badge-orchid px-4 py-3">Active Restaurant Portal</span>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="glow-card p-4 rounded-4 h-100">
                                <h6 class="text-orchid mb-3">Step 1: {{ $verificationSubmitted ? 'Completed' : 'In progress' }}</h6>
                                <p class="text-orchid-light small">{{ $verificationSubmitted ? 'Your restaurant profile and GSTIN details have been submitted.' : 'Complete your restaurant verification details.' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glow-card p-4 rounded-4 h-100">
                                <h6 class="text-orchid mb-3">Step 2: {{ $isApproved ? 'Approved by authority' : ($approvalStatus === 'rejected' ? 'Rejected by authority' : 'Pending approval by authority') }}</h6>
                                <p class="text-orchid-light small">
                                    @if ($isApproved)
                                        Your restaurant verification has been approved.
                                    @elseif ($approvalStatus === 'rejected')
                                        Please review the rejection reason below.
                                    @else
                                        {{ $verificationSubmitted ? 'Your verification is under review.' : 'Submit your verification for authority review.' }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        @if ($approvalStatus === 'pending')
                            <div class="col-lg-6">
                                <div class="glow-card p-4 rounded-4">
                                    <h4 class="text-white mb-4">Restaurant Verification</h4>
                                    <form action="{{ route('restaurant.verify') }}" method="POST" enctype="multipart/form-data" novalidate>
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label text-orchid-light">Restaurant Name</label>
                                            <input name="restaurant_name" type="text" class="form-control form-control-dark" value="{{ old('restaurant_name', $restaurantProfile?->restaurant_name) }}" placeholder="Your restaurant name" aria-label="Restaurant Name">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-orchid-light">GSTIN Number</label>
                                            <input name="gstin" type="text" class="form-control form-control-dark" value="{{ old('gstin', $restaurantProfile?->gstin) }}" placeholder="12ABCDE3456F7Z8" aria-label="GSTIN Number">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-orchid-light">Safi Food Certificate</label>
                                            <input name="safi_certificate" type="file" class="form-control form-control-dark" aria-label="Upload Certificate">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-orchid-light">Certificate ID</label>
                                            <input name="certificate_number" type="text" class="form-control form-control-dark" placeholder="SFC-2026-001" aria-label="Certificate ID">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-orchid-light">Certificate Expiry</label>
                                            <input name="certificate_expiry" type="date" class="form-control form-control-dark" aria-label="Certificate Expiry">
                                        </div>
                                        <button type="submit" class="btn btn-orchid btn-lg rounded-pill w-100">Submit Verification</button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        <div class="{{ $approvalStatus === 'pending' ? 'col-lg-6' : 'col-lg-12' }}">
                            <div class="glow-card p-4 rounded-4 d-flex flex-column justify-content-center h-100" style="background: rgba(29, 20, 48, 0.9); border: 1px solid rgba(255,255,255,0.12);">
                                <h4 class="text-white mb-4" style="font-size: 2rem; font-weight: 700;">Approval Status</h4>
                                @if ($isApproved)
                                    <div class="alert alert-success mb-0" role="status">
                                        <h5 class="alert-heading"><i class="fas fa-check-circle me-2" aria-hidden="true"></i>Congratulations!</h5>
                                        Your restaurant verification has been approved. You can now access restaurant services.
                                    </div>
                                @elseif ($approvalStatus === 'rejected')
                                    <div class="alert alert-danger mb-0" role="alert">
                                        <h5 class="alert-heading"><i class="fas fa-times-circle me-2" aria-hidden="true"></i>Sorry, your verification was rejected.</h5>
                                        <p class="mb-0"><strong>Reason:</strong> {{ $restaurantProfile?->approval_rejection_reason ?: 'Please contact support for more information.' }}</p>
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0" role="status">
                                        <h5 class="alert-heading">{{ $verificationSubmitted ? 'Verification submitted' : 'Complete your verification' }}</h5>
                                        <p class="mb-0">{{ $verificationSubmitted ? 'Your restaurant verification is under review. Please wait for authority approval.' : 'Submit your restaurant details and documents for authority review.' }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
