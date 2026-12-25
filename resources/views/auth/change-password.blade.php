@extends('layouts.app')

@section('title', 'Change Password · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="register-card-icon mb-3">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-2">Change Password</h2>
                        <p class="text-orchid-light mb-0">Choose a new password for your account.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('password.change.update') }}" method="POST" class="register-form" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="password" class="form-label text-orchid-light">New Password</label>
                            <input id="password" name="password" type="password" class="form-control form-control-dark" autocomplete="new-password" aria-label="New Password">
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label text-orchid-light">Confirm New Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control form-control-dark" autocomplete="new-password" aria-label="Confirm New Password">
                        </div>

                        <button type="submit" class="btn btn-orchid btn-lg w-100 rounded-pill">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
