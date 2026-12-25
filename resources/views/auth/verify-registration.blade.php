@extends('layouts.app')

@section('title', 'Verify Email · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="register-card-icon mb-3">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-2">Verify your email</h2>
                        <p class="text-orchid-light mb-0">Enter the 6-digit code we sent to {{ $email }}.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('register.verify.submit') }}" method="POST" class="register-form">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <div class="mb-4">
                            <label for="registration-otp" class="form-label text-orchid-light">Verification code</label>
                            <input id="registration-otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" class="form-control form-control-dark" aria-label="Verification code" required>
                        </div>
                        <button type="submit" class="btn btn-orchid btn-lg w-100 rounded-pill mb-3">Verify email</button>
                    </form>

                    <form action="{{ route('register.verify.resend') }}" method="POST" class="text-center">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button type="submit" class="btn btn-link text-orchid-light">Resend verification code</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
