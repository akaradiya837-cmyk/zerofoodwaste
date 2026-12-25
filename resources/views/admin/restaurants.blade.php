@extends('layouts.app')

@section('title', 'Admin Restaurant Approvals · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="mb-5 text-center">
                        <h2 class="fw-bold text-white">Admin Restaurant Approvals</h2>
                        <p class="text-orchid-light mb-0">Review GSTIN and Safi certificate submissions before allowing restaurants to share food.</p>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-borderless align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Restaurant</th>
                                    <th scope="col">GSTIN</th>
                                    <th scope="col">Approval</th>
                                    <th scope="col">Submitted</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($restaurants as $restaurant)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-white">{{ $restaurant->restaurant_name ?? $restaurant->user->name }}</div>
                                            <div class="text-orchid-light small">{{ $restaurant->user->email }}</div>
                                        </td>
                                        <td class="text-orchid-light">{{ $restaurant->gstin }}</td>
                                        <td>
                                            @if($restaurant->approval_status === 'approved')
                                                <span class="text-success fw-bold" role="img" aria-label="Approved"><i class="fas fa-check-circle me-1"></i> Approved</span>
                                            @elseif($restaurant->approval_status === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span class="text-danger fw-bold" role="img" aria-label="Rejected"><i class="fas fa-times-circle me-1"></i> Rejected</span>
                                            @endif
                                            @if($restaurant->approval_status === 'rejected' && $restaurant->approval_rejection_reason)
                                                <div class="text-orchid-light small mt-2">{{ $restaurant->approval_rejection_reason }}</div>
                                            @endif
                                        </td>
                                        <td class="text-orchid-light">{{ optional($restaurant->approval_requested_at)->format('d M Y H:i') }}</td>
                                        <td>
                                            @if($restaurant->approval_status === 'pending')
                                                <form action="{{ route('admin.restaurants.approve', $restaurant->user) }}" method="POST" class="d-inline-block me-2" novalidate>
                                                    @csrf
                                                    <button class="btn btn-sm btn-orchid">Approve</button>
                                                </form>
                                                <form action="{{ route('admin.restaurants.reject', $restaurant->user) }}" method="POST" class="d-inline-block" novalidate>
                                                    @csrf
                                                    <div class="input-group input-group-sm mt-2">
                                                        <input type="text" name="rejection_reason" class="form-control" placeholder="Reason for rejection" aria-label="Reason for rejection" required maxlength="1000">
                                                        <button class="btn btn-outline-danger" type="submit">Reject</button>
                                                    </div>
                                                </form>
                                            @else
                                                <span class="text-orchid-light small">No actions available</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
