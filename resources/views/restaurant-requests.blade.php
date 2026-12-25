@extends('layouts.app')

@section('title', 'Food Requests · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 class="fw-bold text-white mb-2">Food Requests</h2>
                    <p class="text-orchid-light mb-0">Review requests from organizations for your surplus listings.</p>
                </div>
                <a href="{{ route('restaurant.dashboard') }}" class="btn btn-outline-orchid">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @forelse ($requests as $request)
                <div class="border-bottom border-orchid py-3 d-flex flex-column flex-md-row justify-content-between gap-3">
                    <div>
                        <h5 class="text-white mb-2">{{ $request->surplusFood?->food_item ?? 'Food Item' }}</h5>
                        <p class="text-orchid-light mb-1">Organization: {{ $request->organization?->ngoProfile?->organization_name ?? $request->organization?->name ?? 'Organization' }}</p>
                        <p class="text-orchid-light small mb-0">{{ $request->surplusFood?->portions ?? 0 }} portions · Requested {{ $request->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="text-md-end">
                        <span class="badge bg-{{ $request->status === 'approved' ? 'primary' : ($request->status === 'collected' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning')) }} mb-2">{{ ucfirst($request->status) }}</span>
                        @if (in_array($request->status, ['approved', 'collected'], true))
                            <div class="text-orchid-light small mb-2 text-md-end">
                                <div><strong>Order:</strong> ORD-{{ str_pad((string) $request->id, 6, '0', STR_PAD_LEFT) }}</div>
                                <div><strong>Delivery:</strong> {{ $request->delivery_company ?? 'Demo Delivery Partner' }} · {{ $request->delivery_person ?? 'Alex Morgan' }}</div>
                                <div><strong>Estimated arrival:</strong> {{ ($request->estimated_delivery_at ?? $request->created_at?->copy()->addMinutes(30))?->format('M d, Y h:i A') ?? 'N/A' }}</div>
                                <div><strong>Stage:</strong> {{ ucwords(str_replace('_', ' ', $request->delivery_status ?? 'accepted')) }}</div>
                            </div>
                        @endif
                        @if ($request->status === 'pending')
                            <div class="d-flex gap-2 justify-content-md-end">
                                <form action="{{ route('restaurant.requests.approve', $request) }}" method="POST" novalidate>
                                    @csrf
                                    <button class="btn btn-sm btn-orchid" type="submit">Approve</button>
                                </form>
                                <form action="{{ route('restaurant.requests.reject', $request) }}" method="POST" novalidate>
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                </form>
                            </div>
                        @elseif ($request->status === 'approved')
                            @php
                                $deliveryStages = [
                                    'accepted' => 'Accepted',
                                    'packed' => 'Packed',
                                    'left' => 'Left restaurant',
                                    'on_the_way' => 'On the way',
                                    'near_you' => 'Near you',
                                    'arrived' => 'Arrived',
                                ];
                                $currentDeliveryStage = array_search($request->delivery_status ?? 'accepted', array_keys($deliveryStages), true);
                                $nextDeliveryStage = $currentDeliveryStage === false ? null : array_slice($deliveryStages, $currentDeliveryStage + 1, 1, true);
                            @endphp
                            @if ($nextDeliveryStage)
                                <form action="{{ route('restaurant.requests.delivery-status', $request) }}" method="POST" class="mt-2" novalidate>
                                    @csrf
                                    @foreach ($nextDeliveryStage as $stage => $label)
                                        <input type="hidden" name="delivery_status" value="{{ $stage }}">
                                        <button class="btn btn-sm btn-outline-orchid" type="submit">Mark {{ $label }}</button>
                                    @endforeach
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-inbox fs-1 text-orchid mb-3"></i>
                    <p class="text-orchid-light mb-0">No organization requests yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
