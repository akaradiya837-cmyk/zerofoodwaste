@extends('layouts.app')

@section('title', 'Available Surplus Food · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12">
                <!-- Header -->
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-search"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Available Surplus Food</h2>
                            <p class="text-orchid-light mb-0">Browse and request surplus meals from verified restaurants. All food is verified for quality and safety.</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid btn-sm">
                                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="register-card rounded-4 p-4 shadow-lg mb-4">
                    <h5 class="text-white fw-bold mb-3">
                        <i class="fas fa-filter text-orchid me-2"></i> Filter Options
                    </h5>
                    <form action="{{ route('organization.surplus') }}" method="GET" class="row g-3" novalidate>
                        <div class="col-md-9">
                            <label for="search" class="text-orchid-light small mb-2">Search food, restaurant, or pickup location</label>
                            <input id="search" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-orchid" placeholder="Try rice, bakery, or Main gate">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-orchid w-100">
                                <i class="fas fa-search me-2"></i> Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Listings -->
                <div class="row g-4">
                    <!-- Empty State -->
                    @if ($surplus_foods->isEmpty())
                    <div class="col-12">
                        <div class="register-card rounded-4 p-5 shadow-lg text-center">
                            <div class="fs-1 text-orchid mb-3">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h5 class="text-white fw-bold mb-2">No Listings Available</h5>
                            <p class="text-orchid-light mb-4">No surplus food is currently available. Please check back later or adjust your filters.</p>
                            <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid">
                                <i class="fas fa-arrow-left me-2"></i> Return to Dashboard
                            </a>
                        </div>
                    </div>
                    @else
                    <!-- Food Listings -->
                    @foreach ($surplus_foods as $food)
                    <div class="col-md-6 col-lg-4">
                        <div class="register-card rounded-4 p-4 shadow-lg h-100">
                            <div class="mb-3">
                                @if ($food->photos->isNotEmpty())
                                    @foreach ($food->photos as $photo)
                                        <img src="{{ Storage::disk('public')->url($photo->path) }}" alt="{{ $food->food_item }}" class="img-fluid rounded-3 w-100 mb-3" style="height: 200px; object-fit: cover;">
                                    @endforeach
                                @elseif ($food->photo_path)
                                    <img src="{{ Storage::disk('public')->url($food->photo_path) }}" alt="{{ $food->food_item }}" class="img-fluid rounded-3 w-100 mb-3" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-dark rounded-3 w-100 mb-3 d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-utensils fs-1 text-orchid" aria-hidden="true"></i>
                                        <span class="visually-hidden">{{ $food->food_item }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="text-white fw-bold mb-1">{{ $food->food_item }}</h6>
                                        <p class="text-orchid-light small mb-2">{{ $food->restaurant?->restaurantProfile?->restaurant_name ?? $food->restaurant?->name ?? 'Restaurant' }}</p>
                                    </div>
                                    <span class="badge bg-orchid">Available</span>
                                </div>
                            </div>

                            <p class="text-orchid-light small mb-3">{{ $food->notes ?: 'Surplus food available for collection.' }}</p>

                            <div class="border-top border-orchid pt-3 mb-3">
                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <p class="text-orchid-light small mb-1">Quantity</p>
                                        <p class="text-white fw-bold mb-0">{{ $food->quantity }} ({{ $food->portions }} portions)</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-orchid-light small mb-1">Available Until</p>
                                        <p class="text-white fw-bold mb-0">{{ $food->available_until->format('M d, g:i A') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <p class="text-orchid-light small mb-2">
                                    <i class="fas fa-map-marker-alt text-orchid me-2"></i>
                                    Pickup: {{ $food->pickup_location }}
                                </p>
                                <p class="text-orchid-light small mb-0">
                                    <i class="fas fa-check-circle text-orchid me-2"></i>
                                    Verified & Quality Checked
                                </p>
                            </div>

                            <form action="{{ route('organization.surplus.request', $food) }}" method="POST" novalidate>
                                @csrf
                                <button type="submit" class="btn btn-orchid w-100">
                                <i class="fas fa-plus me-2"></i> Request This Food
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .border-orchid {
        border-color: #d4a5ff !important;
    }
</style>
@endsection
