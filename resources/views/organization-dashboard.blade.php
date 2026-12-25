@extends('layouts.app')

@section('title', 'Organization Dashboard · ZeroFoodWaste')

@section('content')
@php
    $organizationName = $organization?->ngoProfile?->organization_name ?? $organization?->name ?? 'Organization';
    $organizationType = $organization?->ngoProfile?->organization_type ?? 'ngo';
@endphp

<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12">
                <!-- Header Section -->
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Organization Dashboard</h2>
                            <p class="text-orchid-light mb-2">Organization: <span class="text-white fw-semibold">{{ $organizationName }}</span></p>
                            <p class="text-orchid-light mb-0">Browse available surplus food from restaurants, make requests, and track your collections.</p>
                        </div>
                        <div class="text-end">
                            <span class="badge-orchid px-4 py-3">Active Organization Portal</span>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Available Listings</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['available_listings'] ?? 0 }}</p>
                            <small class="text-orchid-light">Surplus meals available</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Active Requests</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['active_requests'] ?? 0 }}</p>
                            <small class="text-orchid-light">Pending your action</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Collected Meals</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['collected_meals'] ?? 0 }}</p>
                            <small class="text-orchid-light">Total collected</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-building"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Partner Restaurants</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['partner_restaurants'] ?? 0 }}</p>
                            <small class="text-orchid-light">Active partnerships</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-search text-orchid me-2"></i> Browse Surplus Food
                            </h5>
                            <p class="text-orchid-light mb-4">Discover available surplus meals from verified restaurants in your area. Check details, quantities, and pickup times.</p>
                            <a href="{{ route('organization.surplus') }}" class="btn btn-outline-orchid">
                                <i class="fas fa-arrow-right me-2"></i> View Available Food
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-tasks text-orchid me-2"></i> Manage Requests
                            </h5>
                            <p class="text-orchid-light mb-4">Track your food requests, manage pickups, and update collection status. Monitor all your active orders in one place.</p>
                            <a href="{{ route('organization.requests') }}" class="btn btn-outline-orchid">
                                <i class="fas fa-arrow-right me-2"></i> View My Requests
                            </a>
                        </div>
                    </div>
                </div>

                <!-- More Actions -->
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-chart-line text-orchid me-2"></i> View Statistics
                            </h5>
                            <p class="text-orchid-light mb-4">See detailed reports about your collections, impact metrics, and partnership performance.</p>
                            <a href="{{ route('organization.statistics') }}" class="btn btn-outline-orchid">
                                <i class="fas fa-arrow-right me-2"></i> View Statistics
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-cog text-orchid me-2"></i> Organization Profile
                            </h5>
                            <p class="text-orchid-light mb-4">Update your organization information, contact details, and preferences.</p>
                            <a href="{{ route('organization.profile') }}" class="btn btn-outline-orchid">
                                <i class="fas fa-arrow-right me-2"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .btn-outline-orchid {
        color: #d4a5ff;
        border: 2px solid #d4a5ff;
        transition: all 0.3s ease;
    }
    
    .btn-outline-orchid:hover {
        background-color: #d4a5ff;
        color: #1a1525;
    }
</style>
@endsection
