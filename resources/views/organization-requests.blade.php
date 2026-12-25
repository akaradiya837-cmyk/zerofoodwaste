@extends('layouts.app')

@section('title', 'My Requests · ZeroFoodWaste')

@section('content')
@php
    $pendingRequests = collect($requests)->where('status', 'pending');
    $approvedRequests = collect($requests)->where('status', 'approved');
    $collectedRequests = collect($requests)->where('status', 'collected');
    $deliveryStageLabels = [
        'accepted' => 'Accepted',
        'packed' => 'Packed',
        'left' => 'Left restaurant',
        'on_the_way' => 'On the way',
        'near_you' => 'Near you',
        'arrived' => 'Arrived',
        'delivered' => 'Delivered',
    ];
@endphp
@if (session('success'))
    <div class="container pt-4">
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    </div>
@endif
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
                                <i class="fas fa-tasks"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">My Food Requests</h2>
                            <p class="text-orchid-light mb-0">Track all your pending, approved, and completed food requests. Manage collections and schedules.</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid btn-sm">
                                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="register-card rounded-4 p-4 shadow-lg mb-4">
                    <ul class="nav nav-tabs border-orchid" role="tablist">
                        <li class="nav-item" role="presentation">
                                <button class="nav-link active text-white" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                                <i class="fas fa-clock me-2"></i> Pending ({{ $pendingRequests->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-white" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button">
                                <i class="fas fa-check-circle me-2"></i> Approved ({{ $approvedRequests->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-white" id="collected-tab" data-bs-toggle="tab" data-bs-target="#collected" type="button">
                                <i class="fas fa-box me-2"></i> Collected ({{ $collectedRequests->count() }})
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-4">
                        <!-- Pending Requests -->
                        <div class="tab-pane fade show active" id="pending" role="tabpanel">
                            @if ($pendingRequests->isEmpty())
                            <div class="text-center py-5">
                                <div class="fs-1 text-orchid mb-3">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                <p class="text-orchid-light mb-0">No pending requests. Browse available food and make new requests.</p>
                            </div>
                            @else
                            <div class="row g-3">
                                @foreach ($pendingRequests as $request)
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-start p-3 border-bottom border-orchid">
                                        <div class="flex-grow-1">
                                            <h6 class="text-white fw-bold mb-2">{{ $request->surplusFood?->food_item ?? 'Food Item' }}</h6>
                                            <p class="text-orchid-light small mb-2">
                                                <i class="fas fa-building me-2"></i> {{ $request->surplusFood?->restaurant?->restaurantProfile?->restaurant_name ?? $request->surplusFood?->restaurant?->name ?? 'Restaurant' }}
                                            </p>
                                            <p class="text-orchid-light small mb-2">
                                                <i class="fas fa-calendar me-2"></i> Requested on {{ $request->created_at?->format('M d, Y') ?? 'N/A' }}
                                            </p>
                                            <p class="text-orchid-light small mb-0">
                                                <i class="fas fa-boxes me-2"></i> {{ $request->surplusFood?->quantity ?? 'N/A' }} ({{ $request->surplusFood?->portions ?? 0 }} portions)
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-warning text-dark mb-2">Pending</span>
                                            <br>
                                            <p class="text-orchid-light small mb-0">Pickup: {{ $request->surplusFood?->pickup_location ?? 'To be scheduled' }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <!-- Approved Requests -->
                        <div class="tab-pane fade" id="approved" role="tabpanel">
                            @if ($approvedRequests->isEmpty())
                            <div class="text-center py-5">
                                <div class="fs-1 text-orchid mb-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <p class="text-orchid-light mb-0">No approved requests yet.</p>
                            </div>
                            @else
                                @foreach ($approvedRequests as $request)
                                    <div class="border-bottom border-orchid p-3 text-white">
                                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                            <div>
                                                <h6 class="text-white fw-bold mb-2">{{ $request->surplusFood?->food_item ?? 'Food Item' }} - Approved</h6>
                                                <p class="text-orchid-light small mb-1"><strong>Order ID:</strong> ORD-{{ str_pad((string) $request->id, 6, '0', STR_PAD_LEFT) }}</p>
                                                <p class="text-orchid-light small mb-1"><strong>Estimated delivery:</strong> {{ ($request->estimated_delivery_at ?? $request->created_at?->copy()->addMinutes(30))?->format('M d, Y h:i A') ?? 'N/A' }}</p>
                                                <p class="text-orchid-light small mb-1"><strong>Delivery partner:</strong> {{ $request->delivery_company ?? 'Demo Delivery Partner' }}</p>
                                                <p class="text-orchid-light small mb-0"><strong>Courier:</strong> {{ $request->delivery_person ?? 'Alex Morgan' }}</p>
                                            </div>
                                            <div class="text-md-end">
                                                <span class="badge bg-primary">{{ $deliveryStageLabels[$request->delivery_status] ?? 'Accepted' }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2 mt-3" aria-label="Delivery progress">
                                            @foreach ($deliveryStageLabels as $stage => $label)
                                                @php
                                                    $stages = array_keys($deliveryStageLabels);
                                                    $stageIndex = array_search($stage, $stages, true);
                                                    $currentIndex = array_search($request->delivery_status ?? 'accepted', $stages, true);
                                                @endphp
                                                <span class="badge {{ $stageIndex <= $currentIndex ? 'bg-success' : 'bg-secondary' }}">{{ $label }}</span>
                                            @endforeach
                                        </div>
                                        <form action="{{ route('organization.requests.collect', $request) }}" method="POST" class="mt-3" onsubmit="return confirm('Confirm that you have received this order?')" novalidate>
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-orchid">Received</button>
                                        </form>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Collected Requests -->
                        <div class="tab-pane fade" id="collected" role="tabpanel">
                            @if ($collectedRequests->isEmpty())
                            <div class="text-center py-5">
                                <div class="fs-1 text-orchid mb-3">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <p class="text-orchid-light mb-0">No collected requests yet.</p>
                            </div>
                            @else
                                @foreach ($collectedRequests as $request)
                                    <div class="border-bottom border-orchid p-3 text-white">
                                        <div class="fw-bold">{{ $request->surplusFood?->food_item ?? 'Food Item' }} - Delivered</div>
                                        <div class="text-orchid-light small mt-1">
                                            Order ORD-{{ str_pad((string) $request->id, 6, '0', STR_PAD_LEFT) }} ·
                                            {{ $request->delivery_company ?? 'Demo Delivery Partner' }} ·
                                            {{ $request->delivery_person ?? 'Alex Morgan' }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="register-card rounded-4 p-4 shadow-lg text-center">
                            <h5 class="text-white fw-bold mb-3">
                                <i class="fas fa-plus-circle text-orchid me-2"></i> New Request
                            </h5>
                            <p class="text-orchid-light mb-3">Browse available food and make a new request.</p>
                            <a href="{{ route('organization.surplus') }}" class="btn btn-orchid w-100">
                                <i class="fas fa-arrow-right me-2"></i> Browse Food
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="register-card rounded-4 p-4 shadow-lg text-center">
                            <h5 class="text-white fw-bold mb-3">
                                <i class="fas fa-truck text-orchid me-2"></i> Pickup Schedule
                            </h5>
                            <p class="text-orchid-light mb-3">View your upcoming pickup schedules.</p>
                            <button class="btn btn-outline-orchid w-100">
                                <i class="fas fa-calendar me-2"></i> View Schedule
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .nav-tabs .nav-link.active {
        border-bottom: 3px solid #d4a5ff !important;
        background-color: transparent;
    }

    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link:hover {
        border-bottom-color: #d4a5ff;
    }
    
    .border-orchid {
        border-color: #d4a5ff !important;
    }
</style>
@endsection
