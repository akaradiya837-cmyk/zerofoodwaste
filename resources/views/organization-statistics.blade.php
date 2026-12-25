@extends('layouts.app')

@section('title', 'Statistics & Reports · ZeroFoodWaste')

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
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Statistics & Reports</h2>
                            <p class="text-orchid-light mb-0">View detailed analytics and impact metrics for your organization.</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('organization.dashboard') }}" class="btn btn-outline-orchid btn-sm">
                                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Total Requests</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['total_requests'] ?? 0 }}</p>
                            <small class="text-orchid-light">All time</small>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-box"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Completed Collections</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['completed_collections'] ?? 0 }}</p>
                            <small class="text-orchid-light">Successfully collected</small>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Total Meals Collected</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['total_meals_collected'] ?? 0 }}</p>
                            <small class="text-orchid-light">Servings</small>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="glow-card p-4 rounded-4 h-100 text-center">
                            <div class="fs-3 text-orchid mb-2">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h6 class="text-orchid mb-2">Partner Restaurants</h6>
                            <p class="fs-4 text-white fw-bold">{{ $stats['active_partnerships'] ?? 0 }}</p>
                            <small class="text-orchid-light">Active partners</small>
                        </div>
                    </div>
                </div>

                <!-- Monthly Activity -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-chart-bar text-orchid me-2"></i> Meals Collected by Month
                            </h5>
                            <div class="d-flex align-items-end gap-3" style="height: 300px;">
                                @foreach ($monthlyActivity as $month)
                                    @php
                                        $barHeight = $month['meals'] > 0 ? max(5, ($month['meals'] / $maxMonthlyMeals) * 100) : 0;
                                    @endphp
                                    <div class="text-center flex-grow-1 h-100 d-flex flex-column justify-content-end">
                                        <small class="text-orchid-light mb-2">{{ number_format($month['meals']) }}</small>
                                        <div style="height: {{ $barHeight }}%; background: linear-gradient(to top, #d4a5ff, #a870ff); border-radius: 8px 8px 0 0;"></div>
                                        <p class="text-orchid-light small mt-2 mb-0">{{ $month['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-star text-orchid me-2"></i> Impact Summary
                            </h5>
                            <div class="mb-3">
                                <p class="text-orchid mb-1">Meals collected</p>
                                <p class="text-white fw-bold fs-5 mb-0">{{ number_format($stats['total_meals_collected']) }} portions</p>
                            </div>
                            <div class="mb-3">
                                <p class="text-orchid mb-1">Completed collections</p>
                                <p class="text-white fw-bold fs-5 mb-0">{{ number_format($stats['completed_collections']) }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="text-orchid mb-1">Partner restaurants</p>
                                <p class="text-white fw-bold fs-5 mb-0">{{ number_format($stats['active_partnerships']) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Collections -->
                <div class="row g-4">
                    <div class="col-12">
                        <div class="register-card rounded-4 p-4 shadow-lg">
                            <h5 class="text-white fw-bold mb-4">
                                <i class="fas fa-history text-orchid me-2"></i> Recent Collections
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-orchid">Date</th>
                                            <th class="text-orchid">Restaurant</th>
                                            <th class="text-orchid">Food Type</th>
                                            <th class="text-orchid">Quantity</th>
                                            <th class="text-orchid">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($requests as $request)
                                            <tr>
                                                <td class="text-white">{{ $request->created_at->format('M d, Y') }}</td>
                                                <td class="text-white">{{ $request->surplusFood?->restaurant?->restaurant_name ?? $request->surplusFood?->restaurant?->name ?? 'Restaurant' }}</td>
                                                <td class="text-white">{{ $request->surplusFood?->food_item ?? 'Food Item' }}</td>
                                                <td class="text-white">{{ $request->surplusFood?->portions ?? 0 }} portions</td>
                                                <td><span class="badge bg-{{ $request->status === 'collected' ? 'success' : ($request->status === 'approved' ? 'primary' : 'warning') }}">{{ ucfirst($request->status) }}</span></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-orchid-light py-4">No requests yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(212, 165, 255, 0.1);
    }
</style>
@endsection
