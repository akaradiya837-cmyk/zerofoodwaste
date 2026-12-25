@extends('layouts.app')

@section('title', 'Forgot Password · ZeroFoodWaste')

@section('content')
<section class="register-page-bg min-vh-100 d-flex align-items-center py-5">
    <div class="register-watermark">ZERO FOOD WASTE</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-8">
                <div class="register-card rounded-4 p-4 p-md-5 shadow-lg">
                    <div class="text-center mb-4">
                        <div class="register-card-icon mb-3">
                            <i class="fas fa-key"></i>
                        </div>
                        <h2 class="fw-bold text-white mb-2">Forgot Password?</h2>
                        <p class="text-orchid-light mb-0">Enter your account email to get a password reset link.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-3" role="status">{{ session('status') }}</div>
                        <p class="text-center text-orchid-light small mb-0">
                            <a href="{{ route('login') }}" class="text-orchid text-decoration-none">Back to login</a>
                        </p>
                    @else
                        <form action="{{ route('password.email') }}" method="POST" class="register-form" novalidate>
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label text-orchid-light">Email Address</label>
                                <div class="input-group input-group-dark">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="email" name="email" type="email" class="form-control form-control-dark" value="{{ old('email') }}" aria-label="Email Address">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-orchid btn-lg w-100 rounded-pill mb-3">Send Reset Link</button>
                            <p class="text-center text-orchid-light small mb-0"><a href="{{ route('login') }}" class="text-orchid text-decoration-none">Back to login</a></p>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
