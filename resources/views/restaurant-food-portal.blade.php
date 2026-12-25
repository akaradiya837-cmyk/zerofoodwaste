@extends('layouts.app')

@section('title', 'Approved Restaurant Portal · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <div class="register-card-icon mb-3">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h2 class="fw-bold text-white mb-2">Approved Restaurant Portal</h2>
                            <p class="text-orchid-light mb-0">Restaurant: <span class="text-white fw-semibold">{{ $restaurant->restaurantProfile?->restaurant_name ?? $restaurant->name }}</span></p>
                        </div>
                        <span class="badge-orchid px-4 py-3">Approved</span>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="glow-card p-4 rounded-4">
                                <h4 class="text-white mb-4">Food Details Upload</h4>
                                <form action="{{ route('restaurant.surplus') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label text-orchid-light">Food Photographs</label>
                                        <input name="photos[]" type="file" class="form-control form-control-dark" multiple aria-label="Upload Photos">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-orchid-light">Food Item / Category</label>
                                        <input name="food_item" type="text" class="form-control form-control-dark" placeholder="Cooked rice, sandwiches, salads" aria-label="Food Item">
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label text-orchid-light">Quantity</label>
                                            <input name="quantity" type="text" class="form-control form-control-dark" placeholder="20 plates" aria-label="Quantity">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label text-orchid-light">Portions</label>
                                            <input name="portions" type="text" class="form-control form-control-dark" placeholder="10 portions" aria-label="Portions">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-orchid-light">Available Until</label>
                                        <input
                                            id="available_until"
                                            name="available_until"
                                            type="datetime-local"
                                            class="form-control form-control-dark"
                                            aria-label="Available Until"
                                            min="{{ now()->format('Y-m-d\\TH:i') }}"
                                            step="60"
                                            value="{{ old('available_until') }}"
                                            required
                                        >
                                        @error('available_until')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-orchid-light">Pickup Location</label>
                                        <input name="pickup_location" type="text" class="form-control form-control-dark" placeholder="Restaurant address or gate number" aria-label="Pickup Location">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-orchid-light">Additional Notes</label>
                                        <textarea name="notes" class="form-control form-control-dark" rows="4" placeholder="Allergens, packaging instructions, delivery notes"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-orchid btn-lg rounded-pill w-100">Submit Food Details</button>
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="glow-card p-4 rounded-4 h-100">
                                <h5 class="text-white mb-3">Approval Complete</h5>
                                <div class="alert alert-success border-0 rounded-3 mb-3">
                                    Your restaurant has been approved by the authority.
                                </div>
                                <ul class="text-orchid-light small mb-0 ps-3">
                                    <li>Upload fresh food details</li>
                                    <li>Share quantity and timings</li>
                                    <li>Reach nearby NGOs quickly</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const availableUntil = document.getElementById('available_until');
        if (!availableUntil) {
            return;
        }

        const setMinimum = function () {
            const now = new Date();
            now.setSeconds(0, 0);

            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            availableUntil.min = `${year}-${month}-${day}T${hours}:${minutes}`;
        };

        const validateTime = function () {
            if (!availableUntil.value) {
                availableUntil.setCustomValidity('');
                return;
            }

            const selected = new Date(availableUntil.value);
            const now = new Date();
            availableUntil.setCustomValidity(
                selected <= now ? 'The available until time must be after now.' : ''
            );
        };

        setMinimum();
        validateTime();
        availableUntil.addEventListener('input', validateTime);
        availableUntil.addEventListener('change', validateTime);
    });
</script>
@endpush
@endsection
